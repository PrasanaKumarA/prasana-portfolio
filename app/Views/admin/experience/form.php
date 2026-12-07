<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary-subtle">
        <h2 class="h5 fw-bold mb-0"><?= $item ? 'Edit Experience' : 'Add Experience' ?></h2>
        <a href="/admin/experience" class="btn btn-sm btn-outline-brand">Back</a>
    </div>

    <form method="POST" action="<?= e($action) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="organization" class="form-label small fw-semibold">Organization <span class="text-danger">*</span></label>
                <input type="text" id="organization" name="organization" class="form-control <?= !empty($errors['organization']) ? 'is-invalid' : '' ?>" value="<?= old('organization', $item['organization'] ?? '') ?>" required>
                <?php if (!empty($errors['organization'])): ?><div class="invalid-feedback"><?= e($errors['organization']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label for="role" class="form-label small fw-semibold">Role <span class="text-danger">*</span></label>
                <input type="text" id="role" name="role" class="form-control <?= !empty($errors['role']) ? 'is-invalid' : '' ?>" value="<?= old('role', $item['role'] ?? '') ?>" required>
                <?php if (!empty($errors['role'])): ?><div class="invalid-feedback"><?= e($errors['role']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label for="employment_type" class="form-label small fw-semibold">Type (e.g. Fellowship, Full-time)</label>
                <input type="text" id="employment_type" name="employment_type" class="form-control" value="<?= old('employment_type', $item['employment_type'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label for="location" class="form-label small fw-semibold">Location</label>
                <input type="text" id="location" name="location" class="form-control" value="<?= old('location', $item['location'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label for="display_order" class="form-label small fw-semibold">Display Order</label>
                <input type="number" id="display_order" name="display_order" class="form-control" value="<?= old('display_order', (string) ($item['display_order'] ?? 0)) ?>">
            </div>
            <div class="col-md-4">
                <label for="start_date" class="form-label small fw-semibold">Start Date <span class="text-danger">*</span></label>
                <input type="date" id="start_date" name="start_date" class="form-control <?= !empty($errors['start_date']) ? 'is-invalid' : '' ?>" value="<?= old('start_date', $item['start_date'] ?? '') ?>" required>
                <?php if (!empty($errors['start_date'])): ?><div class="invalid-feedback"><?= e($errors['start_date']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label small fw-semibold">End / Expected End Date</label>
                <input type="date" id="end_date" name="end_date" class="form-control <?= !empty($errors['end_date']) ? 'is-invalid' : '' ?>" value="<?= old('end_date', $item['end_date'] ?? '') ?>">
                <?php if (!empty($errors['end_date'])): ?><div class="invalid-feedback"><?= e($errors['end_date']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-4 d-flex flex-column justify-content-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="is_current" name="is_current" value="1" <?= (int) ($item['is_current'] ?? 0) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="is_current">Current / Ongoing</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="1" <?= (int) ($item['is_visible'] ?? 1) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="is_visible">Visible on Portfolio</label>
                </div>
            </div>
            <div class="col-12">
                <label for="summary" class="form-label small fw-semibold">Summary</label>
                <textarea id="summary" name="summary" rows="2" class="form-control"><?= old('summary', $item['summary'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
                <label for="responsibilities" class="form-label small fw-semibold">Responsibilities &amp; Activities (one per line) <span class="text-danger">*</span></label>
                <textarea id="responsibilities" name="responsibilities" rows="6" class="form-control <?= !empty($errors['responsibilities']) ? 'is-invalid' : '' ?>" required><?= old('responsibilities', $item['responsibilities'] ?? '') ?></textarea>
                <?php if (!empty($errors['responsibilities'])): ?><div class="invalid-feedback"><?= e($errors['responsibilities']) ?></div><?php endif; ?>
            </div>
            <div class="col-12 pt-3 border-top border-secondary-subtle">
                <button type="submit" class="btn btn-primary-brand px-4"><?= $item ? 'Update Experience' : 'Create Experience' ?></button>
            </div>
        </div>
    </form>
</div>
