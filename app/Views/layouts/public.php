<?php
$defaultTheme = ($settings['default_theme'] ?? 'dark') === 'light' ? 'light' : 'dark';
$siteTitle = $seo['title'] ?? ($settings['site_title'] ?? 'Prasana Kumar A | Portfolio');
$metaDesc = $seo['description'] ?? ($settings['meta_description'] ?? '');
$metaKeywords = $seo['keywords'] ?? ($settings['meta_keywords'] ?? '');
$ogTitle = $seo['og_title'] ?? $siteTitle;
$ogDesc = $seo['og_description'] ?? $metaDesc;
$canonical = $seo['canonical_url'] ?? '';
$robots = $seo['robots'] ?? 'index, follow';
?>
<!DOCTYPE html>
<html lang="en" data-default-theme="<?= e($defaultTheme) ?>" data-theme="<?= e($defaultTheme) ?>" data-bs-theme="<?= e($defaultTheme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($siteTitle) ?></title>
    <meta name="description" content="<?= e($metaDesc) ?>">
    <?php if ($metaKeywords !== ''): ?>
    <meta name="keywords" content="<?= e($metaKeywords) ?>">
    <?php endif; ?>
    <meta name="robots" content="<?= e($robots) ?>">
    <?php if ($canonical !== ''): ?>
    <link rel="canonical" href="<?= e($canonical) ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($ogTitle) ?>">
    <meta property="og:description" content="<?= e($ogDesc) ?>">
    <?php if ($canonical !== ''): ?>
    <meta property="og:url" content="<?= e($canonical) ?>">
    <?php endif; ?>
    <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('images/favicon.svg')) ?>">
    <script src="<?= e(asset_url('js/theme-init.js')) ?>"></script>
    <link rel="stylesheet" href="<?= e(asset_url('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/tokens.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/portfolio.css')) ?>">
</head>
<body class="portfolio-body">
<a class="skip-link" href="#mainContent">Skip to content</a>

<?= \App\Core\View::partial('public_nav', compact('profile', 'settings', 'certifications')) ?>

<main id="mainContent">
    <?= $content ?>
</main>

<?= \App\Core\View::partial('public_footer', compact('profile', 'settings', 'socialLinks')) ?>

<script src="<?= e(asset_url('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset_url('js/portfolio.js')) ?>"></script>
</body>
</html>
