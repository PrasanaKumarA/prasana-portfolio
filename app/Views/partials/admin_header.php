<header class="admin-topbar d-flex align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-2 min-w-0">
        <button id="sidebarToggleBtn" type="button" class="btn btn-sm btn-outline-brand d-lg-none" aria-label="Open navigation">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="min-w-0">
            <div class="small font-mono-code text-muted-custom d-none d-sm-block" style="font-size: 0.7rem;">ADMINISTRATION // CMS</div>
            <h1 class="h5 mb-0 fw-bold text-truncate"><?= e(trim(explode('—', (string) ($title ?? 'Dashboard'))[0])) ?></h1>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="/" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-brand d-none d-md-inline-flex align-items-center gap-1">
            <i class="bi bi-globe2"></i>
            <span>Live Site</span>
        </a>
        <button type="button" class="btn btn-sm btn-outline-brand d-inline-flex align-items-center gap-1" data-theme-toggle title="Toggle light/dark theme">
            <i class="bi bi-sun-fill" data-theme-icon aria-hidden="true"></i>
            <span class="d-none d-sm-inline" data-theme-label>Light</span>
        </button>
        <span class="small text-secondary-custom d-none d-md-inline-flex align-items-center gap-1 px-2">
            <i class="bi bi-person-circle text-primary"></i>
            <span><?= e($admin['name'] ?? ($admin['username'] ?? 'Admin')) ?></span>
        </span>
        <form method="POST" action="/admin/logout" class="d-inline">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1">
                <i class="bi bi-box-arrow-right"></i>
                <span class="d-none d-sm-inline">Logout</span>
            </button>
        </form>
    </div>
</header>
