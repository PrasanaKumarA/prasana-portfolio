<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\ProjectCategory;
use App\Services\ValidationService;

final class ProjectCategoriesController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $filters = $this->listParams($request);
        $result = (new ProjectCategory())->paginateList(
            $filters['search'],
            $filters['status'],
            $filters['sort'],
            $filters['dir'],
            $filters['page']
        );

        return $this->renderAdmin('admin/project_categories/index', [
            'title' => 'Project Categories — Admin CMS',
            'activeNav' => 'project_categories',
            'items' => $result['items'],
            'pagination' => $result['pagination'],
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->renderAdmin('admin/project_categories/form', [
            'title' => 'Add Project Category — Admin CMS',
            'activeNav' => 'project_categories',
            'item' => null,
            'action' => '/admin/project-categories/store',
        ]);
    }

    public function store(Request $request): Response
    {
        $data = $this->extractInput($request);
        $v = $this->validateInput($data);

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/project-categories/create', 'danger', 'Please correct the form errors.');
        }

        $id = (new ProjectCategory())->create($data);
        $this->auditAction('create', 'project_category', $id, 'Created project category: ' . $data['name'], $request);
        return $this->redirectWithFlash('/admin/project-categories', 'success', 'Project category created.');
    }

    public function edit(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $item = (new ProjectCategory())->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/project-categories', 'danger', 'Project category not found.');
        }

        return $this->renderAdmin('admin/project_categories/form', [
            'title' => 'Edit Project Category — Admin CMS',
            'activeNav' => 'project_categories',
            'item' => $item,
            'action' => "/admin/project-categories/{$id}/update",
        ]);
    }

    public function update(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new ProjectCategory();
        if ($model->find($id) === null) {
            return $this->redirectWithFlash('/admin/project-categories', 'danger', 'Project category not found.');
        }

        $data = $this->extractInput($request);
        $v = $this->validateInput($data);

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash("/admin/project-categories/{$id}/edit", 'danger', 'Please correct the form errors.');
        }

        $model->update($id, $data);
        $this->auditAction('update', 'project_category', $id, 'Updated project category: ' . $data['name'], $request);
        return $this->redirectWithFlash('/admin/project-categories', 'success', 'Project category updated.');
    }

    public function delete(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new ProjectCategory();
        $item = $model->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/project-categories', 'danger', 'Project category not found.');
        }

        if ($model->countProjects($id) > 0) {
            return $this->redirectWithFlash('/admin/project-categories', 'danger', 'Cannot delete a category that still has linked projects.');
        }

        $model->deleteById($id);
        $this->auditAction('delete', 'project_category', $id, 'Deleted project category: ' . $item['name'], $request);
        return $this->redirectWithFlash('/admin/project-categories', 'success', 'Project category deleted.');
    }

    private function extractInput(Request $request): array
    {
        return [
            'name' => trim((string) $request->post('name', '')),
            'description' => trim((string) $request->post('description', '')),
            'display_order' => (int) $request->post('display_order', 0),
            'is_active' => $request->post('is_active') === '1' ? 1 : 0,
        ];
    }

    private function validateInput(array $data): ValidationService
    {
        return (new ValidationService())
            ->required('name', $data['name'], 'Category Name')
            ->maxLength('name', $data['name'], 100, 'Category Name')
            ->maxLength('description', $data['description'], 255, 'Description');
    }
}
