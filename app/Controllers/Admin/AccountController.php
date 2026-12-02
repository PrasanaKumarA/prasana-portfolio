<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Admin;
use App\Services\ValidationService;

final class AccountController extends BaseAdminController
{
    public function edit(Request $request): Response
    {
        return $this->renderAdmin('admin/account', [
            'title' => 'Account Settings — Admin CMS',
            'activeNav' => 'account',
            'account' => $this->currentAdmin(),
        ]);
    }

    public function updateProfile(Request $request): Response
    {
        $admin = $this->currentAdmin();
        $id = (int) ($admin['id'] ?? 0);

        $name = trim((string) $request->post('name', ''));
        $username = trim((string) $request->post('username', ''));
        $email = trim((string) $request->post('email', ''));

        $v = (new ValidationService())
            ->required('name', $name, 'Full Name')
            ->maxLength('name', $name, 120, 'Full Name')
            ->required('username', $username, 'Username')
            ->minLength('username', $username, 3, 'Username')
            ->maxLength('username', $username, 80, 'Username')
            ->required('email', $email, 'Email')
            ->email('email', $email, 'Email');

        $adminModel = new Admin();
        if (!$v->fails() && $adminModel->existsUsernameOrEmail($username, $email, $id)) {
            $v->addError('username', 'Username or email is already in use.');
        }

        if ($v->fails()) {
            Session::setErrors($v->errors());
            Session::setOld(['name' => $name, 'username' => $username, 'email' => $email]);
            return $this->redirectWithFlash('/admin/account', 'danger', 'Please correct your account details.');
        }

        $adminModel->updateProfile($id, $name, $username, $email);
        $this->auditAction('update', 'admin', $id, 'Updated admin account profile', $request);
        return $this->redirectWithFlash('/admin/account', 'success', 'Account details updated.');
    }

    public function updatePassword(Request $request): Response
    {
        $admin = $this->currentAdmin();
        $id = (int) ($admin['id'] ?? 0);

        $current = (string) $request->post('current_password', '');
        $new = (string) $request->post('new_password', '');
        $confirm = (string) $request->post('confirm_password', '');

        $v = (new ValidationService())
            ->required('current_password', $current, 'Current Password')
            ->passwordStrength('new_password', $new, 'New Password');

        if ($current !== '' && !$this->auth->verifyPassword($id, $current)) {
            $v->addError('current_password', 'Current password is incorrect.');
        }
        if ($new !== $confirm) {
            $v->addError('confirm_password', 'Password confirmation does not match.');
        }

        if ($v->fails()) {
            Session::setErrors($v->errors());
            return $this->redirectWithFlash('/admin/account', 'danger', 'Unable to update password.');
        }

        $this->auth->updatePassword($id, $new, $request);
        return $this->redirectWithFlash('/admin/account', 'success', 'Password changed successfully.');
    }
}
