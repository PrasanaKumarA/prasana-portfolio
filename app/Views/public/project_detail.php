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
?>
<section class="section-block">
    <div class="container">
        <div class="mb-4">
            <a href="/#projects" class="btn btn-sm btn-outline-brand mb-3">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to Projects
            </a>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="font-mono-code small fw-semibold" style="color: var(--accent-cyan);"><?= e($project['category_name']) ?></span>
                <span class="status-badge <?= e($statusClass) ?>"><?= e($statusText) ?></span>
                <?php if ((int) $project['is_featured'] === 1): ?>
                    <span class="small font-mono-code" style="color: var(--accent-secondary);">
                        <i class="bi bi-stars" aria-hidden="true"></i> Featured
                    </span>
                <?php endif; ?>
            </div>
            <h1 class="section-title mb-2"><?= e($project['title']) ?></h1>
            <p class="lead text-muted-custom" style="max-width: 48rem;"><?= e($project['short_description']) ?></p>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="surface-card overflow-hidden mb-4">
                    <img src="<?= e($thumb) ?>"
                         alt="<?= e($project['title']) ?> preview"
                         class="w-100 object-fit-cover"
                         style="max-height: 460px;">
                </div>

                <article class="surface-card surface-card-accent p-4 p-lg-5 mb-4">
                    <h2 class="h4 fw-bold mb-3">Overview &amp; Implementation</h2>
                    <div class="text-secondary-custom" style="line-height: 1.8;"><?= nl2br(e($project['description'])) ?></div>
                </article>

                <?php if (!empty($project['gallery'])): ?>
                <div class="surface-card p-4">
                    <h2 class="h5 fw-bold mb-3">Project Gallery</h2>
                    <div class="row g-3">
                        <?php foreach ($project['gallery'] as $img): ?>
                            <div class="col-sm-6">
                                <figure class="mb-0">
                                    <img src="<?= e(upload_url($img['image_path']) ?? '') ?>"
                                         alt="<?= e($img['caption'] ?: $project['title']) ?>"
                                         class="img-fluid rounded border"
                                         loading="lazy">
                                    <?php if (!empty($img['caption'])): ?>
                                    <figcaption class="small text-muted-custom mt-2"><?= e($img['caption']) ?></figcaption>
                                    <?php endif; ?>
                                </figure>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <aside class="surface-card p-4 sticky-lg-top" style="top: 6rem;">
                    <h2 class="h5 fw-bold mb-3">Project Metadata</h2>

                    <?php if (!empty($project['start_date']) || !empty($project['completion_date'])): ?>
                    <div class="mb-4 pb-3 border-bottom border-secondary-subtle small text-secondary-custom d-grid gap-1">
                        <?php if (!empty($project['start_date'])): ?>
                            <div><span class="text-muted-custom">Started:</span> <strong><?= e(format_date($project['start_date'], 'M d, Y')) ?></strong></div>
                        <?php endif; ?>
                        <?php if (!empty($project['completion_date'])): ?>
                            <div><span class="text-muted-custom">Completed:</span> <strong><?= e(format_date($project['completion_date'], 'M d, Y')) ?></strong></div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <div class="small font-mono-code text-uppercase text-muted-custom mb-2">Technology Stack</div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($stackItems as $tech): ?>
                                <span class="skill-pill"><?= e($tech) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <?php if (!empty($project['github_url'])): ?>
                        <a href="<?= e($project['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary-brand">
                            <i class="bi bi-github me-1" aria-hidden="true"></i> View Source on GitHub
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($project['live_url'])): ?>
                        <a href="<?= e($project['live_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-brand">
                            <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i> Open Live URL
                        </a>
                        <?php endif; ?>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>
