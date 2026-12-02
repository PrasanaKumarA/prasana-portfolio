<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Certification;
use App\Services\UploadService;
use App\Services\ValidationService;

final class CertificationsController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $filters = $this->listParams($request);
        $result = (new Certification())->paginateList(
            $filters['search'],
            $filters['status'],
            $filters['sort'],
            $filters['dir'],
            $filters['page']
        );

        return $this->renderAdmin('admin/certifications/index', [
            'title' => 'Certifications Management — Admin CMS',
            'activeNav' => 'certifications',
            'items' => $result['items'],
            'pagination' => $result['pagination'],
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->renderAdmin('admin/certifications/form', [
            'title' => 'Add Certification — Admin CMS',
            'activeNav' => 'certifications',
            'item' => null,
            'action' => '/admin/certifications/store',
        ]);
    }

    public function store(Request $request): Response
    {
        $data = $this->extractInput($request);
        $data['certificate_file'] = null;
        $v = $this->validateInput($data);

        $uploader = new UploadService();
        $file = $request->file('certificate_file');
        if ($file !== null && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = $uploader->uploadCertificate($file);
            if (!$upload['ok']) {
                $v->addError('certificate_file', (string) ($upload['error'] ?? 'Invalid certificate file.'));
            } else {
                $data['certificate_file'] = $upload['path'];
            }
        }

        if ($v->fails()) {
            if ($data['certificate_file'] !== null) {
                $uploader->deleteUploadedFile($data['certificate_file']);
            }
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/certifications/create', 'danger', 'Please fix the certification errors.');
        }

        $id = (new Certification())->create($data);
        $this->auditAction('create', 'certification', $id, 'Added certification: ' . $data['name'], $request);
        return $this->redirectWithFlash('/admin/certifications', 'success', 'Certification created.');
    }

    public function edit(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $item = (new Certification())->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/certifications', 'danger', 'Certification not found.');
        }

        return $this->renderAdmin('admin/certifications/form', [
            'title' => 'Edit Certification — Admin CMS',
            'activeNav' => 'certifications',
            'item' => $item,
            'action' => "/admin/certifications/{$id}/update",
        ]);
    }

    public function update(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Certification();
        $existing = $model->find($id);
        if ($existing === null) {
            return $this->redirectWithFlash('/admin/certifications', 'danger', 'Certification not found.');
        }

        $data = $this->extractInput($request);
        $data['certificate_file'] = $existing['certificate_file'];
        $v = $this->validateInput($data);

        $uploader = new UploadService();
        $file = $request->file('certificate_file');
        $removeFile = $request->post('remove_certificate_file') === '1';

        if ($file !== null && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = $uploader->uploadCertificate($file);
            if (!$upload['ok']) {
                $v->addError('certificate_file', (string) ($upload['error'] ?? 'Invalid certificate file.'));
            } else {
                if (!empty($existing['certificate_file'])) {
                    $uploader->deleteUploadedFile((string) $existing['certificate_file']);
                }
                $data['certificate_file'] = $upload['path'];
            }
        } elseif ($removeFile && !empty($existing['certificate_file'])) {
            $uploader->deleteUploadedFile((string) $existing['certificate_file']);
            $data['certificate_file'] = null;
        }

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash("/admin/certifications/{$id}/edit", 'danger', 'Please fix the certification errors.');
        }

        $model->update($id, $data);
        $this->auditAction('update', 'certification', $id, 'Updated certification: ' . $data['name'], $request);
        return $this->redirectWithFlash('/admin/certifications', 'success', 'Certification updated.');
    }

    public function delete(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Certification();
        $item = $model->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/certifications', 'danger', 'Certification not found.');
        }

        if (!empty($item['certificate_file'])) {
            (new UploadService())->deleteUploadedFile((string) $item['certificate_file']);
        }
        $model->deleteById($id);
        $this->auditAction('delete', 'certification', $id, 'Deleted certification: ' . $item['name'], $request);
        return $this->redirectWithFlash('/admin/certifications', 'success', 'Certification deleted.');
    }

    private function extractInput(Request $request): array
    {
        return [
            'name' => trim((string) $request->post('name', '')),
            'issuing_organization' => trim((string) $request->post('issuing_organization', '')),
            'issue_date' => trim((string) $request->post('issue_date', '')),
            'expiry_date' => trim((string) $request->post('expiry_date', '')),
            'does_not_expire' => $request->post('does_not_expire') === '1' ? 1 : 0,
            'credential_id' => trim((string) $request->post('credential_id', '')),
            'verification_url' => trim((string) $request->post('verification_url', '')),
            'display_order' => (int) $request->post('display_order', 0),
            'is_visible' => $request->post('is_visible') === '1' ? 1 : 0,
        ];
    }

    private function validateInput(array $data): ValidationService
    {
        return (new ValidationService())
            ->required('name', $data['name'], 'Certification Name')
            ->maxLength('name', $data['name'], 190, 'Certification Name')
            ->required('issuing_organization', $data['issuing_organization'], 'Issuing Organization')
            ->maxLength('issuing_organization', $data['issuing_organization'], 190, 'Issuing Organization')
            ->date('issue_date', $data['issue_date'], 'Issue Date')
            ->date('expiry_date', $data['expiry_date'], 'Expiry Date')
            ->maxLength('credential_id', $data['credential_id'], 150, 'Credential ID')
            ->safeUrl('verification_url', $data['verification_url'], 'Verification URL');
    }
}
