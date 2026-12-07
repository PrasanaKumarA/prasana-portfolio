<!DOCTYPE html>
<html lang="en" data-default-theme="dark" data-theme="dark" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title ?? 'Admin CMS') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('images/favicon.svg')) ?>">
    <script src="<?= e(asset_url('js/theme-init.js')) ?>"></script>
    <link rel="stylesheet" href="<?= e(asset_url('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/tokens.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/admin.css')) ?>">
</head>
<body class="admin-body">
<div id="adminBackdrop" class="admin-backdrop" aria-hidden="true"></div>
<div class="admin-wrapper">
    <?= \App\Core\View::partial('admin_sidebar', [
        'activeNav' => $activeNav ?? '',
        'unreadMessagesCount' => $unreadMessagesCount ?? 0,
    ]) ?>

    <div class="admin-main">
        <?= \App\Core\View::partial('admin_header', [
            'admin' => $admin ?? [],
            'title' => $title ?? 'Admin CMS',
        ]) ?>

        <main class="p-3 p-lg-4 flex-grow-1">
            <div class="container-fluid px-0" style="max-width: 1380px;">
                <?= \App\Core\View::partial('flash', ['flashes' => $flashes ?? []]) ?>
                <?= $content ?>
            </div>
        </main>
    </div>
</div>

<script src="<?= e(asset_url('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset_url('js/admin.js')) ?>"></script>
</body>
</html>
