<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Profile;
use App\Services\UploadService;
use App\Services\ValidationService;

final class ProfileController extends BaseAdminController
{
    public function edit(Request $request): Response
    {
        $profile = (new Profile())->getPrimary();

        return $this->renderAdmin('admin/profile', [
            'title' => 'Profile Management — Admin CMS',
            'activeNav' => 'profile',
            'profile' => $profile,
        ]);
    }

    public function update(Request $request): Response
    {
        $profileModel = new Profile();
        $existing = $profileModel->getPrimary();

        $data = [
            'full_name' => trim((string) $request->post('full_name', '')),
            'headline' => trim((string) $request->post('headline', '')),
            'short_bio' => trim((string) $request->post('short_bio', '')),
            'full_bio' => trim((string) $request->post('full_bio', '')),
            'email' => trim((string) $request->post('email', '')),
            'location' => trim((string) $request->post('location', '')),
            'availability_status' => trim((string) $request->post('availability_status', '')),
            'is_available' => $request->post('is_available') === '1' ? 1 : 0,
            'profile_image' => $existing['profile_image'] ?? null,
        ];

        $validator = (new ValidationService())
            ->required('full_name', $data['full_name'], 'Full Name')
            ->maxLength('full_name', $data['full_name'], 120, 'Full Name')
            ->required('headline', $data['headline'], 'Professional Headline')
            ->maxLength('headline', $data['headline'], 190, 'Professional Headline')
            ->required('short_bio', $data['short_bio'], 'Short Biography')
            ->required('full_bio', $data['full_bio'], 'Full Biography')
            ->required('email', $data['email'], 'Public Email')
            ->email('email', $data['email'], 'Public Email')
            ->maxLength('location', $data['location'], 150, 'Location')
            ->maxLength('availability_status', $data['availability_status'], 120, 'Availability Status');

        $uploader = new UploadService();
        $file = $request->file('profile_image');
        $removeImage = $request->post('remove_profile_image') === '1';

        if ($file !== null && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = $uploader->uploadImage($file, 'profile');
            if (!$upload['ok']) {
                $validator->addError('profile_image', (string) ($upload['error'] ?? 'Invalid image upload.'));
            } else {
                if (!empty($existing['profile_image'])) {
                    $uploader->deleteUploadedFile((string) $existing['profile_image']);
                }
                $data['profile_image'] = $upload['path'];
            }
        } elseif ($removeImage && !empty($existing['profile_image'])) {
            $uploader->deleteUploadedFile((string) $existing['profile_image']);
            $data['profile_image'] = null;
        }

        if ($validator->fails()) {
            Session::setErrors($validator->errors());
            Session::setOld($data);
            return $this->redirectWithFlash('/admin/profile', 'danger', 'Please resolve the validation errors.');
        }

        $profileModel->updateProfile($data);
        $this->auditAction('update', 'profile', 1, 'Updated portfolio profile information', $request);
        return $this->redirectWithFlash('/admin/profile', 'success', 'Profile information updated successfully.');
    }
}
