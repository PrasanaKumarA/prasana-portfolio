<?php

declare(strict_types=1);

namespace Tests\Functional;

use App\Core\Config;
use App\Core\Env;
use App\Services\AuthService;
use App\Services\CsrfService;
use Tests\TestCase;

final class SetupAndSecurityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetTestDatabase(true);
    }

    protected function tearDown(): void
    {
        Env::set('ADMIN_SETUP_TOKEN', '');
        Config::reset();
        parent::tearDown();
    }

    public function testOneTimeWebSetupTokenCreatesFirstAdminAndLocksOutAfterwards(): void
    {
        // Disabled without token
        Env::set('ADMIN_SETUP_TOKEN', '');
        Config::reset();
        $disabled = $this->dispatch('GET', '/admin/setup');
        $this->assertSame(403, $disabled->status());

        // Enabled when token >= 16 chars
        $secretToken = 'setup-token-9f8a7b6c5d4e3f2a1b';
        Env::set('ADMIN_SETUP_TOKEN', $secretToken);
        Config::reset();

        $form = $this->dispatch('GET', '/admin/setup');
        $this->assertSame(200, $form->status());
        $this->assertStringContainsString('Create Initial Administrator', $form->body());

        // Wrong token fails
        $wrong = $this->dispatch('POST', '/admin/setup', [
            '_csrf_token' => CsrfService::token(),
            'setup_token' => 'wrong-token',
            'name' => 'Prasana Kumar A',
            'username' => 'prasana',
            'email' => 'prasana@example.org',
            'password' => 'StrongAdmin2026!',
            'confirm_password' => 'StrongAdmin2026!',
        ]);
        $this->assertSame(302, $wrong->status());
        $this->assertFalse((new AuthService())->hasAnyAdmin());

        // Correct token succeeds
        $ok = $this->dispatch('POST', '/admin/setup', [
            '_csrf_token' => CsrfService::token(),
            'setup_token' => $secretToken,
            'name' => 'Prasana Kumar A',
            'username' => 'prasana',
            'email' => 'prasana@example.org',
            'password' => 'StrongAdmin2026!',
            'confirm_password' => 'StrongAdmin2026!',
        ]);
        $this->assertSame(302, $ok->status());
        $this->assertSame('/admin/login', $ok->header('Location'));
        $this->assertTrue((new AuthService())->hasAnyAdmin());

        // Permanently locked once admin exists
        $locked = $this->dispatch('GET', '/admin/setup');
        $this->assertSame(404, $locked->status());
    }

    public function testAdminSearchSortPaginationAndSeoSettings(): void
    {
        $this->createTestAdmin();
        $this->loginAsTestAdmin();

        // Search & arbitrary/malicious sort parameter safely ignored
        $skillsResp = $this->dispatch('GET', '/admin/skills', [], [
            'search' => 'Docker',
            'sort' => 'nonexistent; DROP TABLE skills',
            'dir' => 'ASC',
        ]);
        $this->assertSame(200, $skillsResp->status());
        $this->assertStringContainsString('Docker', $skillsResp->body());

        // SEO settings update
        $seoResp = $this->dispatch('POST', '/admin/seo', [
            '_csrf_token' => CsrfService::token(),
            'site_title' => 'Prasana Custom SEO Title',
            'meta_description' => 'Updated dynamic meta description.',
            'meta_keywords' => 'DevOps, K3s, Helm',
            'og_title' => 'Prasana OG',
            'og_description' => 'OG Desc',
            'canonical_base_url' => 'https://portfolio.example.org',
            'robots_index' => '1',
        ]);
        $this->assertSame(302, $seoResp->status());

        $home = $this->dispatch('GET', '/');
        $this->assertStringContainsString('<title>Prasana Custom SEO Title</title>', $home->body());
        $this->assertStringContainsString('https://portfolio.example.org/', $home->body());

        // Website settings default theme toggle
        $settingsResp = $this->dispatch('POST', '/admin/settings', [
            '_csrf_token' => CsrfService::token(),
            'site_brand_name' => 'Prasana Studio',
            'site_tagline' => 'Systems & QA',
            'footer_text' => 'Custom footer',
            'default_theme' => 'light',
            'contact_enabled' => '1',
            'contact_intro' => 'Send a note.',
            'show_certifications_section' => '1',
        ]);
        $this->assertSame(302, $settingsResp->status());

        $homeLight = $this->dispatch('GET', '/');
        $this->assertStringContainsString('data-default-theme="light"', $homeLight->body());
        $this->assertStringContainsString('Prasana Studio', $homeLight->body());
    }
}
