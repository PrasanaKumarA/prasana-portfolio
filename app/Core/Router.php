<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int, array{method: string, pattern: string, regex: string, params: array<int, string>, handler: callable|array, middleware: array<int, class-string>}> */
    private array $routes = [];

    public function get(string $pattern, callable|array $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    public function post(string $pattern, callable|array $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    private function add(string $method, string $pattern, callable|array $handler, array $middleware): void
    {
        $normalized = Request::normalizePath($pattern);
        $params = [];
        $regex = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', static function (array $m) use (&$params): string {
            $params[] = $m[1];
            return '([^/]+)';
        }, $normalized);

        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $normalized,
            'regex' => '#^' . $regex . '$#',
            'params' => $params,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(Request $request): Response
    {
        $method = $request->method();
        if ($method === 'HEAD') {
            $method = 'GET';
        }
        $path = $request->path();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }

            array_shift($matches);
            $routeParams = [];
            foreach ($route['params'] as $idx => $name) {
                $routeParams[$name] = rawurldecode((string) ($matches[$idx] ?? ''));
            }

            $coreAction = function (Request $req) use ($route, $routeParams): Response {
                $handler = $route['handler'];
                if (is_array($handler)) {
                    [$class, $action] = $handler;
                    $instance = new $class();
                    return $instance->$action($req, $routeParams);
                }
                return $handler($req, $routeParams);
            };

            $pipeline = array_reduce(
                array_reverse($route['middleware']),
                static function (callable $next, string $middlewareClass): callable {
                    return static function (Request $req) use ($middlewareClass, $next): Response {
                        $mw = new $middlewareClass();
                        return $mw->handle($req, $next);
                    };
                },
                $coreAction
            );

            $response = $pipeline($request);
            return $request->method() === 'HEAD'
                ? new Response('', $response->status(), $response->headers())
                : $response;
        }

        $isAdmin = str_starts_with($path, '/admin');
        $html = View::render('public/error', [
            'title' => '404 — Page Not Found',
            'code' => 404,
            'heading' => 'Page Not Found',
            'message' => 'The requested page could not be found.',
            'backUrl' => $isAdmin ? '/admin' : '/',
        ]);
        return Response::html($html, 404);
    }
}
