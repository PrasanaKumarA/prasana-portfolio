<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Models\Message;

final class MessagesController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $filters = $this->listParams($request, 'created_at', 'DESC');
        $result = (new Message())->paginateList(
            $filters['search'],
            $filters['status'],
            $filters['sort'],
            $filters['dir'],
            $filters['page']
        );

        return $this->renderAdmin('admin/messages/index', [
            'title' => 'Contact Messages — Admin CMS',
            'activeNav' => 'messages',
            'items' => $result['items'],
            'pagination' => $result['pagination'],
            'filters' => $filters,
        ]);
    }

    public function show(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Message();
        $message = $model->find($id);
        if ($message === null) {
            return $this->redirectWithFlash('/admin/messages', 'danger', 'Message not found.');
        }

        if ((int) $message['is_read'] === 0) {
            $model->markRead($id);
            $message = $model->find($id) ?? $message;
        }

        return $this->renderAdmin('admin/messages/view', [
            'title' => 'View Message — Admin CMS',
            'activeNav' => 'messages',
            'item' => $message,
        ]);
    }

    public function markRead(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Message();
        if ($model->find($id) === null) {
            return $this->redirectWithFlash('/admin/messages', 'danger', 'Message not found.');
        }

        $model->markRead($id);
        return $this->redirectWithFlash('/admin/messages', 'success', 'Message marked as read.');
    }

    public function markUnread(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Message();
        if ($model->find($id) === null) {
            return $this->redirectWithFlash('/admin/messages', 'danger', 'Message not found.');
        }

        $model->markUnread($id);
        return $this->redirectWithFlash('/admin/messages', 'success', 'Message marked as unread.');
    }

    public function delete(Request $request, array $params): Response
    {
        $id = (int) ($params['id'] ?? 0);
        $model = new Message();
        $item = $model->find($id);
        if ($item === null) {
            return $this->redirectWithFlash('/admin/messages', 'danger', 'Message not found.');
        }

        $model->deleteById($id);
        $this->auditAction('message_delete', 'message', $id, 'Deleted message from: ' . $item['sender_email'], $request);
        return $this->redirectWithFlash('/admin/messages', 'success', 'Message deleted.');
    }
}
