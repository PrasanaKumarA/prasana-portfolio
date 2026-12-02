<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Models\Message;
use App\Services\AuditLogService;
use App\Services\AuthService;

abstract class BaseAdminController
{
    protected AuthService $auth;
    protected AuditLogService $audit;

    public function __construct()
    {
        $this->auth = new AuthService();
        $this->audit = new AuditLogService();
    }

    protected function currentAdmin(): array
    {
        return $this->auth->user() ?? [];
    }

    protected function renderAdmin(string $view, array $data = []): Response
    {
        $admin = $this->currentAdmin();
        $unreadCount = (new Message())->countUnread();

        $payload = array_merge([
            'admin' => $admin,
            'unreadMessagesCount' => $unreadCount,
            'flashes' => Session::pullFlashes(),
            'errors' => Session::pullErrors(),
        ], $data);

        $html = View::render($view, $payload, 'admin');
        return Response::html($html);
    }

    protected function redirectWithFlash(string $path, string $type, string $message): Response
    {
        Session::flash($type, $message);
        return Response::redirect($path);
    }

    protected function auditAction(
        string $action,
        string $entityType,
        string|int|null $entityId,
        string $details,
        Request $request
    ): void {
        $adminId = $this->auth->id();
        $this->audit->record($action, $entityType, $entityId, $details, $adminId, $request);
    }

    /** @return array{search: string, status: string, category: string, sort: string, dir: string, page: int} */
    protected function listParams(Request $request, string $defaultSort = 'order', string $defaultDir = 'ASC'): array
    {
        $page = max(1, (int) $request->query('page', 1));
        $dir = strtoupper((string) $request->query('dir', $defaultDir)) === 'DESC' ? 'DESC' : 'ASC';

        return [
            'search' => trim((string) $request->query('search', '')),
            'status' => trim((string) $request->query('status', '')),
            'category' => trim((string) $request->query('category', '')),
            'sort' => trim((string) $request->query('sort', $defaultSort)),
            'dir' => $dir,
            'page' => $page,
        ];
    }
}
