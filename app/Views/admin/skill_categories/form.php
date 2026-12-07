<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary-subtle">
        <h2 class="h5 fw-bold mb-0"><?= $item ? 'Edit Skill Category' : 'Add Skill Category' ?></h2>
        <a href="/admin/skill-categories" class="btn btn-sm btn-outline-brand">Back</a>
    </div>

    <form method="POST" action="<?= e($action) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label small fw-semibold">Category Name <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control <?= !empty($errors['name']) ? 'is-invalid' : '' ?>" value="<?= old('name', $item['name'] ?? '') ?>" required>
                <?php if (!empty($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-3">
                <label for="icon" class="form-label small fw-semibold">Bootstrap Icon</label>
                <input type="text" id="icon" name="icon" class="form-control" value="<?= old('icon', $item['icon'] ?? 'bi-layers') ?>">
            </div>
            <div class="col-md-3">
                <label for="display_order" class="form-label small fw-semibold">Display Order</label>
                <input type="number" id="display_order" name="display_order" class="form-control" value="<?= old('display_order', (string) ($item['display_order'] ?? 0)) ?>">
            </div>
            <div class="col-12">
                <label for="description" class="form-label small fw-semibold">Description</label>
                <input type="text" id="description" name="description" class="form-control" value="<?= old('description', $item['description'] ?? '') ?>">
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= (int) ($item['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="is_active">Active</label>
                </div>
            </div>
            <div class="col-12 pt-3 border-top border-secondary-subtle">
                <button type="submit" class="btn btn-primary-brand px-4"><?= $item ? 'Update Category' : 'Create Category' ?></button>
            </div>
        </div>
    </form>
</div>
