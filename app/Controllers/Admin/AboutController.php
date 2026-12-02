<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Profile;
use App\Services\ValidationService;

final class AboutController extends BaseAdminController
{
    public function edit(Request $request): Response
    {
        return $this->renderAdmin('admin/about', [
            'title' => 'About Section Management — Admin CMS',
            'activeNav' => 'about',
            'profile' => (new Profile())->getPrimary(),
        ]);
    }

    public function update(Request $request): Response
    {
        $data = [
            'full_bio' => trim((string) $request->post('full_bio', '')),
            'about_education' => trim((string) $request->post('about_education', '')),
            'technical_interests' => trim((string) $request->post('technical_interests', '')),
            'fellowship_journey' => trim((string) $request->post('fellowship_journey', '')),
            'career_objectives' => trim((string) $request->post('career_objectives', '')),
        ];

        $validator = (new ValidationService())
            ->required('full_bio', $data['full_bio'], 'Professional Introduction')
            ->required('about_education', $data['about_education'], 'Education Background')
            ->required('technical_interests', $data['technical_interests'], 'Technical Interests')
            ->required('fellowship_journey', $data['fellowship_journey'], 'Fellowship Journey')
            ->required('career_objectives', $data['career_objectives'], 'Career Objectives');

        if ($validator->fails()) {
            Session::setErrors($validator->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/about', 'danger', 'Please complete all required About section fields.');
        }

        (new Profile())->updateAbout($data);
        $this->auditAction('update', 'about', 1, 'Updated About section narrative', $request);
        return $this->redirectWithFlash('/admin/about', 'success', 'About section updated successfully.');
    }
}
