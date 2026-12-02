<?php
$active = $activeNav ?? '';
$unread = (int) ($unreadMessagesCount ?? 0);
?>
<aside id="adminSidebar" class="admin-sidebar p-3" aria-label="Admin Navigation">
    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-secondary-subtle">
        <a href="/admin" class="text-white text-decoration-none fw-bold d-flex align-items-center gap-2">
            <span class="badge text-bg-primary">PK</span>
            <span>Portfolio CMS</span>
        </a>
        <button id="sidebarCloseBtn" type="button" class="btn btn-sm btn-outline-light d-lg-none" aria-label="Close sidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="nav flex-column gap-1 flex-grow-1 overflow-auto">
        <a class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="/admin">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="admin-sidebar-section">Portfolio Content</div>
        <a class="nav-link <?= $active === 'profile' ? 'active' : '' ?>" href="/admin/profile">
            <i class="bi bi-person-badge"></i> Profile
        </a>
        <a class="nav-link <?= $active === 'about' ? 'active' : '' ?>" href="/admin/about">
            <i class="bi bi-file-person"></i> About
        </a>
        <a class="nav-link <?= $active === 'skills' ? 'active' : '' ?>" href="/admin/skills">
            <i class="bi bi-tools"></i> Skills
        </a>
        <a class="nav-link <?= $active === 'skill_categories' ? 'active' : '' ?>" href="/admin/skill-categories">
            <i class="bi bi-tags"></i> Skill Categories
        </a>
        <a class="nav-link <?= $active === 'experience' ? 'active' : '' ?>" href="/admin/experience">
            <i class="bi bi-briefcase"></i> Experience
        </a>
        <a class="nav-link <?= $active === 'projects' ? 'active' : '' ?>" href="/admin/projects">
            <i class="bi bi-kanban"></i> Projects
        </a>
        <a class="nav-link <?= $active === 'project_categories' ? 'active' : '' ?>" href="/admin/project-categories">
            <i class="bi bi-folder2"></i> Project Categories
        </a>
        <a class="nav-link <?= $active === 'education' ? 'active' : '' ?>" href="/admin/education">
            <i class="bi bi-mortarboard"></i> Education
        </a>
        <a class="nav-link <?= $active === 'certifications' ? 'active' : '' ?>" href="/admin/certifications">
            <i class="bi bi-patch-check"></i> Certifications
        </a>
        <a class="nav-link <?= $active === 'social_links' ? 'active' : '' ?>" href="/admin/social-links">
            <i class="bi bi-share"></i> Social Links
        </a>
        <a class="nav-link <?= $active === 'resume' ? 'active' : '' ?>" href="/admin/resume">
            <i class="bi bi-file-earmark-pdf"></i> Resume
        </a>

        <div class="admin-sidebar-section">Communication &amp; Config</div>
        <a class="nav-link <?= $active === 'messages' ? 'active' : '' ?>" href="/admin/messages">
            <i class="bi bi-envelope"></i>
            <span class="flex-grow-1">Messages</span>
            <?php if ($unread > 0): ?>
                <span class="badge rounded-pill text-bg-warning"><?= $unread ?></span>
            <?php endif; ?>
        </a>
        <a class="nav-link <?= $active === 'seo' ? 'active' : '' ?>" href="/admin/seo">
            <i class="bi bi-search"></i> SEO Settings
        </a>
        <a class="nav-link <?= $active === 'settings' ? 'active' : '' ?>" href="/admin/settings">
            <i class="bi bi-sliders"></i> Website Settings
        </a>
        <a class="nav-link <?= $active === 'account' ? 'active' : '' ?>" href="/admin/account">
            <i class="bi bi-shield-lock"></i> Account Settings
        </a>
    </nav>

    <div class="pt-3 mt-3 border-top border-secondary-subtle d-grid gap-2">
        <a href="/" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-info">
            <i class="bi bi-box-arrow-up-right me-1"></i> View Live Portfolio
        </a>
    </div>
</aside>
