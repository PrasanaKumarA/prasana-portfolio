<header class="admin-topbar d-flex align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-2">
        <button id="sidebarToggleBtn" type="button" class="btn btn-sm btn-outline-secondary d-lg-none" aria-label="Open navigation">
            <i class="bi bi-list fs-5"></i>
        </button>
        <h1 class="h5 mb-0 fw-bold"><?= e(explode('—', (string) ($title ?? 'Dashboard'))[0]) ?></h1>
    </div>

    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-theme-toggle title="Toggle light/dark theme">
            <i class="bi bi-circle-half"></i>
        </button>
        <span class="small text-secondary d-none d-sm-inline">
            <i class="bi bi-person-circle me-1"></i><?= e($admin['name'] ?? ($admin['username'] ?? 'Admin')) ?>
        </span>
        <form method="POST" action="/admin/logout" class="d-inline">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </div>
</header>
