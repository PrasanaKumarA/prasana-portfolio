<?php

declare(strict_types=1);

namespace Tests\Functional;

use App\Models\Certification;
use App\Models\Project;
use App\Models\Skill;
use App\Services\CsrfService;
use App\Services\UploadService;
use Tests\TestCase;

final class AdminAuthAndCrudTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetTestDatabase(true);
        $this->createTestAdmin();
    }

    public function testUnauthenticatedRequestsAreBlockedAndCsrfIsEnforced(): void
    {
        $dash = $this->dispatch('GET', '/admin');
        $this->assertSame(302, $dash->status());
        $this->assertSame('/admin/login', $dash->header('Location'));

        $projects = $this->dispatch('GET', '/admin/projects');
        $this->assertSame(302, $projects->status());
        $this->assertSame('/admin/login', $projects->header('Location'));

        // Unauthenticated mutation blocked even with CSRF token
        $mut = $this->dispatch('POST', '/admin/skills/store', [
            '_csrf_token' => CsrfService::token(),
            'category_id' => '1',
            'name' => 'UnauthorizedSkill',
        ]);
        $this->assertSame(302, $mut->status());
        $this->assertSame(25, (new Skill())->countAll());

        // Login without CSRF token returns 403
        $noCsrf = $this->dispatch('POST', '/admin/login', [
            'identity' => 'testadmin',
            'password' => 'StrongPass123!',
        ]);
        $this->assertSame(403, $noCsrf->status());
    }

    public function testAuthenticatedAdminCanManageContentAndPublicSiteReflectsUpdates(): void
    {
        $this->loginAsTestAdmin();

        $dash = $this->dispatch('GET', '/admin');
        $this->assertSame(200, $dash->status());
        $this->assertStringContainsString('Quick Actions', $dash->body());

        // Update About section with XSS payload and confirm escaping on public page
        $token = CsrfService::token();
        $aboutUpdate = $this->dispatch('POST', '/admin/about', [
            '_csrf_token' => $token,
            'full_bio' => 'Updated bio <script>alert("xss")</script>',
            'about_education' => 'BCA Graduate 2025',
            'technical_interests' => 'Kubernetes & Automation',
            'fellowship_journey' => 'Tech4Good Fellowship',
            'career_objectives' => 'Platform Engineering',
        ]);
        $this->assertSame(302, $aboutUpdate->status());

        $publicResp = $this->dispatch('GET', '/');
        $this->assertStringContainsString('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', $publicResp->body());
        $this->assertStringNotContainsString('<script>alert("xss")</script>', $publicResp->body());

        // Create new Project with uploaded PNG thumbnail
        $png = $this->createTempPng();
        $projStore = $this->dispatch('POST', '/admin/projects/store', [
            '_csrf_token' => CsrfService::token(),
            'category_id' => '1',
            'title' => 'K3s Backup Controller',
            'slug' => 'k3s-backup-controller',
            'short_description' => 'Automated K3s backup demo.',
            'description' => 'Full project description for test.',
            'tech_stack' => 'K3s, Bash, S3',
            'status' => 'completed',
            'is_featured' => '1',
            'is_visible' => '1',
            'display_order' => '10',
        ], [], [
            'thumbnail' => [
                'name' => 'thumb.png',
                'tmp_name' => $png,
                'error' => UPLOAD_ERR_OK,
                'size' => filesize($png),
            ],
        ]);
        $this->assertSame(302, $projStore->status());

        $created = (new Project())->findVisibleBySlug('k3s-backup-controller');
        $this->assertNotNull($created);
        $this->assertNotEmpty($created['thumbnail_path']);
        (new UploadService())->deleteUploadedFile((string) $created['thumbnail_path']);

        // Create Certification
        $certRes = $this->dispatch('POST', '/admin/certifications/store', [
            '_csrf_token' => CsrfService::token(),
            'name' => 'Linux Foundation Check',
            'issuing_organization' => 'CNCF',
            'issue_date' => '2026-01-15',
            'does_not_expire' => '1',
            'credential_id' => 'LF-1234',
            'verification_url' => 'https://example.org/verify',
            'display_order' => '1',
            'is_visible' => '1',
        ]);
        $this->assertSame(302, $certRes->status());
        $this->assertSame(1, (new Certification())->countAll());

        // Logout invalidates session
        $logout = $this->dispatch('POST', '/admin/logout', ['_csrf_token' => CsrfService::token()]);
        $this->assertSame(302, $logout->status());

        $afterLogout = $this->dispatch('GET', '/admin');
        $this->assertSame(302, $afterLogout->status());
        $this->assertSame('/admin/login', $afterLogout->header('Location'));
    }
}
