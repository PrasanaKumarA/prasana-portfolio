<div class="row g-4">
    <div class="col-lg-6">
        <div class="admin-card p-4 h-100">
            <h2 class="h5 fw-bold mb-2">Upload or Replace Resume (PDF)</h2>
            <p class="small text-muted-custom mb-4">Only verified PDF documents up to 5 MB are accepted. Uploading a new PDF replaces the previous resume automatically.</p>

            <form method="POST" action="/admin/resume" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="resume_file" class="form-label small fw-semibold">Select PDF Resume <span class="text-danger">*</span></label>
                    <input type="file" id="resume_file" name="resume_file" class="form-control" accept=".pdf,application/pdf" required>
                </div>
                <button type="submit" class="btn btn-primary-brand">
                    <i class="bi bi-cloud-arrow-up me-1"></i> Upload Resume PDF
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-card p-4 h-100">
            <h2 class="h5 fw-bold mb-3">Current Published Resume</h2>
            <?php if (!empty($profile['resume_path'])): ?>
                <div class="p-3 rounded border border-secondary-subtle mb-3 d-flex align-items-center gap-3">
                    <span class="admin-stat-icon"><i class="bi bi-file-earmark-pdf fs-4"></i></span>
                    <div>
                        <div class="fw-semibold"><?= e($profile['resume_filename'] ?? 'Resume.pdf') ?></div>
                        <div class="small text-muted-custom">
                            Updated: <?= e($profile['resume_updated_at'] ? format_date($profile['resume_updated_at'], 'M d, Y H:i') : 'Recently') ?>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="/resume/download" target="_blank" class="btn btn-sm btn-outline-brand">
                        <i class="bi bi-download me-1"></i> Download / Preview PDF
                    </a>
                    <form method="POST" action="/admin/resume/delete" data-confirm="Remove published resume PDF?">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove Resume</button>
                    </form>
                </div>
            <?php else: ?>
                <p class="text-muted-custom mb-0">No PDF resume has been uploaded yet. The "Download Resume" button on the public portfolio remains hidden until a resume is uploaded.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
