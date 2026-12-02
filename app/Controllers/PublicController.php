<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Config;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Models\Message;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Services\PortfolioService;
use App\Services\RateLimiterService;
use App\Services\ValidationService;

final class PublicController
{
    public function home(Request $request): Response
    {
        $service = new PortfolioService();
        $data = $service->getHomeData($request);
        $data['errors'] = Session::pullErrors();
        $data['flashes'] = Session::pullFlashes();
        $data['request'] = $request;

        $html = View::render('public/home', $data, 'public');
        return Response::html($html);
    }

    public function projectDetail(Request $request, array $params): Response
    {
        $slug = trim((string) ($params['slug'] ?? ''));
        $project = (new Project())->findVisibleBySlug($slug);
        $service = new PortfolioService();
        $baseData = $service->getHomeData($request);

        if ($project === null) {
            $html = View::render('public/error', [
                'title' => '404 — Project Not Found',
                'code' => 404,
                'heading' => 'Project Not Found',
                'message' => 'The requested project could not be found or is currently hidden.',
                'backUrl' => '/#projects',
            ]);
            return Response::html($html, 404);
        }

        $baseUrl = $service->resolveCanonicalBase($baseData['settings'], $request);
        $baseData['project'] = $project;
        $baseData['seo'] = [
            'title' => $project['title'] . ' | ' . ($baseData['profile']['full_name'] ?? 'Portfolio'),
            'description' => $project['short_description'],
            'keywords' => $project['tech_stack'],
            'og_title' => $project['title'],
            'og_description' => $project['short_description'],
            'canonical_url' => $baseUrl . '/projects/' . rawurlencode((string) $project['slug']),
            'robots' => ($baseData['settings']['robots_index'] ?? '1') === '1' ? 'index, follow' : 'noindex, nofollow',
        ];
        $baseData['flashes'] = Session::pullFlashes();

        $html = View::render('public/project_detail', $baseData, 'public');
        return Response::html($html);
    }

    public function downloadResume(Request $request): Response
    {
        $profile = (new Profile())->getPrimary();
        $relativePath = (string) ($profile['resume_path'] ?? '');
        if ($relativePath === '') {
            $html = View::render('public/error', [
                'title' => 'Resume Not Available',
                'code' => 404,
                'heading' => 'Resume Not Uploaded Yet',
                'message' => 'A downloadable PDF resume has not been published yet. Please check back later or reach out via the contact form.',
                'backUrl' => '/#contact',
            ]);
            return Response::html($html, 404);
        }

        $uploadsRoot = realpath((string) Config::get('app.paths.uploads', PUBLIC_PATH . '/uploads'));
        $cleanRel = ltrim(str_replace('\\', '/', $relativePath), '/');
        $fullPath = $uploadsRoot !== false ? realpath($uploadsRoot . '/' . $cleanRel) : false;

        if (
            $uploadsRoot === false ||
            $fullPath === false ||
            !str_starts_with($fullPath, $uploadsRoot . DIRECTORY_SEPARATOR) ||
            !is_file($fullPath)
        ) {
            return Response::html(View::render('public/error', [
                'title' => '404 — Resume Missing',
                'code' => 404,
                'heading' => 'Resume File Not Found',
                'message' => 'The requested resume file is unavailable.',
                'backUrl' => '/',
            ]), 404);
        }

        $downloadName = (string) ($profile['resume_filename'] ?: 'Prasana_Kumar_A_Resume.pdf');
        return Response::fileDownload($fullPath, $downloadName, 'application/pdf');
    }

    public function submitContact(Request $request): Response
    {
        $settings = (new SiteSetting())->allKeyed();
        if (($settings['contact_enabled'] ?? '1') !== '1') {
            if ($request->wantsJson()) {
                return Response::json(['ok' => false, 'message' => 'Contact submissions are currently disabled.'], 403);
            }
            Session::flash('danger', 'Contact submissions are currently disabled.');
            return Response::redirect('/#contact');
        }

        // Spam protection: honeypot trap
        $honeypot = trim((string) $request->post('company_website', ''));
        if ($honeypot !== '') {
            if ($request->wantsJson()) {
                return Response::json(['ok' => false, 'message' => 'Spam submission rejected.'], 422);
            }
            Session::flash('danger', 'Unable to verify your submission. Please try again.');
            return Response::redirect('/#contact');
        }

        // Rate limiting
        $rateLimiter = new RateLimiterService();
        $ip = $request->clientIp();
        $maxSubmissions = (int) Config::get('security.rate_limits.contact_max_submissions', 5);
        $windowSeconds = (int) Config::get('security.rate_limits.contact_window_seconds', 3600);

        if ($rateLimiter->isBlocked('contact', $ip)) {
            $msg = 'You have sent too many messages recently. Please wait before submitting again.';
            if ($request->wantsJson()) {
                return Response::json(['ok' => false, 'message' => $msg], 429);
            }
            Session::flash('danger', $msg);
            return Response::redirect('/#contact');
        }

        $name = trim((string) $request->post('sender_name', ''));
        $email = trim((string) $request->post('sender_email', ''));
        $subject = trim((string) $request->post('subject', ''));
        $body = trim((string) $request->post('message_body', ''));

        $validator = (new ValidationService())
            ->required('sender_name', $name, 'Your name')
            ->maxLength('sender_name', $name, 120, 'Your name')
            ->required('sender_email', $email, 'Email address')
            ->email('sender_email', $email, 'Email address')
            ->maxLength('sender_email', $email, 190, 'Email address')
            ->required('subject', $subject, 'Subject')
            ->maxLength('subject', $subject, 190, 'Subject')
            ->required('message_body', $body, 'Message')
            ->minLength('message_body', $body, 10, 'Message')
            ->maxLength('message_body', $body, 4000, 'Message');

        // Basic spam pattern protection (excessive URL stuffing)
        if ($body !== '' && preg_match_all('#https?://#i', $body) > 3) {
            $validator->addError('message_body', 'Please remove excessive external links from your message.');
        }

        if ($validator->fails()) {
            $errors = $validator->errors();
            if ($request->wantsJson()) {
                return Response::json(['ok' => false, 'message' => 'Please correct the highlighted fields.', 'errors' => $errors], 422);
            }
            Session::setErrors($errors);
            Session::setOld([
                'sender_name' => $name,
                'sender_email' => $email,
                'subject' => $subject,
                'message_body' => $body,
            ]);
            Session::flash('danger', 'Please fix the errors in the contact form.');
            return Response::redirect('/#contact');
        }

        $rateLimiter->hit('contact', $ip, $maxSubmissions, $windowSeconds);

        (new Message())->create([
            'sender_name' => $name,
            'sender_email' => strtolower($email),
            'subject' => $subject,
            'message_body' => $body,
            'ip_address' => $ip,
            'user_agent' => $request->userAgent(),
        ]);

        $successMessage = 'Thank you for your message. It has been received and stored safely.';
        if ($request->wantsJson()) {
            return Response::json(['ok' => true, 'message' => $successMessage], 201);
        }

        Session::flash('success', $successMessage);
        return Response::redirect('/#contact');
    }

    public function sitemap(Request $request): Response
    {
        $service = new PortfolioService();
        $settings = (new SiteSetting())->allKeyed();
        $baseUrl = $service->resolveCanonicalBase($settings, $request);
        $projects = (new Project())->allVisible();

        $urls = [
            ['loc' => $baseUrl . '/', 'lastmod' => date('Y-m-d'), 'priority' => '1.0'],
        ];

        foreach ($projects as $project) {
            $lastmod = !empty($project['updated_at'])
                ? date('Y-m-d', strtotime((string) $project['updated_at']))
                : date('Y-m-d');
            $urls[] = [
                'loc' => $baseUrl . '/projects/' . rawurlencode((string) $project['slug']),
                'lastmod' => $lastmod,
                'priority' => '0.8',
            ];
        }

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= '    <lastmod>' . htmlspecialchars($item['lastmod'], ENT_XML1, 'UTF-8') . "</lastmod>\n";
            $xml .= '    <priority>' . htmlspecialchars($item['priority'], ENT_XML1, 'UTF-8') . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>\n";

        return Response::xml($xml);
    }

    public function robots(Request $request): Response
    {
        $service = new PortfolioService();
        $settings = (new SiteSetting())->allKeyed();
        $baseUrl = $service->resolveCanonicalBase($settings, $request);
        $allowIndex = ($settings['robots_index'] ?? '1') === '1';

        $lines = [
            'User-agent: *',
        ];
        if ($allowIndex) {
            $lines[] = 'Allow: /';
            $lines[] = 'Disallow: /admin';
            $lines[] = 'Disallow: /admin/';
            $lines[] = 'Disallow: /_private/';
        } else {
            $lines[] = 'Disallow: /';
        }
        $lines[] = 'Sitemap: ' . $baseUrl . '/sitemap.xml';

        return Response::text(implode("\n", $lines) . "\n");
    }
}
