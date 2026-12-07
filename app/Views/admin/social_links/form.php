<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary-subtle">
        <h2 class="h5 fw-bold mb-0"><?= $item ? 'Edit Social Link' : 'Add Social Link' ?></h2>
        <a href="/admin/social-links" class="btn btn-sm btn-outline-brand">Back</a>
    </div>

    <form method="POST" action="<?= e($action) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="platform" class="form-label small fw-semibold">Platform Key <span class="text-danger">*</span></label>
                <input type="text" id="platform" name="platform" class="form-control <?= !empty($errors['platform']) ? 'is-invalid' : '' ?>" value="<?= old('platform', $item['platform'] ?? '') ?>" placeholder="github, linkedin, youtube, email" required>
                <?php if (!empty($errors['platform'])): ?><div class="invalid-feedback"><?= e($errors['platform']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label for="label" class="form-label small fw-semibold">Display Label <span class="text-danger">*</span></label>
                <input type="text" id="label" name="label" class="form-control <?= !empty($errors['label']) ? 'is-invalid' : '' ?>" value="<?= old('label', $item['label'] ?? '') ?>" required>
                <?php if (!empty($errors['label'])): ?><div class="invalid-feedback"><?= e($errors['label']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label for="icon" class="form-label small fw-semibold">Bootstrap Icon Class</label>
                <input type="text" id="icon" name="icon" class="form-control" value="<?= old('icon', $item['icon'] ?? 'bi-link-45deg') ?>">
            </div>
            <div class="col-md-8">
                <label for="url" class="form-label small fw-semibold">URL or mailto: <span class="text-danger">*</span></label>
                <input type="text" id="url" name="url" class="form-control <?= !empty($errors['url']) ? 'is-invalid' : '' ?>" value="<?= old('url', $item['url'] ?? '') ?>" required>
                <?php if (!empty($errors['url'])): ?><div class="invalid-feedback"><?= e($errors['url']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-2">
                <label for="display_order" class="form-label small fw-semibold">Display Order</label>
                <input type="number" id="display_order" name="display_order" class="form-control" value="<?= old('display_order', (string) ($item['display_order'] ?? 0)) ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="1" <?= (int) ($item['is_visible'] ?? 1) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="is_visible">Visible</label>
                </div>
            </div>
            <div class="col-12 pt-3 border-top border-secondary-subtle">
                <button type="submit" class="btn btn-primary-brand px-4"><?= $item ? 'Update Link' : 'Create Link' ?></button>
            </div>
        </div>
    </form>
</div>
