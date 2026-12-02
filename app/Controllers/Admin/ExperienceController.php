<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Experience;
use App\Services\ValidationService;

final class ExperienceController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $filters = $this->listParams($request);
        $result = (new Experience())->paginateList(
            $filters['search'],
            $filters['status'],
            $filters['sort'],
            $filters['dir'],
            $filters['page']
        );

        return $this->renderAdmin('admin/experience/index', [
            'title' => 'Experience Management — Admin CMS',
            'activeNav' => 'experience',
            'items' => $result['items'],
            'pagination' => $result['pagination'],
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->renderAdmin('admin/experience/form', [
            'title' => 'Add Experience — Admin CMS',
            'activeNav' => 'experience',
            'item' => null,
            'action' => '/admin/experience/store',
        ]);
    }

    public function store(Request $request): Response
    {
        $data = $this->extractInput($request);
        $v = $this->validateInput($data);

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/experience/create', 'danger', 'Please fix the highlighted fields.');
        }

        $id = (new Experience())->create($data);
        $this->auditAction('create', 'experience', $id, 'Created experience: ' . $data['role'] . ' at ' . $data['organization'], $request);
        return $this->redirectWithFlash('/admin/experience', 'success', 'Experience record added.');
    }

    public function edit(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $item = (new Experience())->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/experience', 'danger', 'Experience record not found.');
        }

        return $this->renderAdmin('admin/experience/form', [
            'title' => 'Edit Experience — Admin CMS',
            'activeNav' => 'experience',
            'item' => $item,
            'action' => "/admin/experience/{$id}/update",
        ]);
    }

    public function update(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Experience();
        if ($model->find($id) === null) {
            return $this->redirectWithFlash('/admin/experience', 'danger', 'Experience record not found.');
        }

        $data = $this->extractInput($request);
        $v = $this->validateInput($data);

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash("/admin/experience/{$id}/edit", 'danger', 'Please fix the highlighted fields.');
        }

        $model->update($id, $data);
        $this->auditAction('update', 'experience', $id, 'Updated experience: ' . $data['role'], $request);
        return $this->redirectWithFlash('/admin/experience', 'success', 'Experience record updated.');
    }

    public function delete(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Experience();
        $item = $model->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/experience', 'danger', 'Experience record not found.');
        }

        $model->deleteById($id);
        $this->auditAction('delete', 'experience', $id, 'Deleted experience: ' . $item['organization'], $request);
        return $this->redirectWithFlash('/admin/experience', 'success', 'Experience record deleted.');
    }

    private function extractInput(Request $request): array
    {
        return [
            'organization' => trim((string) $request->post('organization', '')),
            'role' => trim((string) $request->post('role', '')),
            'location' => trim((string) $request->post('location', '')),
            'employment_type' => trim((string) $request->post('employment_type', '')),
            'start_date' => trim((string) $request->post('start_date', '')),
            'end_date' => trim((string) $request->post('end_date', '')),
            'is_current' => $request->post('is_current') === '1' ? 1 : 0,
            'summary' => trim((string) $request->post('summary', '')),
            'responsibilities' => trim((string) $request->post('responsibilities', '')),
            'display_order' => (int) $request->post('display_order', 0),
            'is_visible' => $request->post('is_visible') === '1' ? 1 : 0,
        ];
    }

    private function validateInput(array $data): ValidationService
    {
        return (new ValidationService())
            ->required('organization', $data['organization'], 'Organization')
            ->maxLength('organization', $data['organization'], 190, 'Organization')
            ->required('role', $data['role'], 'Role')
            ->maxLength('role', $data['role'], 150, 'Role')
            ->required('start_date', $data['start_date'], 'Start Date')
            ->date('start_date', $data['start_date'], 'Start Date')
            ->date('end_date', $data['end_date'], 'End Date')
            ->required('responsibilities', $data['responsibilities'], 'Responsibilities');
    }
}
