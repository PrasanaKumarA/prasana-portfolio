<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\SocialLink;
use App\Services\ValidationService;

final class SocialLinksController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $filters = $this->listParams($request);
        $result = (new SocialLink())->paginateList(
            $filters['search'],
            $filters['status'],
            $filters['sort'],
            $filters['dir'],
            $filters['page']
        );

        return $this->renderAdmin('admin/social_links/index', [
            'title' => 'Social Links — Admin CMS',
            'activeNav' => 'social_links',
            'items' => $result['items'],
            'pagination' => $result['pagination'],
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->renderAdmin('admin/social_links/form', [
            'title' => 'Add Social Link — Admin CMS',
            'activeNav' => 'social_links',
            'item' => null,
            'action' => '/admin/social-links/store',
        ]);
    }

    public function store(Request $request): Response
    {
        $data = $this->extractInput($request);
        $v = $this->validateInput($data);

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/social-links/create', 'danger', 'Please fix the social link errors.');
        }

        $id = (new SocialLink())->create($data);
        $this->auditAction('create', 'social_link', $id, 'Added social link: ' . $data['platform'], $request);
        return $this->redirectWithFlash('/admin/social-links', 'success', 'Social link created.');
    }

    public function edit(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $item = (new SocialLink())->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/social-links', 'danger', 'Social link not found.');
        }

        return $this->renderAdmin('admin/social_links/form', [
            'title' => 'Edit Social Link — Admin CMS',
            'activeNav' => 'social_links',
            'item' => $item,
            'action' => "/admin/social-links/{$id}/update",
        ]);
    }

    public function update(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new SocialLink();
        if ($model->find($id) === null) {
            return $this->redirectWithFlash('/admin/social-links', 'danger', 'Social link not found.');
        }

        $data = $this->extractInput($request);
        $v = $this->validateInput($data);

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash("/admin/social-links/{$id}/edit", 'danger', 'Please fix the social link errors.');
        }

        $model->update($id, $data);
        $this->auditAction('update', 'social_link', $id, 'Updated social link: ' . $data['platform'], $request);
        return $this->redirectWithFlash('/admin/social-links', 'success', 'Social link updated.');
    }

    public function delete(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new SocialLink();
        $item = $model->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/social-links', 'danger', 'Social link not found.');
        }

        $model->deleteById($id);
        $this->auditAction('delete', 'social_link', $id, 'Deleted social link: ' . $item['platform'], $request);
        return $this->redirectWithFlash('/admin/social-links', 'success', 'Social link deleted.');
    }

    private function extractInput(Request $request): array
    {
        return [
            'platform' => trim((string) $request->post('platform', '')),
            'label' => trim((string) $request->post('label', '')),
            'url' => trim((string) $request->post('url', '')),
            'icon' => trim((string) $request->post('icon', 'bi-link-45deg')) ?: 'bi-link-45deg',
            'display_order' => (int) $request->post('display_order', 0),
            'is_visible' => $request->post('is_visible') === '1' ? 1 : 0,
        ];
    }

    private function validateInput(array $data): ValidationService
    {
        return (new ValidationService())
            ->required('platform', $data['platform'], 'Platform')
            ->maxLength('platform', $data['platform'], 60, 'Platform')
            ->required('label', $data['label'], 'Label')
            ->maxLength('label', $data['label'], 100, 'Label')
            ->required('url', $data['url'], 'URL')
            ->safeUrl('url', $data['url'], 'URL', true)
            ->maxLength('icon', $data['icon'], 80, 'Icon Class');
    }
}
