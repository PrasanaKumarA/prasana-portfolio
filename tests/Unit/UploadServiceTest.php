<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\UploadService;
use Tests\TestCase;

final class UploadServiceTest extends TestCase
{
    private UploadService $uploader;

    /** @var array<int, string> */
    private array $uploadedRelPaths = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->uploader = new UploadService();
    }

    protected function tearDown(): void
    {
        foreach ($this->uploadedRelPaths as $rel) {
            $this->uploader->deleteUploadedFile($rel);
        }
        $this->uploadedRelPaths = [];
        parent::tearDown();
    }

    public function testRejectsPhpExecutableUploadDisguisedAsImage(): void
    {
        $tmp = tempnam(sys_get_temp_dir(), 'evil_') . '.php';
        file_put_contents($tmp, '<?php system($_GET["c"]); ?>');
        $this->tempFiles[] = $tmp;

        $res = $this->uploader->uploadImage([
            'name' => 'shell.php',
            'tmp_name' => $tmp,
            'error' => UPLOAD_ERR_OK,
            'size' => filesize($tmp),
        ], 'projects');

        $this->assertFalse($res['ok']);

        $spoofedExt = $this->uploader->uploadImage([
            'name' => 'shell.png',
            'tmp_name' => $tmp,
            'error' => UPLOAD_ERR_OK,
            'size' => filesize($tmp),
        ], 'projects');

        $this->assertFalse($spoofedExt['ok']);
    }

    public function testRejectsFakePdfWithoutPdfMagicHeader(): void
    {
        $tmp = tempnam(sys_get_temp_dir(), 'fakepdf_') . '.pdf';
        file_put_contents($tmp, 'Not a real PDF file');
        $this->tempFiles[] = $tmp;

        $res = $this->uploader->uploadResume([
            'name' => 'resume.pdf',
            'tmp_name' => $tmp,
            'error' => UPLOAD_ERR_OK,
            'size' => filesize($tmp),
        ]);

        $this->assertFalse($res['ok']);
    }

    public function testRejectsPathTraversalInOriginalFilename(): void
    {
        $png = $this->createTempPng();
        $res = $this->uploader->uploadImage([
            'name' => '../../config/evil.png',
            'tmp_name' => $png,
            'error' => UPLOAD_ERR_OK,
            'size' => filesize($png),
        ], 'projects');

        $this->assertFalse($res['ok']);
    }

    public function testAcceptsValidPngAndValidPdfAndCleansUpSafely(): void
    {
        $png = $this->createTempPng();
        $imgRes = $this->uploader->uploadImage([
            'name' => 'demo.png',
            'tmp_name' => $png,
            'error' => UPLOAD_ERR_OK,
            'size' => filesize($png),
        ], 'projects');

        $this->assertTrue($imgRes['ok'], $imgRes['error'] ?? '');
        $this->uploadedRelPaths[] = (string) $imgRes['path'];
        $this->assertFileExists(PUBLIC_PATH . '/uploads/' . $imgRes['path']);

        $pdf = $this->createTempPdf();
        $pdfRes = $this->uploader->uploadResume([
            'name' => 'Prasana_Resume.pdf',
            'tmp_name' => $pdf,
            'error' => UPLOAD_ERR_OK,
            'size' => filesize($pdf),
        ]);

        $this->assertTrue($pdfRes['ok'], $pdfRes['error'] ?? '');
        $this->uploadedRelPaths[] = (string) $pdfRes['path'];
        $this->assertFileExists(PUBLIC_PATH . '/uploads/' . $pdfRes['path']);

        // Ensure deleteUploadedFile refuses traversal outside uploads/
        $this->uploader->deleteUploadedFile('../../config/app.php');
        $this->assertFileExists(PRIVATE_PATH . '/config/app.php');
    }
}
