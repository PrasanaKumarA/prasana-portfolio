<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Config;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Services\AuthService;
use App\Services\RateLimiterService;
use App\Services\ValidationService;

final class AuthController
{
    public function showLogin(Request $request): Response
    {
        $auth = new AuthService();
        if ($auth->check()) {
            return Response::redirect('/admin');
        }

        $needsBootstrap = !$auth->hasAnyAdmin();
        $hasSetupToken = strlen(trim((string) Config::get('app.admin_setup_token', ''))) >= 16;

        $html = View::render('admin/login', [
            'title' => 'Admin Login — Portfolio CMS',
            'flashes' => Session::pullFlashes(),
            'errors' => Session::pullErrors(),
            'needsBootstrap' => $needsBootstrap,
            'setupWebAvailable' => $needsBootstrap && $hasSetupToken,
        ], 'auth');

        return Response::html($html);
    }

    public function login(Request $request): Response
    {
        $auth = new AuthService();
        if ($auth->check()) {
            return Response::redirect('/admin');
        }

        $identity = trim((string) $request->post('identity', ''));
        $password = (string) $request->post('password', '');

        $result = $auth->attemptLogin($identity, $password, $request);
        if (!$result['ok']) {
            Session::setOld(['identity' => $identity]);
            Session::flash('danger', (string) ($result['error'] ?? 'Authentication failed.'));
            return Response::redirect('/admin/login');
        }

        Session::flash('success', 'Welcome back, ' . ($result['admin']['name'] ?? 'Admin') . '.');
        return Response::redirect('/admin');
    }

    public function logout(Request $request): Response
    {
        (new AuthService())->logout($request);
        Session::flash('success', 'You have been securely signed out.');
        return Response::redirect('/admin/login');
    }

    public function logoutGetRedirect(Request $request): Response
    {
        return Response::redirect('/admin');
    }

    public function showSetup(Request $request): Response
    {
        $auth = new AuthService();
        if ($auth->hasAnyAdmin()) {
            return Response::html(View::render('public/error', [
                'title' => '404 — Not Found',
                'code' => 404,
                'heading' => 'Setup Unavailable',
                'message' => 'Initial administrator setup has already been completed.',
                'backUrl' => '/admin/login',
            ]), 404);
        }

        $configuredToken = trim((string) Config::get('app.admin_setup_token', ''));
        if (strlen($configuredToken) < 16) {
            return Response::html(View::render('public/error', [
                'title' => '403 — Setup Token Not Configured',
                'code' => 403,
                'heading' => 'One-Time Setup Disabled',
                'message' => 'Set ADMIN_SETUP_TOKEN (at least 16 characters) in your server environment or run php scripts/bootstrap-admin.php via CLI.',
                'backUrl' => '/admin/login',
            ]), 403);
        }

        $html = View::render('admin/setup', [
            'title' => 'One-Time Admin Setup — Portfolio CMS',
            'flashes' => Session::pullFlashes(),
            'errors' => Session::pullErrors(),
        ], 'auth');

        return Response::html($html);
    }

    public function processSetup(Request $request): Response
    {
        $auth = new AuthService();
        if ($auth->hasAnyAdmin()) {
            return Response::redirect('/admin/login');
        }

        $configuredToken = trim((string) Config::get('app.admin_setup_token', ''));
        if (strlen($configuredToken) < 16) {
            return Response::html('Setup disabled.', 403);
        }

        $limiter = new RateLimiterService();
        $ip = $request->clientIp();
        if ($limiter->isBlocked('admin_setup', $ip)) {
            Session::flash('danger', 'Too many invalid setup attempts. Please wait before retrying.');
            return Response::redirect('/admin/setup');
        }

        $submittedToken = trim((string) $request->post('setup_token', ''));
        $name = trim((string) $request->post('name', ''));
        $username = trim((string) $request->post('username', ''));
        $email = trim((string) $request->post('email', ''));
        $password = (string) $request->post('password', '');
        $confirm = (string) $request->post('confirm_password', '');

        if (!hash_equals($configuredToken, $submittedToken)) {
            $limiter->hit('admin_setup', $ip, 5, 900);
            Session::flash('danger', 'Invalid setup token.');
            return Response::redirect('/admin/setup');
        }

        $validator = (new ValidationService())
            ->required('name', $name, 'Full name')
            ->maxLength('name', $name, 120, 'Full name')
            ->required('username', $username, 'Username')
            ->minLength('username', $username, 3, 'Username')
            ->maxLength('username', $username, 80, 'Username')
            ->required('email', $email, 'Email')
            ->email('email', $email, 'Email')
            ->passwordStrength('password', $password, 'Password');

        if ($password !== $confirm) {
            $validator->addError('confirm_password', 'Password confirmation does not match.');
        }

        if ($validator->fails()) {
            Session::setErrors($validator->errors());
            Session::setOld(['name' => $name, 'username' => $username, 'email' => $email]);
            Session::flash('danger', 'Please correct the errors below.');
            return Response::redirect('/admin/setup');
        }

        $created = $auth->createInitialAdmin($name, $username, $email, $password, $request);
        if (!$created['ok']) {
            Session::flash('danger', (string) ($created['error'] ?? 'Could not create admin account.'));
            return Response::redirect('/admin/setup');
        }

        $limiter->clear('admin_setup', $ip);
        Session::flash('success', 'Administrator account created! Remove ADMIN_SETUP_TOKEN from .env and sign in now.');
        return Response::redirect('/admin/login');
    }
}
