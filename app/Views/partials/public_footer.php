<footer class="portfolio-footer py-5">
    <div class="container">
        <div class="row gy-4 align-items-center pb-4 border-bottom border-secondary-subtle">
            <div class="col-lg-5">
                <div class="wordmark mb-2">
                    <span class="wordmark-monogram">PK</span>
                    <span><?= e($settings['site_brand_name'] ?? ($profile['full_name'] ?? 'Prasana Kumar A')) ?></span>
                </div>
                <p class="small text-muted-custom mb-0" style="max-width: 26rem;">
                    <?= e($settings['site_tagline'] ?? ($settings['footer_text'] ?? 'Engineering reliable systems, pipelines & quality software.')) ?>
                </p>
            </div>

            <div class="col-lg-4">
                <nav class="d-flex flex-wrap gap-3 small" aria-label="Footer navigation">
                    <a href="/#home" class="text-secondary-custom">Home</a>
                    <a href="/#about" class="text-secondary-custom">About</a>
                    <a href="/#skills" class="text-secondary-custom">Skills</a>
                    <a href="/#experience" class="text-secondary-custom">Experience</a>
                    <a href="/#projects" class="text-secondary-custom">Projects</a>
                    <a href="/#contact" class="text-secondary-custom">Contact</a>
                    <a href="/admin" class="text-muted-custom">Admin</a>
                </nav>
            </div>

            <div class="col-lg-3 text-lg-end">
                <button id="backToTopBtn" type="button" class="back-to-top-btn" aria-label="Back to top">
                    <i class="bi bi-arrow-up" aria-hidden="true"></i>
                    <span>Back to top</span>
                </button>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-4">
            <div class="small text-muted-custom">
                &copy; <?= date('Y') ?> <?= e($profile['full_name'] ?? 'Prasana Kumar A') ?>.
                <?= !empty($settings['footer_text']) ? e($settings['footer_text']) : '' ?>
            </div>
            <div class="d-flex flex-wrap gap-3 align-items-center">
                <?php foreach ($socialLinks as $link): ?>
                    <a class="small d-inline-flex align-items-center gap-1 text-secondary-custom"
                       href="<?= e($link['url']) ?>"
                       <?= str_starts_with(strtolower((string) $link['url']), 'http') ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                        <i class="bi <?= e($link['icon']) ?>" aria-hidden="true"></i>
                        <span><?= e($link['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</footer>
