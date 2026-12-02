<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Services\CsrfService;

final class CsrfMiddleware
{
    public function handle(Request $request, callable $next): Response
    {
        if ($request->isPost()) {
            $token = $request->post('_csrf_token') ?? $request->header('x-csrf-token');
            if (!CsrfService::verify(is_string($token) ? $token : null)) {
                if ($request->wantsJson()) {
                    return Response::json(['error' => 'Invalid or expired CSRF token.'], 403);
                }
                $backUrl = str_starts_with($request->path(), '/admin') ? '/admin/login' : '/';
                $html = View::render('public/error', [
                    'title' => '403 — Security Verification Failed',
                    'code' => 403,
                    'heading' => 'Security Token Mismatch',
                    'message' => 'Your form session expired or failed CSRF verification. Please go back, refresh the page, and try again.',
                    'backUrl' => $backUrl,
                ]);
                return Response::html($html, 403);
            }
        }

        return $next($request);
    }
}
