<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary-subtle">
        <h2 class="h5 fw-bold mb-0"><?= $item ? 'Edit Skill' : 'Add Skill' ?></h2>
        <a href="/admin/skills" class="btn btn-sm btn-outline-brand">Back to Skills</a>
    </div>

    <form method="POST" action="<?= e($action) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label small fw-semibold">Skill Name <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control <?= !empty($errors['name']) ? 'is-invalid' : '' ?>" value="<?= old('name', $item['name'] ?? '') ?>" required>
                <?php if (!empty($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="category_id" class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                <select id="category_id" name="category_id" class="form-select <?= !empty($errors['category_id']) ? 'is-invalid' : '' ?>" required>
                    <option value="">Select category...</option>
                    <?php $selectedCat = old('category_id', (string) ($item['category_id'] ?? '')); ?>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (string) $cat['id'] === $selectedCat ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['category_id'])): ?><div class="invalid-feedback"><?= e($errors['category_id']) ?></div><?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="icon" class="form-label small fw-semibold">Bootstrap Icon Class</label>
                <input type="text" id="icon" name="icon" class="form-control" value="<?= old('icon', $item['icon'] ?? 'bi-check2-circle') ?>" placeholder="e.g. bi-terminal">
            </div>

            <div class="col-md-3">
                <label for="display_order" class="form-label small fw-semibold">Display Order</label>
                <input type="number" id="display_order" name="display_order" class="form-control" value="<?= old('display_order', (string) ($item['display_order'] ?? 0)) ?>">
            </div>

            <div class="col-md-3 d-flex flex-column justify-content-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" <?= (int) ($item['is_featured'] ?? 0) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="is_featured">Featured on Hero</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= (int) ($item['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="is_active">Active</label>
                </div>
            </div>

            <div class="col-12 pt-3 border-top border-secondary-subtle">
                <button type="submit" class="btn btn-primary-brand px-4"><?= $item ? 'Update Skill' : 'Create Skill' ?></button>
            </div>
        </div>
    </form>
</div>
