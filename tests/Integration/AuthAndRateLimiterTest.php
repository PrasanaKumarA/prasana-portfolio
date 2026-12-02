<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Core\Database;
use App\Core\Request;
use App\Core\Session;
use App\Models\AuditLog;
use App\Services\AuthService;
use Tests\TestCase;

final class AuthAndRateLimiterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetTestDatabase(true);
    }

    public function testBootstrapPreventsDuplicateAdminAndStoresHashedPassword(): void
    {
        $auth = new AuthService();
        $this->assertFalse($auth->hasAnyAdmin());

        $first = $auth->createInitialAdmin('Prasana Kumar A', 'prasana', 'prasana@example.com', 'SecurePass99!');
        $this->assertTrue($first['ok']);
        $this->assertTrue($auth->hasAnyAdmin());

        $pdo = Database::connection();
        $hash = (string) $pdo->query('SELECT password_hash FROM admins LIMIT 1')->fetchColumn();
        $this->assertNotSame('SecurePass99!', $hash);
        $this->assertTrue(password_verify('SecurePass99!', $hash));

        $second = $auth->createInitialAdmin('Another', 'other', 'other@example.com', 'SecurePass99!');
        $this->assertFalse($second['ok']);
    }

    public function testLoginRegeneratesSessionAndThrottlesBruteForceAttempts(): void
    {
        $this->createTestAdmin('prasana', 'prasana@example.com', 'StrongAdminPass1!');
        $auth = new AuthService();
        $req = new Request('POST', '/admin/login', [], [], [], [], ['REMOTE_ADDR' => '10.0.0.5']);

        $initialSessionId = Session::id();

        // 5 failed attempts trigger lockout
        for ($i = 0; $i < 5; $i++) {
            $fail = $auth->attemptLogin('prasana', 'WrongPassword!', $req);
            $this->assertFalse($fail['ok']);
            $this->assertStringContainsString('Invalid credentials', (string) $fail['error']);
        }

        // 6th attempt even with right password should now be throttled!
        $locked = $auth->attemptLogin('prasana', 'StrongAdminPass1!', $req);
        $this->assertFalse($locked['ok']);
        $this->assertStringContainsString('Too many failed login attempts', (string) $locked['error']);

        // Different IP can log in cleanly and regenerates session ID
        $req2 = new Request('POST', '/admin/login', [], [], [], [], ['REMOTE_ADDR' => '10.0.0.6']);
        $ok = $auth->attemptLogin('prasana', 'StrongAdminPass1!', $req2);
        $this->assertTrue($ok['ok']);
        $this->assertTrue($auth->check());
        $this->assertNotSame($initialSessionId, Session::id());

        // Password update works and logs audit event
        $adminId = (int) $auth->id();
        $auth->updatePassword($adminId, 'NewStrongPass2026!', $req2);
        $this->assertTrue($auth->verifyPassword($adminId, 'NewStrongPass2026!'));

        $logs = (new AuditLog())->recent(10);
        $actions = array_column($logs, 'action');
        $this->assertContains('login_success', $actions);
        $this->assertContains('password_changed', $actions);

        $auth->logout($req2);
        $this->assertFalse($auth->check());
    }
}
