<?php

declare(strict_types=1);

namespace Tests\Functional;

use App\Models\Profile;
use App\Services\UploadService;
use Tests\TestCase;

final class PublicPortfolioTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetTestDatabase(true);
    }

    public function testHomepageRendersAllDynamicSectionsWithoutInventedPercentages(): void
    {
        $resp = $this->dispatch('GET', '/');
        $this->assertSame(200, $resp->status());
        $html = $resp->body();

        $this->assertStringContainsString('Prasana Kumar A', $html);
        $this->assertStringContainsString('Tech4Good Community', $html);
        $this->assertStringContainsString('Whatomate Helm Chart', $html);
        $this->assertStringContainsString('IdliStack Testing', $html);
        $this->assertStringContainsString('Frappe Kubernetes Deployment', $html);
        $this->assertStringContainsString('ServerPulse', $html);
        $this->assertStringContainsString('Prometheus and Grafana Monitoring', $html);
        $this->assertStringContainsString('Ansible Backup and Restore Automation', $html);
        $this->assertStringContainsString('Private Docker Registry', $html);
        $this->assertStringContainsString('Bachelor of Computer Applications (BCA)', $html);
        $this->assertStringContainsString('Don Bosco College Co-Ed', $html);
        $this->assertStringContainsString('Yelagiri Hills', $html);
        $this->assertStringContainsString('70%', $html);
        $this->assertStringContainsString('data-theme-toggle', $html);
        $this->assertSame('SAMEORIGIN', $resp->header('X-Frame-Options'));
        $this->assertSame('nosniff', $resp->header('X-Content-Type-Options'));
    }

    public function testProjectDetailAndMissingProjectHandling(): void
    {
        $okResp = $this->dispatch('GET', '/projects/whatomate-helm-chart');
        $this->assertSame(200, $okResp->status());
        $this->assertStringContainsString('Whatomate Helm Chart', $okResp->body());

        $notFound = $this->dispatch('GET', '/projects/non-existent-project-slug');
        $this->assertSame(404, $notFound->status());
        $this->assertStringContainsString('Project Not Found', $notFound->body());
    }

    public function testSitemapRobotsAndResumeDownload(): void
    {
        $sitemap = $this->dispatch('GET', '/sitemap.xml');
        $this->assertSame(200, $sitemap->status());
        $this->assertStringContainsString('<urlset', $sitemap->body());
        $this->assertStringContainsString('whatomate-helm-chart', $sitemap->body());

        $robots = $this->dispatch('GET', '/robots.txt');
        $this->assertSame(200, $robots->status());
        $this->assertStringContainsString('Disallow: /admin', $robots->body());
        $this->assertStringContainsString('Sitemap:', $robots->body());

        // Missing resume returns 404 gracefully
        $noResume = $this->dispatch('GET', '/resume/download');
        $this->assertSame(404, $noResume->status());

        // Once uploaded, /resume/download serves PDF
        $pdf = $this->createTempPdf();
        $uploader = new UploadService();
        $up = $uploader->uploadResume([
            'name' => 'Prasana_CV.pdf',
            'tmp_name' => $pdf,
            'error' => UPLOAD_ERR_OK,
            'size' => filesize($pdf),
        ]);
        $this->assertTrue($up['ok']);
        (new Profile())->updateResume((string) $up['path'], 'Prasana_CV.pdf');

        $download = $this->dispatch('GET', '/resume/download');
        $this->assertSame(200, $download->status());
        $this->assertSame('application/pdf', $download->header('Content-Type'));
        $this->assertStringContainsString('attachment; filename="Prasana_CV.pdf"', (string) $download->header('Content-Disposition'));

        $uploader->deleteUploadedFile((string) $up['path']);
    }
}
