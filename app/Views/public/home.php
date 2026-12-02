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

<!-- HERO / HOME -->
<section id="home" class="hero-section">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-8 order-2 order-lg-1">
                <?php if (!empty($profile['availability_status'])): ?>
                <div class="hero-badge mb-3">
                    <span class="status-dot" aria-hidden="true"></span>
                    <span><?= e($profile['availability_status']) ?></span>
                </div>
                <?php endif; ?>

                <h1 class="hero-title mb-2"><?= e($profile['full_name']) ?></h1>
                <p class="hero-headline mb-3"><?= e($profile['headline']) ?></p>
                <p class="lead text-secondary mb-4"><?= e($profile['short_bio']) ?></p>

                <?php if (!empty($featuredSkills)): ?>
                <div class="mb-4" aria-label="Primary skills">
                    <div class="small text-uppercase fw-semibold text-secondary mb-2">Core Engineering Stack</div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($featuredSkills as $skill): ?>
                            <span class="tech-chip tech-chip-featured">
                                <i class="bi <?= e($skill['icon']) ?>" aria-hidden="true"></i>
                                <span><?= e($skill['name']) ?></span>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="#projects" class="btn btn-accent-primary px-4 py-2">
                        <i class="bi bi-kanban me-1" aria-hidden="true"></i> View Projects
                    </a>
                    <?php if ($hasResume): ?>
                    <a href="/resume/download" class="btn btn-accent-outline px-4 py-2">
                        <i class="bi bi-file-earmark-arrow-down me-1" aria-hidden="true"></i> Download Resume
                    </a>
                    <?php endif; ?>
                    <a href="#contact" class="btn btn-accent-outline px-4 py-2">
                        <i class="bi bi-envelope me-1" aria-hidden="true"></i> Contact Me
                    </a>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3 small">
                    <?php if ($githubLink): ?>
                    <a href="<?= e($githubLink) ?>" target="_blank" rel="noopener noreferrer" class="d-inline-flex align-items-center gap-1 fw-semibold">
                        <i class="bi bi-github fs-5" aria-hidden="true"></i> GitHub
                    </a>
                    <?php endif; ?>
                    <?php if ($linkedinLink): ?>
                    <a href="<?= e($linkedinLink) ?>" target="_blank" rel="noopener noreferrer" class="d-inline-flex align-items-center gap-1 fw-semibold">
                        <i class="bi bi-linkedin fs-5" aria-hidden="true"></i> LinkedIn
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($profile['location'])): ?>
                    <span class="text-secondary d-inline-flex align-items-center gap-1">
                        <i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($profile['location']) ?>
                    </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4 order-1 order-lg-2 d-flex justify-content-lg-end justify-content-center">
                <div class="hero-avatar-wrap">
                    <img src="<?= e($avatarUrl) ?>"
                         alt="<?= e($profile['full_name']) ?> profile portrait"
                         class="hero-avatar-img"
                         width="290"
                         height="290"
                         loading="eager">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT ME -->
<section id="about" class="section-block section-alt">
    <div class="container">
        <div class="mb-4">
            <div class="section-eyebrow">Profile &amp; Background</div>
            <h2 class="section-title">About Me</h2>
            <p class="section-subtitle mb-0"><?= nl2br(e($profile['full_bio'])) ?></p>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-md-6">
                <article class="eng-card p-4 h-100">
                    <h3 class="h5 fw-bold mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-mortarboard text-primary" aria-hidden="true"></i> Education Background
                    </h3>
                    <p class="text-secondary mb-0"><?= nl2br(e($profile['about_education'] ?? '')) ?></p>
                </article>
            </div>
            <div class="col-md-6">
                <article class="eng-card p-4 h-100">
                    <h3 class="h5 fw-bold mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-cpu text-info" aria-hidden="true"></i> Technical Interests
                    </h3>
                    <p class="text-secondary mb-0"><?= nl2br(e($profile['technical_interests'] ?? '')) ?></p>
                </article>
            </div>
            <div class="col-md-6">
                <article class="eng-card p-4 h-100">
                    <h3 class="h5 fw-bold mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-diagram-3 text-primary" aria-hidden="true"></i> Fellowship Journey
                    </h3>
                    <p class="text-secondary mb-0"><?= nl2br(e($profile['fellowship_journey'] ?? '')) ?></p>
                </article>
            </div>
            <div class="col-md-6">
                <article class="eng-card p-4 h-100">
                    <h3 class="h5 fw-bold mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-compass text-info" aria-hidden="true"></i> Career Objectives
                    </h3>
                    <p class="text-secondary mb-0"><?= nl2br(e($profile['career_objectives'] ?? '')) ?></p>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- TECHNICAL SKILLS -->
<section id="skills" class="section-block">
    <div class="container">
        <div class="mb-4">
            <div class="section-eyebrow">Capabilities</div>
            <h2 class="section-title">Technical Skills</h2>
            <p class="section-subtitle mb-0">Tools, frameworks, and operational disciplines organized by domain.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($skillGroups as $group): ?>
                <?php if (empty($group['skills'])) { continue; } ?>
                <div class="col-md-6">
                    <div class="eng-card p-4 h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge text-bg-primary bg-opacity-25 text-info p-2 rounded-3">
                                <i class="bi <?= e($group['icon']) ?> fs-5" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h3 class="h5 fw-bold mb-0"><?= e($group['name']) ?></h3>
                                <?php if (!empty($group['description'])): ?>
                                <div class="small text-secondary"><?= e($group['description']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <?php foreach ($group['skills'] as $skill): ?>
                                <span class="tech-chip <?= (int) $skill['is_featured'] === 1 ? 'tech-chip-featured' : '' ?>">
                                    <i class="bi <?= e($skill['icon']) ?>" aria-hidden="true"></i>
                                    <span><?= e($skill['name']) ?></span>
                                    <?php if ((int) $skill['is_featured'] === 1): ?>
                                        <i class="bi bi-star-fill text-warning small" title="Core skill" aria-label="Core skill"></i>
                                    <?php endif; ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- EXPERIENCE -->
<section id="experience" class="section-block section-alt">
    <div class="container">
        <div class="mb-4">
            <div class="section-eyebrow">Career Timeline</div>
            <h2 class="section-title">Experience</h2>
            <p class="section-subtitle mb-0">Fellowship and engineering engagements focused on testing, DevOps, and systems reliability.</p>
        </div>

        <div class="timeline-list">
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
                <article class="timeline-item eng-card p-4 mb-4">
                    <span class="timeline-marker" aria-hidden="true"></span>
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <h3 class="h5 fw-bold mb-1"><?= e($exp['role']) ?></h3>
                            <div class="fw-semibold text-info"><?= e($exp['organization']) ?></div>
                        </div>
                        <div class="text-md-end">
                            <span class="badge text-bg-primary">
                                <?= e($startLabel) ?><?= $endLabel !== '' ? ' – ' . e($endLabel) : '' ?>
                            </span>
                            <?php if (!empty($exp['employment_type']) || !empty($exp['location'])): ?>
                                <div class="small text-secondary mt-1">
                                    <?= e(implode(' · ', array_filter([$exp['employment_type'] ?? '', $exp['location'] ?? '']))) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($exp['summary'])): ?>
                    <p class="text-secondary mb-3"><?= e($exp['summary']) ?></p>
                    <?php endif; ?>

                    <?php if ($bullets !== []): ?>
                    <ul class="mb-0 ps-3 text-secondary">
                        <?php foreach ($bullets as $item): ?>
                            <li class="mb-1"><?= e($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PROJECTS -->
<section id="projects" class="section-block">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="section-eyebrow">Engineering Work</div>
                <h2 class="section-title mb-1">Projects</h2>
                <p class="section-subtitle mb-0">Infrastructure setups, monitoring pipelines, QA automation, and web platforms.</p>
            </div>

            <?php if (!empty($projectCategories)): ?>
            <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter projects by category">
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
                    'in_progress' => 'text-bg-warning',
                    'planned' => 'text-bg-secondary',
                    default => 'text-bg-success',
                };
                ?>
                <div class="col-md-6 col-lg-4" data-project-card data-category-slug="<?= e($project['category_slug']) ?>">
                    <article class="eng-card eng-card-hover h-100 d-flex flex-column">
                        <div class="project-thumb-wrap">
                            <img src="<?= e($thumb) ?>"
                                 alt="<?= e($project['title']) ?> thumbnail"
                                 class="project-thumb-img"
                                 width="800"
                                 height="450"
                                 loading="lazy">
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <span class="small fw-semibold text-info"><?= e($project['category_name']) ?></span>
                                <span class="badge <?= e($statusClass) ?>"><?= e($statusText) ?></span>
                            </div>

                            <h3 class="h5 fw-bold mb-2">
                                <a href="/projects/<?= e(rawurlencode((string) $project['slug'])) ?>" class="text-reset">
                                    <?= e($project['title']) ?>
                                </a>
                            </h3>

                            <p class="text-secondary small mb-3 flex-grow-1"><?= e($project['short_description']) ?></p>

                            <div class="d-flex flex-wrap gap-1 mb-3">
                                <?php foreach (array_slice($stackItems, 0, 5) as $tech): ?>
                                    <span class="tech-chip py-1 px-2 small"><?= e($tech) ?></span>
                                <?php endforeach; ?>
                            </div>

                            <div class="d-flex flex-wrap gap-2 pt-2 border-top border-secondary-subtle">
                                <a href="/projects/<?= e(rawurlencode((string) $project['slug'])) ?>" class="btn btn-sm btn-accent-primary">
                                    Details
                                </a>
                                <?php if (!empty($project['github_url'])): ?>
                                <a href="<?= e($project['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-accent-outline">
                                    <i class="bi bi-github me-1" aria-hidden="true"></i> Code
                                </a>
                                <?php endif; ?>
                                <?php if (!empty($project['live_url'])): ?>
                                <a href="<?= e($project['live_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-accent-outline">
                                    <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i> Live
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- EDUCATION -->
<section id="education" class="section-block section-alt">
    <div class="container">
        <div class="mb-4">
            <div class="section-eyebrow">Academic Foundation</div>
            <h2 class="section-title">Education</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($education as $edu): ?>
                <div class="col-lg-6">
                    <article class="eng-card p-4 h-100">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <h3 class="h5 fw-bold mb-1"><?= e($edu['qualification']) ?></h3>
                                <div class="fw-semibold text-info"><?= e($edu['institution']) ?></div>
                            </div>
                            <span class="badge text-bg-primary">
                                <?php if (!empty($edu['start_year']) && !empty($edu['end_year'])): ?>
                                    <?= e((string) $edu['start_year']) ?> – <?= e((string) $edu['end_year']) ?>
                                <?php elseif (!empty($edu['end_year'])): ?>
                                    <?= e((string) $edu['end_year']) ?>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="small text-secondary mb-2 d-flex flex-wrap gap-3">
                            <?php if (!empty($edu['location'])): ?>
                                <span><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= e($edu['location']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($edu['score_value'])): ?>
                                <span><i class="bi bi-award me-1" aria-hidden="true"></i><?= e($edu['score_label'] ?: 'Score') ?>: <strong><?= e($edu['score_value']) ?></strong></span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($edu['description'])): ?>
                        <p class="text-secondary small mb-0"><?= e($edu['description']) ?></p>
                        <?php endif; ?>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CERTIFICATIONS -->
<?php if ($showCerts): ?>
<section id="certifications" class="section-block">
    <div class="container">
        <div class="mb-4">
            <div class="section-eyebrow">Credentials</div>
            <h2 class="section-title">Certifications</h2>
        </div>

        <?php if (!empty($certifications)): ?>
            <div class="row g-4">
                <?php foreach ($certifications as $cert): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="eng-card p-4 h-100 d-flex flex-column">
                            <h3 class="h5 fw-bold mb-1"><?= e($cert['name']) ?></h3>
                            <div class="text-info fw-semibold small mb-2"><?= e($cert['issuing_organization']) ?></div>
                            <div class="small text-secondary mb-2">
                                <?php if (!empty($cert['issue_date'])): ?>
                                    Issued: <?= e(format_date($cert['issue_date'], 'M Y')) ?>
                                <?php endif; ?>
                                <?php if ((int) $cert['does_not_expire'] === 1): ?>
                                    · No Expiry
                                <?php elseif (!empty($cert['expiry_date'])): ?>
                                    · Expires: <?= e(format_date($cert['expiry_date'], 'M Y')) ?>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($cert['credential_id'])): ?>
                                <div class="small text-secondary mb-3">Credential ID: <code><?= e($cert['credential_id']) ?></code></div>
                            <?php endif; ?>
                            <div class="mt-auto d-flex flex-wrap gap-2">
                                <?php if (!empty($cert['verification_url'])): ?>
                                    <a href="<?= e($cert['verification_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-accent-outline">
                                        Verify Credential
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($cert['certificate_file'])): ?>
                                    <a href="<?= e(upload_url($cert['certificate_file']) ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-accent-primary">
                                        View Certificate
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="eng-card p-4">
                <p class="text-secondary mb-0">No certifications have been published yet. Verified credentials added in the Admin CMS will appear here automatically.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- CONTACT -->
<section id="contact" class="section-block section-alt">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="section-eyebrow">Get In Touch</div>
                <h2 class="section-title">Contact</h2>
                <p class="text-secondary mb-4">
                    <?= e($settings['contact_intro'] ?? 'Feel free to reach out for DevOps, testing, or open-source engineering inquiries.') ?>
                </p>

                <div class="d-grid gap-3">
                    <?php if (!empty($profile['email'])): ?>
                    <div class="eng-card p-3 d-flex align-items-center gap-3">
                        <span class="badge text-bg-primary p-2 rounded-3"><i class="bi bi-envelope-fill fs-5" aria-hidden="true"></i></span>
                        <div>
                            <div class="small text-secondary">Direct Email</div>
                            <a href="mailto:<?= e($profile['email']) ?>" class="fw-semibold"><?= e($profile['email']) ?></a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php foreach ($socialLinks as $link): ?>
                    <a href="<?= e($link['url']) ?>"
                       <?= str_starts_with(strtolower((string) $link['url']), 'http') ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                       class="eng-card eng-card-hover p-3 d-flex align-items-center justify-content-between text-reset">
                        <span class="d-flex align-items-center gap-3">
                            <span class="badge text-bg-primary bg-opacity-25 text-info p-2 rounded-3">
                                <i class="bi <?= e($link['icon']) ?> fs-5" aria-hidden="true"></i>
                            </span>
                            <span class="fw-semibold"><?= e($link['label']) ?></span>
                        </span>
                        <i class="bi bi-arrow-right text-secondary" aria-hidden="true"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="eng-card p-4">
                    <h3 class="h5 fw-bold mb-3">Send a Message</h3>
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
                                <label for="sender_name" class="form-label">Your Name <span class="text-danger">*</span></label>
                                <input type="text"
                                       id="sender_name"
                                       name="sender_name"
                                       class="form-control eng-input <?= !empty($errors['sender_name']) ? 'is-invalid' : '' ?>"
                                       value="<?= old('sender_name') ?>"
                                       maxlength="120"
                                       required>
                                <?php if (!empty($errors['sender_name'])): ?>
                                <div class="invalid-feedback d-block"><?= e($errors['sender_name']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="sender_email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email"
                                       id="sender_email"
                                       name="sender_email"
                                       class="form-control eng-input <?= !empty($errors['sender_email']) ? 'is-invalid' : '' ?>"
                                       value="<?= old('sender_email') ?>"
                                       maxlength="190"
                                       required>
                                <?php if (!empty($errors['sender_email'])): ?>
                                <div class="invalid-feedback d-block"><?= e($errors['sender_email']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                <input type="text"
                                       id="subject"
                                       name="subject"
                                       class="form-control eng-input <?= !empty($errors['subject']) ? 'is-invalid' : '' ?>"
                                       value="<?= old('subject') ?>"
                                       maxlength="190"
                                       required>
                                <?php if (!empty($errors['subject'])): ?>
                                <div class="invalid-feedback d-block"><?= e($errors['subject']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label for="message_body" class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea id="message_body"
                                          name="message_body"
                                          rows="5"
                                          class="form-control eng-input <?= !empty($errors['message_body']) ? 'is-invalid' : '' ?>"
                                          minlength="10"
                                          maxlength="4000"
                                          required><?= old('message_body') ?></textarea>
                                <?php if (!empty($errors['message_body'])): ?>
                                <div class="invalid-feedback d-block"><?= e($errors['message_body']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <button id="contactSubmitBtn" type="submit" class="btn btn-accent-primary px-4 py-2">
                                    <span id="contactSubmitSpinner" class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
                                    <span id="contactSubmitText">Send Message</span>
                                </button>
                            </div>
                        </div>
                    </form>
                    <?php else: ?>
                    <p class="text-secondary mb-0">The contact form is temporarily paused. Please reach out via the email or social links listed alongside.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
