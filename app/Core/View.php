<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    public static function render(string $template, array $data = [], ?string $layout = null): string
    {
        $viewsDir = (string) Config::get('app.paths.views', PRIVATE_PATH . '/app/Views');
        $templatePath = $viewsDir . '/' . ltrim($template, '/') . '.php';

        if (!is_file($templatePath)) {
            throw new RuntimeException('View not found: ' . $template);
        }

        $content = self::evaluate($templatePath, $data);

        if ($layout === null || $layout === '') {
            Session::clearOld();
            return $content;
        }

        $layoutPath = $viewsDir . '/layouts/' . ltrim($layout, '/') . '.php';
        if (!is_file($layoutPath)) {
            throw new RuntimeException('Layout not found: ' . $layout);
        }

        $output = self::evaluate($layoutPath, array_merge($data, ['content' => $content]));
        Session::clearOld();
        return $output;
    }

    public static function partial(string $partial, array $data = []): string
    {
        $viewsDir = (string) Config::get('app.paths.views', PRIVATE_PATH . '/app/Views');
        $partialPath = $viewsDir . '/partials/' . ltrim($partial, '/') . '.php';

        if (!is_file($partialPath)) {
            return '';
        }

        return self::evaluate($partialPath, $data);
    }

    private static function evaluate(string $__path, array $__data): string
    {
        extract($__data, EXTR_SKIP);
        ob_start();
        try {
            require $__path;
            return (string) ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
    }
}
