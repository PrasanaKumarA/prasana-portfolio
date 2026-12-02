<?php
$brand = $settings['site_brand_name'] ?? ($profile['full_name'] ?? 'Prasana Kumar A');
$showCerts = ($settings['show_certifications_section'] ?? '1') === '1';
?>
<header class="sticky-top portfolio-navbar">
    <nav class="navbar navbar-expand-lg" aria-label="Primary Navigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/#home">
                <span class="badge text-bg-primary rounded-2 px-2 py-1">PK</span>
                <span><?= e($brand) ?></span>
            </a>

            <div class="d-flex align-items-center gap-2 order-lg-3">
                <button type="button" class="btn-theme-toggle" data-theme-toggle aria-label="Toggle color theme" aria-pressed="true">
                    <i class="bi bi-sun-fill" data-theme-icon aria-hidden="true"></i>
                    <span class="d-none d-sm-inline" data-theme-label>Light</span>
                </button>
                <button class="navbar-toggler border-secondary-subtle" type="button" data-bs-toggle="collapse" data-bs-target="#portfolioNav" aria-controls="portfolioNav" aria-expanded="false" aria-label="Toggle navigation menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse order-lg-2" id="portfolioNav">
                <ul class="navbar-nav ms-auto me-lg-3 gap-lg-1">
                    <li class="nav-item"><a class="nav-link" href="/#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#experience">Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#education">Education</a></li>
                    <?php if ($showCerts): ?>
                    <li class="nav-item"><a class="nav-link" href="/#certifications">Certifications</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="/#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
