<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\Admin\AboutController;
use App\Controllers\Admin\AccountController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\CertificationsController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\EducationController;
use App\Controllers\Admin\ExperienceController;
use App\Controllers\Admin\MessagesController;
use App\Controllers\Admin\ProfileController;
use App\Controllers\Admin\ProjectCategoriesController;
use App\Controllers\Admin\ProjectsController;
use App\Controllers\Admin\ResumeController;
use App\Controllers\Admin\SeoController;
use App\Controllers\Admin\SettingsController;
use App\Controllers\Admin\SkillCategoriesController;
use App\Controllers\Admin\SkillsController;
use App\Controllers\Admin\SocialLinksController;
use App\Controllers\PublicController;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\SecurityHeadersMiddleware;
use Throwable;

final class Application
{
    private Router $router;

    public function __construct()
    {
        $this->router = new Router();
        $this->registerRoutes();
    }

    public function run(): void
    {
        $request = Request::fromGlobals();
        $response = $this->handleRequest($request);
        $response->send();
    }

    public function handleRequest(Request $request): Response
    {
        Session::start($request);

        try {
            if (config('app.force_https', false) && !$request->isHttps() && PHP_SAPI !== 'cli') {
                $target = 'https://' . $request->host() . $request->path();
                return Response::redirect($target, 301);
            }

            $headersMiddleware = new SecurityHeadersMiddleware();
            return $headersMiddleware->handle($request, fn (Request $req): Response => $this->router->dispatch($req));
        } catch (Throwable $e) {
            app_log('error', 'Unhandled application exception', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'path' => $request->path(),
            ]);

            $debug = (bool) config('app.debug', false) && config('app.env', 'production') !== 'production';
            $message = $debug
                ? $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')'
                : 'An unexpected server error occurred. Please try again later.';

            if ($request->wantsJson()) {
                return Response::json(['error' => $message], 500);
            }

            try {
                $html = View::render('public/error', [
                    'title' => '500 — Server Error',
                    'code' => 500,
                    'heading' => 'Server Error',
                    'message' => $message,
                    'backUrl' => '/',
                ]);
                return Response::html($html, 500);
            } catch (Throwable) {
                return Response::text('Server Error', 500);
            }
        }
    }

    private function registerRoutes(): void
    {
        // Public routes
        $this->router->get('/', [PublicController::class, 'home']);
        $this->router->get('/projects/{slug}', [PublicController::class, 'projectDetail']);
        $this->router->get('/resume/download', [PublicController::class, 'downloadResume']);
        $this->router->post('/contact', [PublicController::class, 'submitContact'], [CsrfMiddleware::class]);
        $this->router->get('/sitemap.xml', [PublicController::class, 'sitemap']);
        $this->router->get('/robots.txt', [PublicController::class, 'robots']);

        // Admin Authentication & One-Time Setup
        $this->router->get('/admin/login', [AuthController::class, 'showLogin']);
        $this->router->post('/admin/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);
        $this->router->post('/admin/logout', [AuthController::class, 'logout'], [AuthMiddleware::class, CsrfMiddleware::class]);
        $this->router->get('/admin/logout', [AuthController::class, 'logoutGetRedirect'], [AuthMiddleware::class]);
        $this->router->get('/admin/setup', [AuthController::class, 'showSetup']);
        $this->router->post('/admin/setup', [AuthController::class, 'processSetup'], [CsrfMiddleware::class]);

        // Protected Admin Routes
        $auth = [AuthMiddleware::class];
        $authCsrf = [AuthMiddleware::class, CsrfMiddleware::class];

        $this->router->get('/admin', [DashboardController::class, 'index'], $auth);
        $this->router->get('/admin/dashboard', [DashboardController::class, 'index'], $auth);

        // Profile & About
        $this->router->get('/admin/profile', [ProfileController::class, 'edit'], $auth);
        $this->router->post('/admin/profile', [ProfileController::class, 'update'], $authCsrf);
        $this->router->get('/admin/about', [AboutController::class, 'edit'], $auth);
        $this->router->post('/admin/about', [AboutController::class, 'update'], $authCsrf);

        // Skills & Skill Categories
        $this->router->get('/admin/skills', [SkillsController::class, 'index'], $auth);
        $this->router->get('/admin/skills/create', [SkillsController::class, 'create'], $auth);
        $this->router->post('/admin/skills/store', [SkillsController::class, 'store'], $authCsrf);
        $this->router->get('/admin/skills/{id}/edit', [SkillsController::class, 'edit'], $auth);
        $this->router->post('/admin/skills/{id}/update', [SkillsController::class, 'update'], $authCsrf);
        $this->router->post('/admin/skills/{id}/delete', [SkillsController::class, 'delete'], $authCsrf);

        $this->router->get('/admin/skill-categories', [SkillCategoriesController::class, 'index'], $auth);
        $this->router->get('/admin/skill-categories/create', [SkillCategoriesController::class, 'create'], $auth);
        $this->router->post('/admin/skill-categories/store', [SkillCategoriesController::class, 'store'], $authCsrf);
        $this->router->get('/admin/skill-categories/{id}/edit', [SkillCategoriesController::class, 'edit'], $auth);
        $this->router->post('/admin/skill-categories/{id}/update', [SkillCategoriesController::class, 'update'], $authCsrf);
        $this->router->post('/admin/skill-categories/{id}/delete', [SkillCategoriesController::class, 'delete'], $authCsrf);

        // Experience
        $this->router->get('/admin/experience', [ExperienceController::class, 'index'], $auth);
        $this->router->get('/admin/experience/create', [ExperienceController::class, 'create'], $auth);
        $this->router->post('/admin/experience/store', [ExperienceController::class, 'store'], $authCsrf);
        $this->router->get('/admin/experience/{id}/edit', [ExperienceController::class, 'edit'], $auth);
        $this->router->post('/admin/experience/{id}/update', [ExperienceController::class, 'update'], $authCsrf);
        $this->router->post('/admin/experience/{id}/delete', [ExperienceController::class, 'delete'], $authCsrf);

        // Projects & Project Categories
        $this->router->get('/admin/projects', [ProjectsController::class, 'index'], $auth);
        $this->router->get('/admin/projects/create', [ProjectsController::class, 'create'], $auth);
        $this->router->post('/admin/projects/store', [ProjectsController::class, 'store'], $authCsrf);
        $this->router->get('/admin/projects/{id}/edit', [ProjectsController::class, 'edit'], $auth);
        $this->router->post('/admin/projects/{id}/update', [ProjectsController::class, 'update'], $authCsrf);
        $this->router->post('/admin/projects/{id}/delete', [ProjectsController::class, 'delete'], $authCsrf);
        $this->router->post('/admin/projects/{id}/images/{imageId}/delete', [ProjectsController::class, 'deleteGalleryImage'], $authCsrf);

        $this->router->get('/admin/project-categories', [ProjectCategoriesController::class, 'index'], $auth);
        $this->router->get('/admin/project-categories/create', [ProjectCategoriesController::class, 'create'], $auth);
        $this->router->post('/admin/project-categories/store', [ProjectCategoriesController::class, 'store'], $authCsrf);
        $this->router->get('/admin/project-categories/{id}/edit', [ProjectCategoriesController::class, 'edit'], $auth);
        $this->router->post('/admin/project-categories/{id}/update', [ProjectCategoriesController::class, 'update'], $authCsrf);
        $this->router->post('/admin/project-categories/{id}/delete', [ProjectCategoriesController::class, 'delete'], $authCsrf);

        // Education
        $this->router->get('/admin/education', [EducationController::class, 'index'], $auth);
        $this->router->get('/admin/education/create', [EducationController::class, 'create'], $auth);
        $this->router->post('/admin/education/store', [EducationController::class, 'store'], $authCsrf);
        $this->router->get('/admin/education/{id}/edit', [EducationController::class, 'edit'], $auth);
        $this->router->post('/admin/education/{id}/update', [EducationController::class, 'update'], $authCsrf);
        $this->router->post('/admin/education/{id}/delete', [EducationController::class, 'delete'], $authCsrf);

        // Certifications
        $this->router->get('/admin/certifications', [CertificationsController::class, 'index'], $auth);
        $this->router->get('/admin/certifications/create', [CertificationsController::class, 'create'], $auth);
        $this->router->post('/admin/certifications/store', [CertificationsController::class, 'store'], $authCsrf);
        $this->router->get('/admin/certifications/{id}/edit', [CertificationsController::class, 'edit'], $auth);
        $this->router->post('/admin/certifications/{id}/update', [CertificationsController::class, 'update'], $authCsrf);
        $this->router->post('/admin/certifications/{id}/delete', [CertificationsController::class, 'delete'], $authCsrf);

        // Social Links
        $this->router->get('/admin/social-links', [SocialLinksController::class, 'index'], $auth);
        $this->router->get('/admin/social-links/create', [SocialLinksController::class, 'create'], $auth);
        $this->router->post('/admin/social-links/store', [SocialLinksController::class, 'store'], $authCsrf);
        $this->router->get('/admin/social-links/{id}/edit', [SocialLinksController::class, 'edit'], $auth);
        $this->router->post('/admin/social-links/{id}/update', [SocialLinksController::class, 'update'], $authCsrf);
        $this->router->post('/admin/social-links/{id}/delete', [SocialLinksController::class, 'delete'], $authCsrf);

        // Resume
        $this->router->get('/admin/resume', [ResumeController::class, 'index'], $auth);
        $this->router->post('/admin/resume', [ResumeController::class, 'upload'], $authCsrf);
        $this->router->post('/admin/resume/delete', [ResumeController::class, 'delete'], $authCsrf);

        // Contact Messages
        $this->router->get('/admin/messages', [MessagesController::class, 'index'], $auth);
        $this->router->get('/admin/messages/{id}', [MessagesController::class, 'show'], $auth);
        $this->router->post('/admin/messages/{id}/read', [MessagesController::class, 'markRead'], $authCsrf);
        $this->router->post('/admin/messages/{id}/unread', [MessagesController::class, 'markUnread'], $authCsrf);
        $this->router->post('/admin/messages/{id}/delete', [MessagesController::class, 'delete'], $authCsrf);

        // SEO, Website Settings, Account & Audit
        $this->router->get('/admin/seo', [SeoController::class, 'edit'], $auth);
        $this->router->post('/admin/seo', [SeoController::class, 'update'], $authCsrf);
        $this->router->get('/admin/settings', [SettingsController::class, 'edit'], $auth);
        $this->router->post('/admin/settings', [SettingsController::class, 'update'], $authCsrf);
        $this->router->get('/admin/account', [AccountController::class, 'edit'], $auth);
        $this->router->post('/admin/account/profile', [AccountController::class, 'updateProfile'], $authCsrf);
        $this->router->post('/admin/account/password', [AccountController::class, 'updatePassword'], $authCsrf);
    }
}
