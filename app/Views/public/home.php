<?php
$avatarUrl = upload_url($profile['profile_image'] ?? null) ?? asset_url('images/default-avatar.svg');
$hasResume = !empty($profile['resume_path']);
$showCerts = ($settings['show_certifications_section'] ?? '1') === '1';
$contactEnabled = ($settings['contact_enabled'] ?? '1') === '1';

$githubLink = null;
$linkedinLink = null;
foreach ($socialLinks as $sl) {
    $plat = strtolower((string) ($sl['platform'] ?? ''));
    if ($plat === 'github' && $githubLink === null) {
        $githubLink = $sl['url'];
    } elseif ($plat === 'linkedin' && $linkedinLink === null) {
        $linkedinLink = $sl['url'];
    }
}
?>

<!-- HERO SECTION -->
<section id="home" class="hero-section">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7 order-2 order-lg-1">
                <?php if (!empty($profile['availability_status'])): ?>
                <div class="hero-status-pill mb-4">
                    <span class="status-pulse" aria-hidden="true"></span>
                    <span><?= e($profile['availability_status']) ?></span>
                </div>
                <?php endif; ?>

                <div class="hero-kicker mb-2">Tech4Good Fellow · DevOps · QA Engineering</div>
                <h1 class="hero-display mb-3"><?= e($profile['full_name']) ?></h1>
                <p class="hero-headline mb-3">
                    Building Reliable Systems Through <span class="hero-headline-accent">DevOps, Testing &amp; Engineering</span>.
                </p>
                <p class="text-secondary-custom fw-medium mb-2"><?= e($profile['headline']) ?></p>
                <p class="hero-summary mb-4"><?= e($profile['short_bio']) ?></p>

                <div class="hero-cta-group d-flex flex-wrap gap-2 mb-4">
                    <a href="#projects" class="btn btn-primary-brand">
                        <span>View My Work</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="#contact" class="btn btn-outline-brand">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <span>Contact Me</span>
                    </a>
                    <?php if ($hasResume): ?>
                    <a href="/resume/download" class="btn btn-outline-brand">
                        <i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i>
                        <span>Download Resume</span>
                    </a>
                    <?php endif; ?>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 pt-2">
                    <?php if ($githubLink): ?>
                    <a href="<?= e($githubLink) ?>" target="_blank" rel="noopener noreferrer" class="hero-social-link">
                        <i class="bi bi-github fs-5" aria-hidden="true"></i>
                        <span>GitHub</span>
                    </a>
                    <?php endif; ?>
                    <?php if ($linkedinLink): ?>
                    <a href="<?= e($linkedinLink) ?>" target="_blank" rel="noopener noreferrer" class="hero-social-link">
                        <i class="bi bi-linkedin fs-5" aria-hidden="true"></i>
                        <span>LinkedIn</span>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($profile['location'])): ?>
                    <span class="small text-muted-custom ms-sm-2 d-inline-flex align-items-center gap-1">
                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                        <span><?= e($profile['location']) ?></span>
                    </span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($featuredSkills)): ?>
                <div class="mt-4 pt-4 border-top border-secondary-subtle" aria-label="Core technologies">
                    <div class="small font-mono-code text-uppercase text-muted-custom mb-2">Primary Stack</div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($featuredSkills as $skill): ?>
                            <span class="skill-pill skill-pill-featured">
                                <i class="bi <?= e($skill['icon']) ?>" aria-hidden="true"></i>
                                <span><?= e($skill['name']) ?></span>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-5 order-1 order-lg-2 d-flex justify-content-lg-end justify-content-center">
                <div class="hero-portrait-card w-100">
                    <div class="hero-portrait-frame">
                        <img src="<?= e($avatarUrl) ?>"
                             alt="<?= e($profile['full_name']) ?> profile photograph"
                             class="hero-portrait-img"
                             width="390"
                             height="410"
                             loading="eager">
                    </div>
                    <div class="hero-portrait-meta">
                        <span class="font-mono-code"><?= e($profile['full_name']) ?></span>
                        <span class="d-inline-flex align-items-center gap-1">
                            <i class="bi bi-shield-check text-primary" aria-hidden="true"></i>
                            <span>Open Source &amp; Infra</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" class="section-block section-alt">
    <div class="container">
        <div class="section-header" data-reveal>
            <div class="section-eyebrow">01 // Editorial Profile</div>
            <h2 class="section-title">About Me</h2>
            <p class="section-subtitle mb-0">Engineering background, fellowship focus, and the systems disciplines I practice daily.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-7" data-reveal>
                <article class="surface-card surface-card-accent p-4 p-lg-5 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span class="icon-badge"><i class="bi bi-person-workspace fs-5" aria-hidden="true"></i></span>
                            <h3 class="h4 fw-bold mb-0">Personal Introduction &amp; Journey</h3>
                        </div>
                        <p class="text-secondary-custom fs-6 mb-4" style="line-height: 1.8;">
                            <?= nl2br(e($profile['full_bio'])) ?>
                        </p>
                    </div>

                    <div class="pt-4 border-top border-secondary-subtle">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-mortarboard text-primary" aria-hidden="true"></i>
                            <h4 class="h6 fw-bold mb-0">Education Overview</h4>
                        </div>
                        <p class="text-muted-custom small mb-0"><?= nl2br(e($profile['about_education'] ?? '')) ?></p>
                    </div>
                </article>
            </div>

            <div class="col-lg-5 d-flex flex-column gap-4" data-reveal>
                <article class="surface-card p-4">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="icon-badge"><i class="bi bi-diagram-3" aria-hidden="true"></i></span>
                        <h3 class="h6 fw-bold mb-0">Fellowship Experience</h3>
                    </div>
                    <p class="text-muted-custom small mb-0"><?= nl2br(e($profile['fellowship_journey'] ?? '')) ?></p>
                </article>

                <article class="surface-card p-4">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="icon-badge"><i class="bi bi-cpu" aria-hidden="true"></i></span>
                        <h3 class="h6 fw-bold mb-0">Technical Interests</h3>
                    </div>
                    <p class="text-muted-custom small mb-0"><?= nl2br(e($profile['technical_interests'] ?? '')) ?></p>
                </article>

                <article class="surface-card p-4">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="icon-badge"><i class="bi bi-compass" aria-hidden="true"></i></span>
                        <h3 class="h6 fw-bold mb-0">Career Objectives</h3>
                    </div>
                    <p class="text-muted-custom small mb-0"><?= nl2br(e($profile['career_objectives'] ?? '')) ?></p>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- TECHNICAL SKILLS -->
<section id="skills" class="section-block">
    <div class="container">
        <div class="section-header" data-reveal>
            <div class="section-eyebrow">02 // Technical Capabilities</div>
            <h2 class="section-title">Technical Skills</h2>
            <p class="section-subtitle mb-0">Core platforms, automation tools, QA practices, and development technologies.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($skillGroups as $group): ?>
                <?php if (empty($group['skills'])) { continue; } ?>
                <div class="col-md-6" data-reveal>
                    <article class="surface-card surface-card-interactive p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3 pb-3 border-bottom border-secondary-subtle">
                            <div class="d-flex align-items-center gap-3">
                                <span class="icon-badge">
                                    <i class="bi <?= e($group['icon']) ?> fs-5" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <h3 class="h5 fw-bold mb-1"><?= e($group['name']) ?></h3>
                                    <?php if (!empty($group['description'])): ?>
                                    <p class="small text-muted-custom mb-0"><?= e($group['description']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <span class="font-mono-code small text-muted-custom"><?= count($group['skills']) ?></span>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($group['skills'] as $skill): ?>
                                <span class="skill-pill <?= (int) $skill['is_featured'] === 1 ? 'skill-pill-featured' : '' ?>">
                                    <i class="bi <?= e($skill['icon']) ?>" aria-hidden="true"></i>
                                    <span><?= e($skill['name']) ?></span>
                                    <?php if ((int) $skill['is_featured'] === 1): ?>
                                        <i class="bi bi-star-fill text-primary small" title="Core skill" aria-label="Core skill"></i>
                                    <?php endif; ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- EXPERIENCE TIMELINE -->
<section id="experience" class="section-block section-alt">
    <div class="container">
        <div class="section-header" data-reveal>
            <div class="section-eyebrow">03 // Career Timeline</div>
            <h2 class="section-title">Experience</h2>
            <p class="section-subtitle mb-0">Hands-on engineering roles across DevOps infrastructure, testing, and documentation.</p>
        </div>

        <div class="timeline-track">
            <?php foreach ($experiences as $exp): ?>
                <?php
                $startLabel = format_date($exp['start_date'] ?? null, 'F Y');
                $endLabel = !empty($exp['end_date'])
                    ? format_date($exp['end_date'], 'F Y') . ((int) $exp['is_current'] === 1 ? ' (Expected)' : '')
                    : ((int) $exp['is_current'] === 1 ? 'Present' : '');
                $bullets = array_filter(
                    array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($exp['responsibilities'] ?? '')) ?: []),
                    static fn (string $line): bool => $line !== ''
                );
                ?>
                <article class="timeline-node surface-card surface-card-accent p-4 p-lg-5 mb-4" data-reveal>
                    <span class="timeline-dot" aria-hidden="true"></span>
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <h3 class="h4 fw-bold mb-1"><?= e($exp['role']) ?></h3>
                            <div class="fw-semibold" style="color: var(--accent-cyan);"><?= e($exp['organization']) ?></div>
                        </div>
                        <div class="text-md-end">
                            <span class="hero-status-pill font-mono-code">
                                <i class="bi bi-calendar3" aria-hidden="true"></i>
                                <span><?= e($startLabel) ?><?= $endLabel !== '' ? ' – ' . e($endLabel) : '' ?></span>
                            </span>
                            <?php if (!empty($exp['employment_type']) || !empty($exp['location'])): ?>
                            <div class="small text-muted-custom mt-2">
                                <?= e(implode(' · ', array_filter([$exp['employment_type'] ?? '', $exp['location'] ?? '']))) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($exp['summary'])): ?>
                    <p class="text-secondary-custom mb-3"><?= e($exp['summary']) ?></p>
                    <?php endif; ?>

                    <?php if ($bullets !== []): ?>
                    <ul class="timeline-bullets pt-2 border-top border-secondary-subtle">
                        <?php foreach ($bullets as $item): ?>
                            <li><?= e($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PROJECT SHOWCASE -->
<section id="projects" class="section-block">
    <div class="container">
        <div class="section-header d-flex flex-wrap justify-content-between align-items-end gap-3" data-reveal>
            <div>
                <div class="section-eyebrow">04 // Selected Engineering Work</div>
                <h2 class="section-title mb-1">Projects</h2>
                <p class="section-subtitle mb-0">Infrastructure deployments, monitoring systems, QA test suites, and web applications.</p>
            </div>

            <?php if (!empty($projectCategories)): ?>
            <div class="filter-bar" role="group" aria-label="Filter projects by category">
                <button type="button" class="project-filter-btn active" data-project-filter="all" aria-pressed="true">All</button>
                <?php foreach ($projectCategories as $cat): ?>
                    <button type="button" class="project-filter-btn" data-project-filter="<?= e($cat['slug']) ?>" aria-pressed="false">
                        <?= e($cat['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <?php foreach ($projects as $project): ?>
                <?php
                $thumb = upload_url($project['thumbnail_path'] ?? null) ?? asset_url('images/default-project.svg');
                $stackItems = array_filter(array_map('trim', explode(',', (string) ($project['tech_stack'] ?? ''))));
                $statusText = match ($project['status'] ?? 'completed') {
                    'in_progress' => 'In Progress',
                    'planned' => 'Planned',
                    'archived' => 'Archived',
                    default => 'Completed',
                };
                $statusClass = match ($project['status'] ?? 'completed') {
                    'in_progress' => 'status-progress',
                    'planned', 'archived' => 'status-planned',
                    default => 'status-completed',
                };
                $isFeatured = (int) $project['is_featured'] === 1;
                ?>
                <div class="col-md-6 col-lg-4" data-project-card data-category-slug="<?= e($project['category_slug']) ?>" data-reveal>
                    <article class="surface-card surface-card-interactive <?= $isFeatured ? 'project-card-featured' : '' ?> h-100 d-flex flex-column">
                        <a href="/projects/<?= e(rawurlencode((string) $project['slug'])) ?>" class="project-thumb-wrap d-block" aria-label="Inspect <?= e($project['title']) ?>">
                            <img src="<?= e($thumb) ?>"
                                 alt="<?= e($project['title']) ?> thumbnail"
                                 class="project-thumb-img"
                                 width="800"
                                 height="450"
                                 loading="lazy">
                        </a>

                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <span class="small font-mono-code fw-semibold" style="color: var(--accent-cyan);">
                                    <?= e($project['category_name']) ?>
                                </span>
                                <span class="status-badge <?= e($statusClass) ?>"><?= e($statusText) ?></span>
                            </div>

                            <h3 class="h5 fw-bold mb-2">
                                <a href="/projects/<?= e(rawurlencode((string) $project['slug'])) ?>" class="text-reset">
                                    <?= e($project['title']) ?>
                                </a>
                            </h3>

                            <p class="text-muted-custom small mb-3 flex-grow-1"><?= e($project['short_description']) ?></p>

                            <div class="d-flex flex-wrap gap-1 mb-3">
                                <?php foreach (array_slice($stackItems, 0, 5) as $tech): ?>
                                    <span class="skill-pill py-1 px-2 small"><?= e($tech) ?></span>
                                <?php endforeach; ?>
                            </div>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 border-top border-secondary-subtle">
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="/projects/<?= e(rawurlencode((string) $project['slug'])) ?>" class="btn btn-sm btn-primary-brand">
                                        Details
                                    </a>
                                    <?php if (!empty($project['github_url'])): ?>
                                    <a href="<?= e($project['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-brand">
                                        <i class="bi bi-github me-1" aria-hidden="true"></i> Code
                                    </a>
                                    <?php endif; ?>
                                    <?php if (!empty($project['live_url'])): ?>
                                    <a href="<?= e($project['live_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-brand">
                                        <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i> Live
                                    </a>
                                    <?php endif; ?>
                                </div>
                                <?php if ($isFeatured): ?>
                                    <span class="small font-mono-code" style="color: var(--accent-secondary);" title="Featured project">
                                        <i class="bi bi-stars" aria-hidden="true"></i> Featured
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- EDUCATION & CERTIFICATIONS -->
<section id="education" class="section-block section-alt">
    <div class="container">
        <div class="section-header" data-reveal>
            <div class="section-eyebrow">05 // Academic Foundation</div>
            <h2 class="section-title mb-0">Education</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($education as $edu): ?>
                <div class="col-lg-6" data-reveal>
                    <article class="surface-card surface-card-accent p-4 p-lg-5 h-100">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <h3 class="h5 fw-bold mb-1"><?= e($edu['qualification']) ?></h3>
                                <div class="fw-semibold" style="color: var(--accent-cyan);"><?= e($edu['institution']) ?></div>
                            </div>
                            <span class="hero-status-pill font-mono-code">
                                <?php if (!empty($edu['start_year']) && !empty($edu['end_year'])): ?>
                                    <?= e((string) $edu['start_year']) ?> – <?= e((string) $edu['end_year']) ?>
                                <?php elseif (!empty($edu['end_year'])): ?>
                                    <?= e((string) $edu['end_year']) ?>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="small text-secondary-custom mb-3 d-flex flex-wrap gap-3">
                            <?php if (!empty($edu['location'])): ?>
                                <span><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= e($edu['location']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($edu['score_value'])): ?>
                                <span><i class="bi bi-award me-1 text-primary" aria-hidden="true"></i><?= e($edu['score_label'] ?: 'Score') ?>: <strong><?= e($edu['score_value']) ?></strong></span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($edu['description'])): ?>
                        <p class="text-muted-custom small mb-0"><?= e($edu['description']) ?></p>
                        <?php endif; ?>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($showCerts): ?>
<section id="certifications" class="section-block">
    <div class="container">
        <div class="section-header" data-reveal>
            <div class="section-eyebrow">06 // Credentials</div>
            <h2 class="section-title mb-0">Certifications</h2>
        </div>

        <?php if (!empty($certifications)): ?>
            <div class="row g-4">
                <?php foreach ($certifications as $cert): ?>
                    <div class="col-md-6 col-lg-4" data-reveal>
                        <article class="surface-card surface-card-interactive p-4 h-100 d-flex flex-column">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <span class="icon-badge"><i class="bi bi-patch-check fs-5" aria-hidden="true"></i></span>
                                <div>
                                    <h3 class="h5 fw-bold mb-1"><?= e($cert['name']) ?></h3>
                                    <div class="small fw-semibold" style="color: var(--accent-cyan);"><?= e($cert['issuing_organization']) ?></div>
                                </div>
                            </div>

                            <div class="small text-muted-custom mb-2">
                                <?php if (!empty($cert['issue_date'])): ?>
                                    Issued <?= e(format_date($cert['issue_date'], 'M Y')) ?>
                                <?php endif; ?>
                                <?php if ((int) $cert['does_not_expire'] === 1): ?>
                                    · No Expiry
                                <?php elseif (!empty($cert['expiry_date'])): ?>
                                    · Expires <?= e(format_date($cert['expiry_date'], 'M Y')) ?>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($cert['credential_id'])): ?>
                                <div class="small text-muted-custom mb-3 font-mono-code">ID: <?= e($cert['credential_id']) ?></div>
                            <?php endif; ?>

                            <div class="mt-auto d-flex flex-wrap gap-2 pt-3 border-top border-secondary-subtle">
                                <?php if (!empty($cert['verification_url'])): ?>
                                    <a href="<?= e($cert['verification_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-brand">
                                        Verify Credential
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($cert['certificate_file'])): ?>
                                    <a href="<?= e(upload_url($cert['certificate_file']) ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary-brand">
                                        View Certificate
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="surface-card p-4" data-reveal>
                <p class="text-muted-custom mb-0">No certifications have been published yet. Verified credentials added via the Admin CMS will appear here automatically.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- CONTACT SECTION -->
<section id="contact" class="section-block section-alt">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5" data-reveal>
                <div class="section-eyebrow">07 // Start a Conversation</div>
                <h2 class="section-title">Get In Touch</h2>
                <p class="text-muted-custom mb-4">
                    <?= e($settings['contact_intro'] ?? 'Have a question about DevOps infrastructure, software testing, or open-source collaboration? Send a message directly.') ?>
                </p>

                <div class="d-grid gap-3">
                    <?php if (!empty($profile['email'])): ?>
                    <div class="surface-card p-3 d-flex align-items-center gap-3">
                        <span class="icon-badge"><i class="bi bi-envelope-fill" aria-hidden="true"></i></span>
                        <div class="min-w-0">
                            <div class="small text-muted-custom">Email</div>
                            <a href="mailto:<?= e($profile['email']) ?>" class="fw-semibold text-truncate d-block"><?= e($profile['email']) ?></a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php foreach ($socialLinks as $link): ?>
                    <a href="<?= e($link['url']) ?>"
                       <?= str_starts_with(strtolower((string) $link['url']), 'http') ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                       class="surface-card surface-card-interactive p-3 d-flex align-items-center justify-content-between text-reset">
                        <span class="d-flex align-items-center gap-3">
                            <span class="icon-badge"><i class="bi <?= e($link['icon']) ?>" aria-hidden="true"></i></span>
                            <span>
                                <span class="fw-semibold d-block"><?= e($link['label']) ?></span>
                                <span class="small text-muted-custom text-capitalize"><?= e($link['platform']) ?></span>
                            </span>
                        </span>
                        <i class="bi bi-arrow-up-right text-muted-custom" aria-hidden="true"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-7" data-reveal>
                <div class="surface-card surface-card-accent p-4 p-lg-5">
                    <h3 class="h4 fw-bold mb-1">Send a Direct Message</h3>
                    <p class="small text-muted-custom mb-4">All inquiries are stored securely and reviewed in the CMS inbox.</p>

                    <?= \App\Core\View::partial('flash', ['flashes' => $flashes ?? []]) ?>

                    <?php if ($contactEnabled): ?>
                    <div id="contactFormFeedback" class="d-none" role="status" aria-live="polite"></div>
                    <form id="portfolioContactForm" method="POST" action="/contact" novalidate>
                        <?= csrf_field() ?>
                        <div class="hp-field" aria-hidden="true">
                            <label for="company_website">Website</label>
                            <input type="text" id="company_website" name="company_website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="sender_name" class="form-label small fw-semibold">Your Name <span class="text-danger">*</span></label>
                                <input type="text"
                                       id="sender_name"
                                       name="sender_name"
                                       class="form-control <?= !empty($errors['sender_name']) ? 'is-invalid' : '' ?>"
                                       value="<?= old('sender_name') ?>"
                                       placeholder="Alex Rivera"
                                       maxlength="120"
                                       required>
                                <?php if (!empty($errors['sender_name'])): ?>
                                <div class="invalid-feedback d-block"><?= e($errors['sender_name']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="sender_email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email"
                                       id="sender_email"
                                       name="sender_email"
                                       class="form-control <?= !empty($errors['sender_email']) ? 'is-invalid' : '' ?>"
                                       value="<?= old('sender_email') ?>"
                                       placeholder="alex@example.org"
                                       maxlength="190"
                                       required>
                                <?php if (!empty($errors['sender_email'])): ?>
                                <div class="invalid-feedback d-block"><?= e($errors['sender_email']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label for="subject" class="form-label small fw-semibold">Subject <span class="text-danger">*</span></label>
                                <input type="text"
                                       id="subject"
                                       name="subject"
                                       class="form-control <?= !empty($errors['subject']) ? 'is-invalid' : '' ?>"
                                       value="<?= old('subject') ?>"
                                       placeholder="DevOps collaboration or inquiry"
                                       maxlength="190"
                                       required>
                                <?php if (!empty($errors['subject'])): ?>
                                <div class="invalid-feedback d-block"><?= e($errors['subject']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label for="message_body" class="form-label small fw-semibold">Message <span class="text-danger">*</span></label>
                                <textarea id="message_body"
                                          name="message_body"
                                          rows="5"
                                          class="form-control <?= !empty($errors['message_body']) ? 'is-invalid' : '' ?>"
                                          placeholder="Tell me a bit about what you're building or looking to discuss..."
                                          minlength="10"
                                          maxlength="4000"
                                          required><?= old('message_body') ?></textarea>
                                <?php if (!empty($errors['message_body'])): ?>
                                <div class="invalid-feedback d-block"><?= e($errors['message_body']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12 pt-2">
                                <button id="contactSubmitBtn" type="submit" class="btn btn-primary-brand px-4 py-2">
                                    <span id="contactSubmitSpinner" class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
                                    <span id="contactSubmitText">Send Message</span>
                                </button>
                            </div>
                        </div>
                    </form>
                    <?php else: ?>
                    <p class="text-muted-custom mb-0">The contact form is temporarily paused. Please reach out via the email or social channels listed alongside.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
