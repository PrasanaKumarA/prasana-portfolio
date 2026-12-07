<div class="auth-card p-4 p-md-5">
    <div class="text-center mb-4">
        <div class="admin-monogram mx-auto mb-3" style="width: 44px; height: 44px; font-size: 1rem;">PK</div>
        <div class="small font-mono-code text-uppercase text-muted-custom mb-1">Prasana Kumar A</div>
        <h1 class="h4 fw-bold mb-1">Administrator Sign In</h1>
        <p class="small text-muted-custom mb-0">Authorized CMS management console.</p>
    </div>

    <?= \App\Core\View::partial('flash', ['flashes' => $flashes ?? []]) ?>

    <?php if (!empty($needsBootstrap)): ?>
        <div class="alert alert-warning small">
            <strong>Initial setup required:</strong> No administrator account exists yet.
            <?php if (!empty($setupWebAvailable)): ?>
                <div class="mt-2"><a href="/admin/setup" class="btn btn-sm btn-warning">Complete One-Time Setup</a></div>
            <?php else: ?>
                Run <code>php scripts/bootstrap-admin.php</code> on CLI or configure <code>ADMIN_SETUP_TOKEN</code> in <code>.env</code>.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/admin/login" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="identity" class="form-label small fw-semibold">Username or Email</label>
            <input type="text"
                   id="identity"
                   name="identity"
                   class="form-control"
                   value="<?= old('identity') ?>"
                   autocomplete="username"
                   required
                   autofocus>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label small fw-semibold">Password</label>
            <input type="password"
                   id="password"
                   name="password"
                   class="form-control"
                   autocomplete="current-password"
                   required>
        </div>

        <button type="submit" class="btn btn-primary-brand w-100 py-2">
            <i class="bi bi-shield-lock me-1"></i> Sign In
        </button>
    </form>

    <div class="text-center mt-4 pt-3 border-top border-secondary-subtle">
        <a href="/" class="small text-muted-custom text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Back to Public Portfolio
        </a>
    </div>
</div>
