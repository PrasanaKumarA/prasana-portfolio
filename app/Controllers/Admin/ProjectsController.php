<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectImage;
use App\Services\UploadService;
use App\Services\ValidationService;

final class ProjectsController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $filters = $this->listParams($request);
        $result = (new Project())->paginateList(
            $filters['search'],
            $filters['category'],
            $filters['status'],
            $filters['sort'],
            $filters['dir'],
            $filters['page']
        );

        return $this->renderAdmin('admin/projects/index', [
            'title' => 'Projects Management — Admin CMS',
            'activeNav' => 'projects',
            'items' => $result['items'],
            'pagination' => $result['pagination'],
            'categories' => (new ProjectCategory())->allOrdered(),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->renderAdmin('admin/projects/form', [
            'title' => 'Create Project — Admin CMS',
            'activeNav' => 'projects',
            'item' => null,
            'gallery' => [],
            'categories' => (new ProjectCategory())->allOrdered(),
            'action' => '/admin/projects/store',
        ]);
    }

    public function store(Request $request): Response
    {
        $data = $this->extractInput($request);
        $data['thumbnail_path'] = null;

        $v = $this->validateInput($data);
        $uploader = new UploadService();

        $thumb = $request->file('thumbnail');
        if ($thumb !== null && (int) ($thumb['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $res = $uploader->uploadImage($thumb, 'projects');
            if (!$res['ok']) {
                $v->addError('thumbnail', (string) ($res['error'] ?? 'Invalid thumbnail image.'));
            } else {
                $data['thumbnail_path'] = $res['path'];
            }
        }

        if ($v->fails()) {
            if ($data['thumbnail_path'] !== null) {
                $uploader->deleteUploadedFile($data['thumbnail_path']);
            }
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/projects/create', 'danger', 'Please resolve the project form errors.');
        }

        $id = (new Project())->create($data);
        $this->handleGalleryUploads($request, $id, $uploader);
        $this->auditAction('create', 'project', $id, 'Created project: ' . $data['title'], $request);
        return $this->redirectWithFlash('/admin/projects', 'success', 'Project created successfully.');
    }

    public function edit(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $item = (new Project())->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/projects', 'danger', 'Project not found.');
        }

        return $this->renderAdmin('admin/projects/form', [
            'title' => 'Edit Project — Admin CMS',
            'activeNav' => 'projects',
            'item' => $item,
            'gallery' => (new ProjectImage())->forProject($id),
            'categories' => (new ProjectCategory())->allOrdered(),
            'action' => "/admin/projects/{$id}/update",
        ]);
    }

    public function update(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Project();
        $existing = $model->find($id);
        if ($existing === null) {
            return $this->redirectWithFlash('/admin/projects', 'danger', 'Project not found.');
        }

        $data = $this->extractInput($request);
        $data['thumbnail_path'] = $existing['thumbnail_path'];

        $v = $this->validateInput($data);
        $uploader = new UploadService();

        $thumb = $request->file('thumbnail');
        $removeThumb = $request->post('remove_thumbnail') === '1';

        if ($thumb !== null && (int) ($thumb['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $res = $uploader->uploadImage($thumb, 'projects');
            if (!$res['ok']) {
                $v->addError('thumbnail', (string) ($res['error'] ?? 'Invalid thumbnail image.'));
            } else {
                if (!empty($existing['thumbnail_path'])) {
                    $uploader->deleteUploadedFile((string) $existing['thumbnail_path']);
                }
                $data['thumbnail_path'] = $res['path'];
            }
        } elseif ($removeThumb && !empty($existing['thumbnail_path'])) {
            $uploader->deleteUploadedFile((string) $existing['thumbnail_path']);
            $data['thumbnail_path'] = null;
        }

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash("/admin/projects/{$id}/edit", 'danger', 'Please resolve the project form errors.');
        }

        $model->update($id, $data);
        $this->handleGalleryUploads($request, $id, $uploader);
        $this->auditAction('update', 'project', $id, 'Updated project: ' . $data['title'], $request);
        return $this->redirectWithFlash("/admin/projects/{$id}/edit", 'success', 'Project updated successfully.');
    }

    public function delete(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Project();
        $item = $model->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/projects', 'danger', 'Project not found.');
        }

        $uploader = new UploadService();
        if (!empty($item['thumbnail_path'])) {
            $uploader->deleteUploadedFile((string) $item['thumbnail_path']);
        }
        $gallery = (new ProjectImage())->forProject($id);
        foreach ($gallery as $img) {
            $uploader->deleteUploadedFile((string) $img['image_path']);
        }

        $model->deleteById($id);
        $this->auditAction('delete', 'project', $id, 'Deleted project: ' . $item['title'], $request);
        return $this->redirectWithFlash('/admin/projects', 'success', 'Project deleted.');
    }

    public function deleteGalleryImage(Request $request, array $params): Response
    {
        $projectId = (int) ($params['id'] ?? 0);
        $imageId = (int) ($params['imageId'] ?? 0);
        $imgModel = new ProjectImage();
        $image = $imgModel->find($imageId);

        if ($image === null || (int) $image['project_id'] !== $projectId) {
            return $this->redirectWithFlash("/admin/projects/{$projectId}/edit", 'danger', 'Gallery image not found.');
        }

        (new UploadService())->deleteUploadedFile((string) $image['image_path']);
        $imgModel->deleteById($imageId);
        $this->auditAction('delete', 'project_image', $imageId, 'Removed gallery image from project #' . $projectId, $request);
        return $this->redirectWithFlash("/admin/projects/{$projectId}/edit", 'success', 'Gallery image removed.');
    }

    private function handleGalleryUploads(Request $request, int $projectId, UploadService $uploader): void
    {
        $files = $request->file('gallery_images');
        if ($files === null || !isset($files['name']) || !is_array($files['name'])) {
            return;
        }

        $imgModel = new ProjectImage();
        $count = count($files['name']);
        for ($i = 0; $i < $count; $i++) {
            if ((int) ($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $single = [
                'name' => $files['name'][$i] ?? '',
                'type' => $files['type'][$i] ?? '',
                'tmp_name' => $files['tmp_name'][$i] ?? '',
                'error' => $files['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size' => $files['size'][$i] ?? 0,
            ];
            $res = $uploader->uploadImage($single, 'projects');
            if ($res['ok']) {
                $imgModel->addImage($projectId, (string) $res['path'], null, $i + 1);
            }
        }
    }

    private function extractInput(Request $request): array
    {
        return [
            'category_id' => (int) $request->post('category_id', 0),
            'title' => trim((string) $request->post('title', '')),
            'slug' => trim((string) $request->post('slug', '')),
            'short_description' => trim((string) $request->post('short_description', '')),
            'description' => trim((string) $request->post('description', '')),
            'tech_stack' => trim((string) $request->post('tech_stack', '')),
            'github_url' => trim((string) $request->post('github_url', '')),
            'live_url' => trim((string) $request->post('live_url', '')),
            'status' => trim((string) $request->post('status', 'completed')),
            'start_date' => trim((string) $request->post('start_date', '')),
            'completion_date' => trim((string) $request->post('completion_date', '')),
            'is_featured' => $request->post('is_featured') === '1' ? 1 : 0,
            'is_visible' => $request->post('is_visible') === '1' ? 1 : 0,
            'display_order' => (int) $request->post('display_order', 0),
        ];
    }

    private function validateInput(array $data): ValidationService
    {
        $v = (new ValidationService())
            ->required('title', $data['title'], 'Project Title')
            ->maxLength('title', $data['title'], 150, 'Project Title')
            ->maxLength('slug', $data['slug'], 160, 'Slug')
            ->required('short_description', $data['short_description'], 'Short Description')
            ->maxLength('short_description', $data['short_description'], 280, 'Short Description')
            ->required('description', $data['description'], 'Detailed Description')
            ->required('tech_stack', $data['tech_stack'], 'Tech Stack')
            ->maxLength('tech_stack', $data['tech_stack'], 500, 'Tech Stack')
            ->safeUrl('github_url', $data['github_url'], 'GitHub URL')
            ->safeUrl('live_url', $data['live_url'], 'Live URL')
            ->inList('status', $data['status'], ['completed', 'in_progress', 'planned', 'archived'], 'Project Status')
            ->date('start_date', $data['start_date'], 'Start Date')
            ->date('completion_date', $data['completion_date'], 'Completion Date');

        if ((new ProjectCategory())->find((int) $data['category_id']) === null) {
            $v->addError('category_id', 'Please choose a valid project category.');
        }

        return $v;
    }
}
