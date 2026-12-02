<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Services\ValidationService;

final class SkillsController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $filters = $this->listParams($request);
        $result = (new Skill())->paginateList(
            $filters['search'],
            $filters['category'],
            $filters['status'],
            $filters['sort'],
            $filters['dir'],
            $filters['page']
        );

        return $this->renderAdmin('admin/skills/index', [
            'title' => 'Skills Management — Admin CMS',
            'activeNav' => 'skills',
            'items' => $result['items'],
            'pagination' => $result['pagination'],
            'categories' => (new SkillCategory())->allOrdered(),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->renderAdmin('admin/skills/form', [
            'title' => 'Add Skill — Admin CMS',
            'activeNav' => 'skills',
            'item' => null,
            'categories' => (new SkillCategory())->allOrdered(),
            'action' => '/admin/skills/store',
        ]);
    }

    public function store(Request $request): Response
    {
        $data = $this->extractInput($request);
        $validator = $this->validateInput($data);

        if ($validator->fails()) {
            Session::setErrors($validator->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/skills/create', 'danger', 'Please correct the skill form errors.');
        }

        $id = (new Skill())->create($data);
        $this->auditAction('create', 'skill', $id, 'Created skill: ' . $data['name'], $request);
        return $this->redirectWithFlash('/admin/skills', 'success', 'Skill created successfully.');
    }

    public function edit(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $item = (new Skill())->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/skills', 'danger', 'Skill not found.');
        }

        return $this->renderAdmin('admin/skills/form', [
            'title' => 'Edit Skill — Admin CMS',
            'activeNav' => 'skills',
            'item' => $item,
            'categories' => (new SkillCategory())->allOrdered(),
            'action' => "/admin/skills/{$id}/update",
        ]);
    }

    public function update(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Skill();
        if ($model->find($id) === null) {
            return $this->redirectWithFlash('/admin/skills', 'danger', 'Skill not found.');
        }

        $data = $this->extractInput($request);
        $validator = $this->validateInput($data);

        if ($validator->fails()) {
            Session::setErrors($validator->errors());
            Session::setOld($data);
            return $this->redirectWithFlash("/admin/skills/{$id}/edit", 'danger', 'Please correct the skill form errors.');
        }

        $model->update($id, $data);
        $this->auditAction('update', 'skill', $id, 'Updated skill: ' . $data['name'], $request);
        return $this->redirectWithFlash('/admin/skills', 'success', 'Skill updated successfully.');
    }

    public function delete(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Skill();
        $item = $model->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/skills', 'danger', 'Skill not found.');
        }

        $model->deleteById($id);
        $this->auditAction('delete', 'skill', $id, 'Deleted skill: ' . $item['name'], $request);
        return $this->redirectWithFlash('/admin/skills', 'success', 'Skill deleted.');
    }

    private function extractInput(Request $request): array
    {
        return [
            'category_id' => (int) $request->post('category_id', 0),
            'name' => trim((string) $request->post('name', '')),
            'icon' => trim((string) $request->post('icon', 'bi-check2-circle')) ?: 'bi-check2-circle',
            'is_featured' => $request->post('is_featured') === '1' ? 1 : 0,
            'display_order' => (int) $request->post('display_order', 0),
            'is_active' => $request->post('is_active') === '1' ? 1 : 0,
        ];
    }

    private function validateInput(array $data): ValidationService
    {
        $v = (new ValidationService())
            ->required('name', $data['name'], 'Skill Name')
            ->maxLength('name', $data['name'], 100, 'Skill Name')
            ->maxLength('icon', $data['icon'], 80, 'Icon Class');

        if ((new SkillCategory())->find((int) $data['category_id']) === null) {
            $v->addError('category_id', 'Please choose a valid skill category.');
        }
        return $v;
    }
}
