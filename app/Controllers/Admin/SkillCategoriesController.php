<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\SkillCategory;
use App\Services\ValidationService;

final class SkillCategoriesController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $filters = $this->listParams($request);
        $result = (new SkillCategory())->paginateList(
            $filters['search'],
            $filters['status'],
            $filters['sort'],
            $filters['dir'],
            $filters['page']
        );

        return $this->renderAdmin('admin/skill_categories/index', [
            'title' => 'Skill Categories — Admin CMS',
            'activeNav' => 'skill_categories',
            'items' => $result['items'],
            'pagination' => $result['pagination'],
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->renderAdmin('admin/skill_categories/form', [
            'title' => 'Add Skill Category — Admin CMS',
            'activeNav' => 'skill_categories',
            'item' => null,
            'action' => '/admin/skill-categories/store',
        ]);
    }

    public function store(Request $request): Response
    {
        $data = $this->extractInput($request);
        $v = $this->validateInput($data);

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/skill-categories/create', 'danger', 'Please correct the validation errors.');
        }

        $id = (new SkillCategory())->create($data);
        $this->auditAction('create', 'skill_category', $id, 'Created skill category: ' . $data['name'], $request);
        return $this->redirectWithFlash('/admin/skill-categories', 'success', 'Skill category created.');
    }

    public function edit(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $item = (new SkillCategory())->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/skill-categories', 'danger', 'Skill category not found.');
        }

        return $this->renderAdmin('admin/skill_categories/form', [
            'title' => 'Edit Skill Category — Admin CMS',
            'activeNav' => 'skill_categories',
            'item' => $item,
            'action' => "/admin/skill-categories/{$id}/update",
        ]);
    }

    public function update(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new SkillCategory();
        if ($model->find($id) === null) {
            return $this->redirectWithFlash('/admin/skill-categories', 'danger', 'Skill category not found.');
        }

        $data = $this->extractInput($request);
        $v = $this->validateInput($data);

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash("/admin/skill-categories/{$id}/edit", 'danger', 'Please correct the validation errors.');
        }

        $model->update($id, $data);
        $this->auditAction('update', 'skill_category', $id, 'Updated skill category: ' . $data['name'], $request);
        return $this->redirectWithFlash('/admin/skill-categories', 'success', 'Skill category updated.');
    }

    public function delete(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new SkillCategory();
        $item = $model->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/skill-categories', 'danger', 'Skill category not found.');
        }

        if ($model->countSkills($id) > 0) {
            return $this->redirectWithFlash('/admin/skill-categories', 'danger', 'Cannot delete a category that still contains skills. Reassign or delete those skills first.');
        }

        $model->deleteById($id);
        $this->auditAction('delete', 'skill_category', $id, 'Deleted skill category: ' . $item['name'], $request);
        return $this->redirectWithFlash('/admin/skill-categories', 'success', 'Skill category deleted.');
    }

    private function extractInput(Request $request): array
    {
        return [
            'name' => trim((string) $request->post('name', '')),
            'description' => trim((string) $request->post('description', '')),
            'icon' => trim((string) $request->post('icon', 'bi-layers')) ?: 'bi-layers',
            'display_order' => (int) $request->post('display_order', 0),
            'is_active' => $request->post('is_active') === '1' ? 1 : 0,
        ];
    }

    private function validateInput(array $data): ValidationService
    {
        return (new ValidationService())
            ->required('name', $data['name'], 'Category Name')
            ->maxLength('name', $data['name'], 100, 'Category Name')
            ->maxLength('description', $data['description'], 255, 'Description')
            ->maxLength('icon', $data['icon'], 80, 'Icon Class');
    }
}
