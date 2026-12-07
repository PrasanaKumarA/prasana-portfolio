<!DOCTYPE html>
<html lang="en" data-default-theme="dark" data-theme="dark" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Error') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('images/favicon.svg')) ?>">
    <script src="<?= e(asset_url('js/theme-init.js')) ?>"></script>
    <link rel="stylesheet" href="<?= e(asset_url('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/tokens.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/portfolio.css')) ?>">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <main class="surface-card surface-card-accent p-4 p-md-5 text-center" style="max-width: 520px; width: 100%;">
        <div class="display-4 fw-bold font-mono-code mb-2" style="color: var(--accent-primary);"><?= e((string) ($code ?? 500)) ?></div>
        <h1 class="h4 fw-bold mb-3"><?= e($heading ?? 'Unexpected Error') ?></h1>
        <p class="text-muted-custom mb-4"><?= e($message ?? 'Please try again later.') ?></p>
        <a href="<?= e($backUrl ?? '/') ?>" class="btn btn-primary-brand px-4 py-2">Return</a>
    </main>
</body>
</html>
