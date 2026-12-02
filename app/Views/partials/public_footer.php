<footer class="portfolio-footer py-4 mt-4">
    <div class="container">
        <div class="row gy-3 align-items-center">
            <div class="col-md-6">
                <div class="fw-semibold text-body"><?= e($settings['site_brand_name'] ?? ($profile['full_name'] ?? 'Prasana Kumar A')) ?></div>
                <div class="small"><?= e($settings['footer_text'] ?? 'Built with PHP & MySQL.') ?></div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="d-inline-flex flex-wrap gap-3 align-items-center">
                    <?php foreach ($socialLinks as $link): ?>
                        <a class="text-decoration-none d-inline-flex align-items-center gap-1 small"
                           href="<?= e($link['url']) ?>"
                           <?= str_starts_with(strtolower((string) $link['url']), 'http') ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                            <i class="bi <?= e($link['icon']) ?>" aria-hidden="true"></i>
                            <span><?= e($link['label']) ?></span>
                        </a>
                    <?php endforeach; ?>
                    <a class="small text-secondary" href="/admin">Admin</a>
                </div>
                <div class="small mt-1">&copy; <?= date('Y') ?> <?= e($profile['full_name'] ?? 'Prasana Kumar A') ?></div>
            </div>
        </div>
    </div>
</footer>
