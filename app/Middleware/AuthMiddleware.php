<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Services\AuthService;

final class AuthMiddleware
{
    public function handle(Request $request, callable $next): Response
    {
        $auth = new AuthService();
        if (!$auth->check()) {
            if ($request->wantsJson()) {
                return Response::json(['error' => 'Authentication required.'], 401);
            }
            return Response::redirect('/admin/login');
        }

        return $next($request);
    }
}
