<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\SiteSetting;
use App\Services\ValidationService;

final class SettingsController extends BaseAdminController
{
    public function edit(Request $request): Response
    {
        return $this->renderAdmin('admin/settings', [
            'title' => 'Website Settings — Admin CMS',
            'activeNav' => 'settings',
            'settings' => (new SiteSetting())->allKeyed(),
        ]);
    }

    public function update(Request $request): Response
    {
        $data = [
            'site_brand_name' => trim((string) $request->post('site_brand_name', '')),
            'site_tagline' => trim((string) $request->post('site_tagline', '')),
            'footer_text' => trim((string) $request->post('footer_text', '')),
            'default_theme' => trim((string) $request->post('default_theme', 'dark')),
            'contact_enabled' => $request->post('contact_enabled') === '1' ? '1' : '0',
            'contact_intro' => trim((string) $request->post('contact_intro', '')),
            'show_certifications_section' => $request->post('show_certifications_section') === '1' ? '1' : '0',
        ];

        $v = (new ValidationService())
            ->required('site_brand_name', $data['site_brand_name'], 'Brand Name')
            ->maxLength('site_brand_name', $data['site_brand_name'], 120, 'Brand Name')
            ->inList('default_theme', $data['default_theme'], ['dark', 'light'], 'Default Theme');

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/settings', 'danger', 'Please fix the settings errors.');
        }

        (new SiteSetting())->upsertMany($data, 'general');
        $this->auditAction('settings_update', 'site_settings', 'general', 'Updated website general settings', $request);
        return $this->redirectWithFlash('/admin/settings', 'success', 'Website settings updated.');
    }
}
