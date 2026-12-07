<?php
$active = $activeNav ?? '';
$unread = (int) ($unreadMessagesCount ?? 0);
?>
<aside id="adminSidebar" class="admin-sidebar" aria-label="Admin Navigation">
    <div class="admin-sidebar-brand">
        <a href="/admin" class="admin-wordmark">
            <span class="admin-monogram">PK</span>
            <span>Portfolio CMS</span>
        </a>
        <div class="d-flex align-items-center gap-1">
            <button id="sidebarCollapseBtn" type="button" class="btn btn-sm btn-outline-brand d-none d-lg-inline-flex px-2" title="Collapse sidebar" aria-label="Collapse sidebar">
                <i class="bi bi-layout-sidebar-inset"></i>
            </button>
            <button id="sidebarCloseBtn" type="button" class="btn btn-sm btn-outline-brand d-lg-none px-2" aria-label="Close sidebar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <nav class="admin-sidebar-nav">
        <a class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="/admin" title="Overview">
            <i class="bi bi-grid-1x2"></i>
            <span class="sidebar-label">Overview</span>
        </a>

        <div class="admin-sidebar-section">Portfolio Content</div>
        <a class="nav-link <?= $active === 'profile' ? 'active' : '' ?>" href="/admin/profile" title="Profile">
            <i class="bi bi-person-badge"></i>
            <span class="sidebar-label">Profile</span>
        </a>
        <a class="nav-link <?= $active === 'about' ? 'active' : '' ?>" href="/admin/about" title="About">
            <i class="bi bi-file-person"></i>
            <span class="sidebar-label">About</span>
        </a>
        <a class="nav-link <?= $active === 'skills' ? 'active' : '' ?>" href="/admin/skills" title="Skills">
            <i class="bi bi-tools"></i>
            <span class="sidebar-label">Skills</span>
        </a>
        <a class="nav-link <?= $active === 'skill_categories' ? 'active' : '' ?>" href="/admin/skill-categories" title="Skill Categories">
            <i class="bi bi-tags"></i>
            <span class="sidebar-label">Skill Categories</span>
        </a>
        <a class="nav-link <?= $active === 'experience' ? 'active' : '' ?>" href="/admin/experience" title="Experience">
            <i class="bi bi-briefcase"></i>
            <span class="sidebar-label">Experience</span>
        </a>
        <a class="nav-link <?= $active === 'projects' ? 'active' : '' ?>" href="/admin/projects" title="Projects">
            <i class="bi bi-kanban"></i>
            <span class="sidebar-label">Projects</span>
        </a>
        <a class="nav-link <?= $active === 'project_categories' ? 'active' : '' ?>" href="/admin/project-categories" title="Project Categories">
            <i class="bi bi-folder2"></i>
            <span class="sidebar-label">Project Categories</span>
        </a>
        <a class="nav-link <?= $active === 'education' ? 'active' : '' ?>" href="/admin/education" title="Education">
            <i class="bi bi-mortarboard"></i>
            <span class="sidebar-label">Education</span>
        </a>
        <a class="nav-link <?= $active === 'certifications' ? 'active' : '' ?>" href="/admin/certifications" title="Certifications">
            <i class="bi bi-patch-check"></i>
            <span class="sidebar-label">Certifications</span>
        </a>
        <a class="nav-link <?= $active === 'social_links' ? 'active' : '' ?>" href="/admin/social-links" title="Social Links">
            <i class="bi bi-share"></i>
            <span class="sidebar-label">Social Links</span>
        </a>
        <a class="nav-link <?= $active === 'resume' ? 'active' : '' ?>" href="/admin/resume" title="Resume">
            <i class="bi bi-file-earmark-pdf"></i>
            <span class="sidebar-label">Resume</span>
        </a>

        <div class="admin-sidebar-section">Communication &amp; System</div>
        <a class="nav-link <?= $active === 'messages' ? 'active' : '' ?>" href="/admin/messages" title="Messages">
            <i class="bi bi-envelope"></i>
            <span class="sidebar-label flex-grow-1">Messages</span>
            <?php if ($unread > 0): ?>
                <span class="badge rounded-pill text-bg-warning sidebar-badge"><?= $unread ?></span>
            <?php endif; ?>
        </a>
        <a class="nav-link <?= $active === 'seo' ? 'active' : '' ?>" href="/admin/seo" title="SEO Settings">
            <i class="bi bi-search"></i>
            <span class="sidebar-label">SEO Settings</span>
        </a>
        <a class="nav-link <?= $active === 'settings' ? 'active' : '' ?>" href="/admin/settings" title="Website Settings">
            <i class="bi bi-sliders"></i>
            <span class="sidebar-label">Website Settings</span>
        </a>
        <a class="nav-link <?= $active === 'account' ? 'active' : '' ?>" href="/admin/account" title="Account Settings">
            <i class="bi bi-shield-lock"></i>
            <span class="sidebar-label">Account Settings</span>
        </a>
    </nav>

    <div class="admin-sidebar-footer d-grid">
        <a href="/" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-brand" title="View Live Portfolio">
            <i class="bi bi-box-arrow-up-right"></i>
            <span class="sidebar-label ms-1">View Live Portfolio</span>
        </a>
    </div>
</aside>
