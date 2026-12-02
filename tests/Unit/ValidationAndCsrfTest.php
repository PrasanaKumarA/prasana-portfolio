<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\CsrfService;
use App\Services\ValidationService;
use Tests\TestCase;

final class ValidationAndCsrfTest extends TestCase
{
    public function testValidationRejectsInvalidEmailAndJavascriptUrls(): void
    {
        $v = (new ValidationService())
            ->required('name', '   ', 'Name')
            ->email('email', 'not-an-email', 'Email')
            ->safeUrl('url', 'javascript:alert(1)', 'URL')
            ->passwordStrength('pw', 'weak', 'Password');

        $this->assertTrue($v->fails());
        $errors = $v->errors();
        $this->assertArrayHasKey('name', $errors);
        $this->assertArrayHasKey('email', $errors);
        $this->assertArrayHasKey('url', $errors);
        $this->assertArrayHasKey('pw', $errors);
    }

    public function testValidationAllowsHttpsAndMailtoWhenEnabled(): void
    {
        $v = (new ValidationService())
            ->required('name', 'Prasana', 'Name')
            ->email('email', 'prasana@example.com', 'Email')
            ->safeUrl('github', 'https://github.com/PrasanaKumarA', 'GitHub')
            ->safeUrl('mailto', 'mailto:prasana@example.com', 'Email Link', true)
            ->passwordStrength('pw', 'StrongPass2026', 'Password');

        $this->assertFalse($v->fails());
    }

    public function testCsrfServiceVerifiesAndRotatesTokens(): void
    {
        $token1 = CsrfService::token();
        $this->assertGreaterThanOrEqual(64, strlen($token1));
        $this->assertTrue(CsrfService::verify($token1));
        $this->assertFalse(CsrfService::verify('tampered-token'));
        $this->assertFalse(CsrfService::verify(null));

        $token2 = CsrfService::rotate();
        $this->assertNotSame($token1, $token2);
        $this->assertFalse(CsrfService::verify($token1));
        $this->assertTrue(CsrfService::verify($token2));
    }

    public function testHtmlEscapingNeutralizesXss(): void
    {
        $raw = '<script>alert("xss")</script>';
        $escaped = e($raw);
        $this->assertStringNotContainsString('<script>', $escaped);
        $this->assertSame('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', $escaped);
    }
}
