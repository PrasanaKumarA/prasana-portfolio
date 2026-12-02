<?php
$thumb = upload_url($project['thumbnail_path'] ?? null) ?? asset_url('images/default-project.svg');
$stackItems = array_filter(array_map('trim', explode(',', (string) ($project['tech_stack'] ?? ''))));
$statusText = match ($project['status'] ?? 'completed') {
    'in_progress' => 'In Progress',
    'planned' => 'Planned',
    'archived' => 'Archived',
    default => 'Completed',
};
?>
<section class="section-block">
    <div class="container">
        <div class="mb-4">
            <a href="/#projects" class="btn btn-sm btn-accent-outline mb-3">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to Projects
            </a>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge text-bg-primary"><?= e($project['category_name']) ?></span>
                <span class="badge text-bg-secondary"><?= e($statusText) ?></span>
                <?php if ((int) $project['is_featured'] === 1): ?>
                    <span class="badge text-bg-info">Featured</span>
                <?php endif; ?>
            </div>
            <h1 class="section-title mb-2"><?= e($project['title']) ?></h1>
            <p class="lead text-secondary"><?= e($project['short_description']) ?></p>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="eng-card overflow-hidden mb-4">
                    <img src="<?= e($thumb) ?>"
                         alt="<?= e($project['title']) ?> preview"
                         class="w-100 object-fit-cover"
                         style="max-height: 440px;">
                </div>

                <div class="eng-card p-4 mb-4">
                    <h2 class="h4 fw-bold mb-3">Overview &amp; Implementation</h2>
                    <div class="text-secondary"><?= nl2br(e($project['description'])) ?></div>
                </div>

                <?php if (!empty($project['gallery'])): ?>
                <div class="eng-card p-4">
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
                                    <figcaption class="small text-secondary mt-1"><?= e($img['caption']) ?></figcaption>
                                    <?php endif; ?>
                                </figure>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="eng-card p-4">
                    <h2 class="h5 fw-bold mb-3">Project Details</h2>

                    <?php if (!empty($project['start_date']) || !empty($project['completion_date'])): ?>
                    <div class="mb-3 small text-secondary">
                        <?php if (!empty($project['start_date'])): ?>
                            <div><strong>Started:</strong> <?= e(format_date($project['start_date'], 'M d, Y')) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($project['completion_date'])): ?>
                            <div><strong>Completed:</strong> <?= e(format_date($project['completion_date'], 'M d, Y')) ?></div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <div class="small fw-semibold text-secondary mb-2">Technology Stack</div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($stackItems as $tech): ?>
                                <span class="tech-chip"><?= e($tech) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <?php if (!empty($project['github_url'])): ?>
                        <a href="<?= e($project['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-accent-primary">
                            <i class="bi bi-github me-1" aria-hidden="true"></i> View Source on GitHub
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($project['live_url'])): ?>
                        <a href="<?= e($project['live_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-accent-outline">
                            <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i> Open Live URL
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
