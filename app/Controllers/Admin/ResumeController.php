<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Models\Profile;
use App\Services\UploadService;

final class ResumeController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        return $this->renderAdmin('admin/resume', [
            'title' => 'Resume Management — Admin CMS',
            'activeNav' => 'resume',
            'profile' => (new Profile())->getPrimary(),
        ]);
    }

    public function upload(Request $request): Response
    {
        $file = $request->file('resume_file');
        if ($file === null || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $this->redirectWithFlash('/admin/resume', 'danger', 'Please select a PDF file to upload.');
        }

        $uploader = new UploadService();
        $res = $uploader->uploadResume($file);
        if (!$res['ok']) {
            return $this->redirectWithFlash('/admin/resume', 'danger', (string) ($res['error'] ?? 'Resume upload failed.'));
        }

        $profileModel = new Profile();
        $existing = $profileModel->getPrimary();
        if (!empty($existing['resume_path'])) {
            $uploader->deleteUploadedFile((string) $existing['resume_path']);
        }

        $profileModel->updateResume((string) $res['path'], (string) $res['original_name']);
        $this->auditAction('resume_upload', 'profile', 1, 'Uploaded new PDF resume: ' . $res['original_name'], $request);
        return $this->redirectWithFlash('/admin/resume', 'success', 'PDF resume uploaded and published.');
    }

    public function delete(Request $request): Response
    {
        $profileModel = new Profile();
        $existing = $profileModel->getPrimary();
        if (!empty($existing['resume_path'])) {
            (new UploadService())->deleteUploadedFile((string) $existing['resume_path']);
        }
        $profileModel->updateResume(null, null);
        $this->auditAction('delete', 'resume', 1, 'Removed published PDF resume', $request);
        return $this->redirectWithFlash('/admin/resume', 'success', 'Resume removed.');
    }
}
