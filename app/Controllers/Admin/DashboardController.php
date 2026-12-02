<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Models\AuditLog;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;

final class DashboardController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $projectModel = new Project();
        $skillModel = new Skill();
        $expModel = new Experience();
        $messageModel = new Message();
        $certModel = new Certification();
        $eduModel = new Education();
        $profile = (new Profile())->getPrimary();
        $auditLogs = (new AuditLog())->recent(8);
        $recentMessages = $messageModel->latest(5);

        return $this->renderAdmin('admin/dashboard', [
            'title' => 'Dashboard — Admin CMS',
            'activeNav' => 'dashboard',
            'stats' => [
                'projects' => $projectModel->countAll(),
                'skills' => $skillModel->countAll(),
                'experiences' => $expModel->countAll(),
                'messages_total' => $messageModel->countAll(),
                'messages_unread' => $messageModel->countUnread(),
                'certifications' => $certModel->countAll(),
                'education' => $eduModel->countAll(),
            ],
            'profile' => $profile,
            'recentMessages' => $recentMessages,
            'auditLogs' => $auditLogs,
        ]);
    }
}
