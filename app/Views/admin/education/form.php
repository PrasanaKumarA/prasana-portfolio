<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary-subtle">
        <h2 class="h5 fw-bold mb-0"><?= $item ? 'Edit Education' : 'Add Education' ?></h2>
        <a href="/admin/education" class="btn btn-sm btn-outline-brand">Back</a>
    </div>

    <form method="POST" action="<?= e($action) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="qualification" class="form-label small fw-semibold">Qualification <span class="text-danger">*</span></label>
                <input type="text" id="qualification" name="qualification" class="form-control <?= !empty($errors['qualification']) ? 'is-invalid' : '' ?>" value="<?= old('qualification', $item['qualification'] ?? '') ?>" required>
                <?php if (!empty($errors['qualification'])): ?><div class="invalid-feedback"><?= e($errors['qualification']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label for="institution" class="form-label small fw-semibold">Institution <span class="text-danger">*</span></label>
                <input type="text" id="institution" name="institution" class="form-control <?= !empty($errors['institution']) ? 'is-invalid' : '' ?>" value="<?= old('institution', $item['institution'] ?? '') ?>" required>
                <?php if (!empty($errors['institution'])): ?><div class="invalid-feedback"><?= e($errors['institution']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label for="location" class="form-label small fw-semibold">Location</label>
                <input type="text" id="location" name="location" class="form-control" value="<?= old('location', $item['location'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label for="start_year" class="form-label small fw-semibold">Start Year</label>
                <input type="number" id="start_year" name="start_year" class="form-control" value="<?= old('start_year', (string) ($item['start_year'] ?? '')) ?>">
            </div>
            <div class="col-md-2">
                <label for="end_year" class="form-label small fw-semibold">Completion Year</label>
                <input type="number" id="end_year" name="end_year" class="form-control" value="<?= old('end_year', (string) ($item['end_year'] ?? '')) ?>">
            </div>
            <div class="col-md-2">
                <label for="score_label" class="form-label small fw-semibold">Score Label</label>
                <input type="text" id="score_label" name="score_label" class="form-control" value="<?= old('score_label', $item['score_label'] ?? 'Percentage') ?>">
            </div>
            <div class="col-md-2">
                <label for="score_value" class="form-label small fw-semibold">Score Value</label>
                <input type="text" id="score_value" name="score_value" class="form-control" value="<?= old('score_value', $item['score_value'] ?? '') ?>">
            </div>
            <div class="col-md-9">
                <label for="description" class="form-label small fw-semibold">Notes / Focus Areas</label>
                <textarea id="description" name="description" rows="3" class="form-control"><?= old('description', $item['description'] ?? '') ?></textarea>
            </div>
            <div class="col-md-3">
                <label for="display_order" class="form-label small fw-semibold">Display Order</label>
                <input type="number" id="display_order" name="display_order" class="form-control mb-3" value="<?= old('display_order', (string) ($item['display_order'] ?? 0)) ?>">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="1" <?= (int) ($item['is_visible'] ?? 1) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="is_visible">Visible</label>
                </div>
            </div>
            <div class="col-12 pt-3 border-top border-secondary-subtle">
                <button type="submit" class="btn btn-primary-brand px-4"><?= $item ? 'Update Education' : 'Create Education' ?></button>
            </div>
        </div>
    </form>
</div>
