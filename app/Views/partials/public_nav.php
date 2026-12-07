<?php
$brand = $settings['site_brand_name'] ?? ($profile['full_name'] ?? 'Prasana Kumar A');
?>
<header id="navShell" class="nav-shell">
    <div class="container">
        <nav class="navbar navbar-expand-lg portfolio-navbar" aria-label="Primary Navigation">
            <a class="wordmark navbar-brand py-0 me-2" href="/#home">
                <span class="wordmark-monogram">PK</span>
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
                <ul class="navbar-nav mx-auto gap-lg-1">
                    <li class="nav-item"><a class="nav-link active" href="/#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#experience">Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#contact">Contact</a></li>
                </ul>
            </div>
        </nav>
    </div>
</header>
