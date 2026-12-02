<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Application;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Helpers\SqlSplitter;
use App\Services\AuthService;
use App\Services\CsrfService;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    private static bool $schemaLoaded = false;

    /** @var array<int, string> */
    protected array $tempFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        Session::resetMemory();
    }

    protected function tearDown(): void
    {
        foreach ($this->tempFiles as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
        $this->tempFiles = [];
        parent::tearDown();
    }

    protected function resetTestDatabase(bool $withSeed = true): void
    {
        $pdo = Database::connection();

        if (!self::$schemaLoaded) {
            $schemaSql = file_get_contents(PRIVATE_PATH . '/database/schema.sql');
            $this->assertNotFalse($schemaSql);
            foreach (SqlSplitter::split($schemaSql) as $stmt) {
                $pdo->exec($stmt);
            }
            self::$schemaLoaded = true;
        }

        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        $tables = [
            'audit_logs', 'rate_limits', 'messages', 'social_links', 'certifications',
            'education', 'project_images', 'projects', 'project_categories',
            'experiences', 'skills', 'skill_categories', 'profiles', 'site_settings', 'admins',
        ];
        foreach ($tables as $t) {
            $pdo->exec("TRUNCATE TABLE `{$t}`");
        }
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

        if ($withSeed) {
            $seedSql = file_get_contents(PRIVATE_PATH . '/database/seed.sql');
            $this->assertNotFalse($seedSql);
            foreach (SqlSplitter::split($seedSql) as $stmt) {
                $pdo->exec($stmt);
            }
        }
    }

    protected function createTestAdmin(
        string $username = 'testadmin',
        string $email = 'admin@example.test',
        string $password = 'StrongPass123!'
    ): int {
        $auth = new AuthService();
        $res = $auth->createInitialAdmin('Prasana Kumar A', $username, $email, $password);
        $this->assertTrue($res['ok'], $res['error'] ?? 'Failed to create test admin');
        return (int) $res['admin_id'];
    }

    protected function dispatch(
        string $method,
        string $path,
        array $post = [],
        array $query = [],
        array $files = [],
        array $headers = [],
        array $server = []
    ): Response {
        $app = new Application();
        $req = new Request($method, $path, $query, $post, $files, $headers, array_merge([
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTP_HOST' => 'localhost:8000',
        ], $server));

        return $app->handleRequest($req);
    }

    protected function loginAsTestAdmin(string $username = 'testadmin', string $password = 'StrongPass123!'): void
    {
        $token = CsrfService::token();
        $resp = $this->dispatch('POST', '/admin/login', [
            '_csrf_token' => $token,
            'identity' => $username,
            'password' => $password,
        ]);
        $this->assertSame(302, $resp->status());
        $this->assertSame('/admin', $resp->header('Location'));
    }

    protected function createTempPng(string $prefix = 'img_'): string
    {
        $path = tempnam(sys_get_temp_dir(), $prefix) . '.png';
        $im = imagecreatetruecolor(24, 24);
        $bg = imagecolorallocate($im, 37, 99, 235);
        imagefill($im, 0, 0, $bg);
        imagepng($im, $path);
        unset($im);
        $this->tempFiles[] = $path;
        return $path;
    }

    protected function createTempPdf(string $prefix = 'pdf_'): string
    {
        $path = tempnam(sys_get_temp_dir(), $prefix) . '.pdf';
        $content = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [] /Count 0 >> endobj\nxref\n0 3\n0000000000 65535 f \ntrailer << /Root 1 0 R /Size 3 >>\nstartxref\n9\n%%EOF\n";
        file_put_contents($path, $content);
        $this->tempFiles[] = $path;
        return $path;
    }
}
