<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use DateTimeImmutable;
use PDO;

final class RateLimiterService
{
    public function isBlocked(string $scope, string $identifier): bool
    {
        return $this->remainingLockoutSeconds($scope, $identifier) > 0;
    }

    public function remainingLockoutSeconds(string $scope, string $identifier): int
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT locked_until FROM rate_limits WHERE scope = :scope AND identifier = :identifier LIMIT 1'
        );
        $stmt->execute(['scope' => $scope, 'identifier' => $this->normalizeIdentifier($identifier)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row || empty($row['locked_until'])) {
            return 0;
        }

        $lockedUntil = strtotime((string) $row['locked_until']);
        if ($lockedUntil === false) {
            return 0;
        }

        $diff = $lockedUntil - time();
        return $diff > 0 ? $diff : 0;
    }

    public function hit(string $scope, string $identifier, int $maxAttempts, int $windowSeconds): bool
    {
        $pdo = Database::connection();
        $normId = $this->normalizeIdentifier($identifier);
        $now = new DateTimeImmutable('now');
        $nowStr = $now->format('Y-m-d H:i:s');

        $stmt = $pdo->prepare(
            'SELECT id, attempts, first_attempt_at, locked_until FROM rate_limits WHERE scope = :scope AND identifier = :identifier LIMIT 1'
        );
        $stmt->execute(['scope' => $scope, 'identifier' => $normId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            $attempts = 1;
            $lockedUntil = $attempts >= $maxAttempts
                ? $now->modify('+' . $windowSeconds . ' seconds')->format('Y-m-d H:i:s')
                : null;

            $insert = $pdo->prepare(
                'INSERT INTO rate_limits (scope, identifier, attempts, first_attempt_at, locked_until)
                 VALUES (:scope, :identifier, :attempts, :first_attempt_at, :locked_until)'
            );
            $insert->execute([
                'scope' => $scope,
                'identifier' => $normId,
                'attempts' => $attempts,
                'first_attempt_at' => $nowStr,
                'locked_until' => $lockedUntil,
            ]);

            return $lockedUntil !== null;
        }

        $firstAt = strtotime((string) $row['first_attempt_at']);
        $isWindowExpired = $firstAt === false || (time() - $firstAt) >= $windowSeconds;
        $lockedUntilTs = !empty($row['locked_until']) ? strtotime((string) $row['locked_until']) : false;
        $isLockExpired = $lockedUntilTs !== false && $lockedUntilTs <= time();

        if ($isWindowExpired || $isLockExpired) {
            $attempts = 1;
            $firstAttemptAt = $nowStr;
            $lockedUntil = $attempts >= $maxAttempts
                ? $now->modify('+' . $windowSeconds . ' seconds')->format('Y-m-d H:i:s')
                : null;
        } else {
            $attempts = (int) $row['attempts'] + 1;
            $firstAttemptAt = (string) $row['first_attempt_at'];
            $lockedUntil = $attempts >= $maxAttempts
                ? $now->modify('+' . $windowSeconds . ' seconds')->format('Y-m-d H:i:s')
                : $row['locked_until'];
        }

        $update = $pdo->prepare(
            'UPDATE rate_limits
             SET attempts = :attempts, first_attempt_at = :first_attempt_at, locked_until = :locked_until
             WHERE id = :id'
        );
        $update->execute([
            'attempts' => $attempts,
            'first_attempt_at' => $firstAttemptAt,
            'locked_until' => $lockedUntil,
            'id' => $row['id'],
        ]);

        return $lockedUntil !== null && strtotime((string) $lockedUntil) > time();
    }

    public function clear(string $scope, string $identifier): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('DELETE FROM rate_limits WHERE scope = :scope AND identifier = :identifier');
        $stmt->execute([
            'scope' => $scope,
            'identifier' => $this->normalizeIdentifier($identifier),
        ]);
    }

    private function normalizeIdentifier(string $identifier): string
    {
        return mb_substr(strtolower(trim($identifier)), 0, 190);
    }
}
