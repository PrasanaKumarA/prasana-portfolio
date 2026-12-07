<div class="admin-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary-subtle">
        <h2 class="h5 fw-bold mb-0"><?= $item ? 'Edit Project' : 'Create Project' ?></h2>
        <a href="/admin/projects" class="btn btn-sm btn-outline-brand">Back to Projects</a>
    </div>

    <form method="POST" action="<?= e($action) ?>" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="title" class="form-label small fw-semibold">Project Title <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" class="form-control <?= !empty($errors['title']) ? 'is-invalid' : '' ?>" value="<?= old('title', $item['title'] ?? '') ?>" required>
                <?php if (!empty($errors['title'])): ?><div class="invalid-feedback"><?= e($errors['title']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-3">
                <label for="category_id" class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                <select id="category_id" name="category_id" class="form-select <?= !empty($errors['category_id']) ? 'is-invalid' : '' ?>" required>
                    <option value="">Select category...</option>
                    <?php $selCat = old('category_id', (string) ($item['category_id'] ?? '')); ?>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (string) $cat['id'] === $selCat ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['category_id'])): ?><div class="invalid-feedback"><?= e($errors['category_id']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label small fw-semibold">Status</label>
                <?php $selStatus = old('status', $item['status'] ?? 'completed'); ?>
                <select id="status" name="status" class="form-select">
                    <option value="completed" <?= $selStatus === 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="in_progress" <?= $selStatus === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="planned" <?= $selStatus === 'planned' ? 'selected' : '' ?>>Planned</option>
                    <option value="archived" <?= $selStatus === 'archived' ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="slug" class="form-label small fw-semibold">URL Slug (optional)</label>
                <input type="text" id="slug" name="slug" class="form-control" value="<?= old('slug', $item['slug'] ?? '') ?>" placeholder="auto-generated if blank">
            </div>
            <div class="col-md-4">
                <label for="start_date" class="form-label small fw-semibold">Start Date</label>
                <input type="date" id="start_date" name="start_date" class="form-control" value="<?= old('start_date', $item['start_date'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label for="completion_date" class="form-label small fw-semibold">Completion Date</label>
                <input type="date" id="completion_date" name="completion_date" class="form-control" value="<?= old('completion_date', $item['completion_date'] ?? '') ?>">
            </div>

            <div class="col-12">
                <label for="tech_stack" class="form-label small fw-semibold">Technology Tags (comma-separated) <span class="text-danger">*</span></label>
                <input type="text" id="tech_stack" name="tech_stack" class="form-control <?= !empty($errors['tech_stack']) ? 'is-invalid' : '' ?>" value="<?= old('tech_stack', $item['tech_stack'] ?? '') ?>" placeholder="Kubernetes, Helm, Docker, Linux" required>
                <?php if (!empty($errors['tech_stack'])): ?><div class="invalid-feedback"><?= e($errors['tech_stack']) ?></div><?php endif; ?>
            </div>

            <div class="col-12">
                <label for="short_description" class="form-label small fw-semibold">Short Description <span class="text-danger">*</span></label>
                <input type="text" id="short_description" name="short_description" maxlength="280" class="form-control <?= !empty($errors['short_description']) ? 'is-invalid' : '' ?>" value="<?= old('short_description', $item['short_description'] ?? '') ?>" required>
                <?php if (!empty($errors['short_description'])): ?><div class="invalid-feedback"><?= e($errors['short_description']) ?></div><?php endif; ?>
            </div>

            <div class="col-12">
                <label for="description" class="form-label small fw-semibold">Full Description <span class="text-danger">*</span></label>
                <textarea id="description" name="description" rows="5" class="form-control <?= !empty($errors['description']) ? 'is-invalid' : '' ?>" required><?= old('description', $item['description'] ?? '') ?></textarea>
                <?php if (!empty($errors['description'])): ?><div class="invalid-feedback"><?= e($errors['description']) ?></div><?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="github_url" class="form-label small fw-semibold">GitHub URL</label>
                <input type="url" id="github_url" name="github_url" class="form-control <?= !empty($errors['github_url']) ? 'is-invalid' : '' ?>" value="<?= old('github_url', $item['github_url'] ?? '') ?>">
                <?php if (!empty($errors['github_url'])): ?><div class="invalid-feedback"><?= e($errors['github_url']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label for="live_url" class="form-label small fw-semibold">Live URL</label>
                <input type="url" id="live_url" name="live_url" class="form-control <?= !empty($errors['live_url']) ? 'is-invalid' : '' ?>" value="<?= old('live_url', $item['live_url'] ?? '') ?>">
                <?php if (!empty($errors['live_url'])): ?><div class="invalid-feedback"><?= e($errors['live_url']) ?></div><?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="thumbnail" class="form-label small fw-semibold">Project Thumbnail (JPG, PNG, WEBP)</label>
                <input type="file" id="thumbnail" name="thumbnail" class="form-control <?= !empty($errors['thumbnail']) ? 'is-invalid' : '' ?>" accept=".jpg,.jpeg,.png,.webp" data-preview-target="projectThumbPreview">
                <?php if (!empty($errors['thumbnail'])): ?><div class="invalid-feedback"><?= e($errors['thumbnail']) ?></div><?php endif; ?>
                <?php $previewThumb = upload_url($item['thumbnail_path'] ?? null) ?? asset_url('images/default-project.svg'); ?>
                <div class="mt-2 d-flex align-items-center gap-3">
                    <img id="projectThumbPreview" src="<?= e($previewThumb) ?>" alt="Thumbnail preview" height="58" class="rounded border object-fit-cover">
                    <?php if (!empty($item['thumbnail_path'])): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remove_thumbnail" name="remove_thumbnail" value="1">
                            <label class="form-check-label small" for="remove_thumbnail">Remove thumbnail</label>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-6">
                <label for="gallery_images" class="form-label small fw-semibold">Add Gallery Images (optional, multiple)</label>
                <input type="file" id="gallery_images" name="gallery_images[]" class="form-control" accept=".jpg,.jpeg,.png,.webp" multiple>
            </div>

            <div class="col-md-4">
                <label for="display_order" class="form-label small fw-semibold">Display Order</label>
                <input type="number" id="display_order" name="display_order" class="form-control" value="<?= old('display_order', (string) ($item['display_order'] ?? 0)) ?>">
            </div>

            <div class="col-md-8 d-flex align-items-end gap-4">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" <?= (int) ($item['is_featured'] ?? 0) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_featured">Featured Project</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="1" <?= (int) ($item['is_visible'] ?? 1) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_visible">Visible on Portfolio</label>
                </div>
            </div>

            <div class="col-12 pt-3 border-top border-secondary-subtle">
                <button type="submit" class="btn btn-primary-brand px-4"><?= $item ? 'Update Project' : 'Create Project' ?></button>
            </div>
        </div>
    </form>
</div>

<?php if ($item && !empty($gallery)): ?>
<div class="admin-card p-4">
    <h3 class="h6 fw-bold mb-3">Existing Project Gallery Images</h3>
    <div class="row g-3">
        <?php foreach ($gallery as $img): ?>
            <div class="col-sm-6 col-md-3">
                <div class="border border-secondary-subtle rounded p-2 text-center">
                    <img src="<?= e(upload_url($img['image_path']) ?? '') ?>" alt="Gallery image" class="img-fluid rounded mb-2" style="max-height: 120px;">
                    <form method="POST" action="/admin/projects/<?= (int) $item['id'] ?>/images/<?= (int) $img['id'] ?>/delete" data-confirm="Remove this gallery image?">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100">Remove</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
