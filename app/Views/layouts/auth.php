<!DOCTYPE html>
<html lang="en" data-default-theme="dark" data-theme="dark" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title ?? 'Admin Login') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('images/favicon.svg')) ?>">
    <script src="<?= e(asset_url('js/theme-init.js')) ?>"></script>
    <link rel="stylesheet" href="<?= e(asset_url('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/tokens.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/admin.css')) ?>">
</head>
<body class="auth-body d-flex flex-column align-items-center justify-content-center min-vh-100 p-3">
    <div class="position-fixed top-0 end-0 p-3">
        <button type="button" class="btn btn-sm btn-outline-brand rounded-pill px-3" data-theme-toggle aria-label="Toggle color theme">
            <i class="bi bi-sun-fill me-1" data-theme-icon aria-hidden="true"></i>
            <span data-theme-label>Light</span>
        </button>
    </div>

    <main class="w-100" style="max-width: 440px;">
        <?= $content ?>
    </main>

<script src="<?= e(asset_url('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset_url('js/admin.js')) ?>"></script>
</body>
</html>
