<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Education;
use App\Services\ValidationService;

final class EducationController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $filters = $this->listParams($request);
        $result = (new Education())->paginateList(
            $filters['search'],
            $filters['status'],
            $filters['sort'],
            $filters['dir'],
            $filters['page']
        );

        return $this->renderAdmin('admin/education/index', [
            'title' => 'Education Management — Admin CMS',
            'activeNav' => 'education',
            'items' => $result['items'],
            'pagination' => $result['pagination'],
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->renderAdmin('admin/education/form', [
            'title' => 'Add Education — Admin CMS',
            'activeNav' => 'education',
            'item' => null,
            'action' => '/admin/education/store',
        ]);
    }

    public function store(Request $request): Response
    {
        $data = $this->extractInput($request);
        $v = $this->validateInput($data);

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/education/create', 'danger', 'Please correct the education form errors.');
        }

        $id = (new Education())->create($data);
        $this->auditAction('create', 'education', $id, 'Added education: ' . $data['qualification'], $request);
        return $this->redirectWithFlash('/admin/education', 'success', 'Education record added.');
    }

    public function edit(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $item = (new Education())->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/education', 'danger', 'Education record not found.');
        }

        return $this->renderAdmin('admin/education/form', [
            'title' => 'Edit Education — Admin CMS',
            'activeNav' => 'education',
            'item' => $item,
            'action' => "/admin/education/{$id}/update",
        ]);
    }

    public function update(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Education();
        if ($model->find($id) === null) {
            return $this->redirectWithFlash('/admin/education', 'danger', 'Education record not found.');
        }

        $data = $this->extractInput($request);
        $v = $this->validateInput($data);

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash("/admin/education/{$id}/edit", 'danger', 'Please correct the education form errors.');
        }

        $model->update($id, $data);
        $this->auditAction('update', 'education', $id, 'Updated education: ' . $data['qualification'], $request);
        return $this->redirectWithFlash('/admin/education', 'success', 'Education record updated.');
    }

    public function delete(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Education();
        $item = $model->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/education', 'danger', 'Education record not found.');
        }

        $model->deleteById($id);
        $this->auditAction('delete', 'education', $id, 'Deleted education: ' . $item['qualification'], $request);
        return $this->redirectWithFlash('/admin/education', 'success', 'Education record deleted.');
    }

    private function extractInput(Request $request): array
    {
        return [
            'qualification' => trim((string) $request->post('qualification', '')),
            'institution' => trim((string) $request->post('institution', '')),
            'location' => trim((string) $request->post('location', '')),
            'start_year' => trim((string) $request->post('start_year', '')),
            'end_year' => trim((string) $request->post('end_year', '')),
            'score_label' => trim((string) $request->post('score_label', 'Percentage')) ?: 'Percentage',
            'score_value' => trim((string) $request->post('score_value', '')),
            'description' => trim((string) $request->post('description', '')),
            'display_order' => (int) $request->post('display_order', 0),
            'is_visible' => $request->post('is_visible') === '1' ? 1 : 0,
        ];
    }

    private function validateInput(array $data): ValidationService
    {
        $v = (new ValidationService())
            ->required('qualification', $data['qualification'], 'Qualification')
            ->maxLength('qualification', $data['qualification'], 190, 'Qualification')
            ->required('institution', $data['institution'], 'Institution')
            ->maxLength('institution', $data['institution'], 190, 'Institution')
            ->maxLength('location', $data['location'], 150, 'Location')
            ->maxLength('score_label', $data['score_label'], 50, 'Score Label')
            ->maxLength('score_value', $data['score_value'], 50, 'Score Value');

        if ($data['start_year'] !== '' && (!ctype_digit($data['start_year']) || (int) $data['start_year'] < 1950 || (int) $data['start_year'] > 2100)) {
            $v->addError('start_year', 'Start Year must be a valid 4-digit year.');
        }
        if ($data['end_year'] !== '' && (!ctype_digit($data['end_year']) || (int) $data['end_year'] < 1950 || (int) $data['end_year'] > 2100)) {
            $v->addError('end_year', 'End Year must be a valid 4-digit year.');
        }

        return $v;
    }
}
