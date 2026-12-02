<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\SiteSetting;
use App\Services\ValidationService;

final class SeoController extends BaseAdminController
{
    public function edit(Request $request): Response
    {
        return $this->renderAdmin('admin/seo', [
            'title' => 'SEO Settings — Admin CMS',
            'activeNav' => 'seo',
            'settings' => (new SiteSetting())->allKeyed(),
        ]);
    }

    public function update(Request $request): Response
    {
        $data = [
            'site_title' => trim((string) $request->post('site_title', '')),
            'meta_description' => trim((string) $request->post('meta_description', '')),
            'meta_keywords' => trim((string) $request->post('meta_keywords', '')),
            'og_title' => trim((string) $request->post('og_title', '')),
            'og_description' => trim((string) $request->post('og_description', '')),
            'canonical_base_url' => rtrim(trim((string) $request->post('canonical_base_url', '')), '/'),
            'robots_index' => $request->post('robots_index') === '1' ? '1' : '0',
        ];

        $v = (new ValidationService())
            ->required('site_title', $data['site_title'], 'Site Title')
            ->maxLength('site_title', $data['site_title'], 160, 'Site Title')
            ->required('meta_description', $data['meta_description'], 'Meta Description')
            ->maxLength('meta_description', $data['meta_description'], 320, 'Meta Description')
            ->safeUrl('canonical_base_url', $data['canonical_base_url'], 'Canonical Base URL');

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/seo', 'danger', 'Please fix the SEO settings errors.');
        }

        (new SiteSetting())->upsertMany($data, 'seo');
        $this->auditAction('settings_update', 'site_settings', 'seo', 'Updated SEO metadata settings', $request);
        return $this->redirectWithFlash('/admin/seo', 'success', 'SEO settings saved.');
    }
}
