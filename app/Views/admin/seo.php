<div class="admin-card p-4">
    <div class="mb-4 pb-3 border-bottom border-secondary-subtle">
        <h2 class="h5 fw-bold mb-1">SEO &amp; Open Graph Settings</h2>
        <p class="small text-muted-custom mb-0">Manage page titles, meta tags, Open Graph sharing previews, canonical URLs, and search indexing.</p>
    </div>

    <form method="POST" action="/admin/seo" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-12">
                <label for="site_title" class="form-label small fw-semibold">Site Title <span class="text-danger">*</span></label>
                <input type="text" id="site_title" name="site_title" class="form-control <?= !empty($errors['site_title']) ? 'is-invalid' : '' ?>" value="<?= old('site_title', $settings['site_title'] ?? '') ?>" required>
                <?php if (!empty($errors['site_title'])): ?><div class="invalid-feedback"><?= e($errors['site_title']) ?></div><?php endif; ?>
            </div>

            <div class="col-12">
                <label for="meta_description" class="form-label small fw-semibold">Meta Description <span class="text-danger">*</span></label>
                <textarea id="meta_description" name="meta_description" rows="3" class="form-control <?= !empty($errors['meta_description']) ? 'is-invalid' : '' ?>" required><?= old('meta_description', $settings['meta_description'] ?? '') ?></textarea>
                <?php if (!empty($errors['meta_description'])): ?><div class="invalid-feedback"><?= e($errors['meta_description']) ?></div><?php endif; ?>
            </div>

            <div class="col-12">
                <label for="meta_keywords" class="form-label small fw-semibold">Meta Keywords (comma-separated)</label>
                <input type="text" id="meta_keywords" name="meta_keywords" class="form-control" value="<?= old('meta_keywords', $settings['meta_keywords'] ?? '') ?>">
            </div>

            <div class="col-md-6">
                <label for="og_title" class="form-label small fw-semibold">Open Graph Title</label>
                <input type="text" id="og_title" name="og_title" class="form-control" value="<?= old('og_title', $settings['og_title'] ?? '') ?>">
            </div>

            <div class="col-md-6">
                <label for="canonical_base_url" class="form-label small fw-semibold">Canonical Base URL (e.g. https://yourdomain.com)</label>
                <input type="url" id="canonical_base_url" name="canonical_base_url" class="form-control <?= !empty($errors['canonical_base_url']) ? 'is-invalid' : '' ?>" value="<?= old('canonical_base_url', $settings['canonical_base_url'] ?? '') ?>" placeholder="Leave blank to auto-detect request host">
                <?php if (!empty($errors['canonical_base_url'])): ?><div class="invalid-feedback"><?= e($errors['canonical_base_url']) ?></div><?php endif; ?>
            </div>

            <div class="col-12">
                <label for="og_description" class="form-label small fw-semibold">Open Graph Description</label>
                <textarea id="og_description" name="og_description" rows="2" class="form-control"><?= old('og_description', $settings['og_description'] ?? '') ?></textarea>
            </div>

            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="robots_index" name="robots_index" value="1" <?= ($settings['robots_index'] ?? '1') === '1' ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="robots_index">Allow search engines to index public portfolio (<code>robots.txt</code> &amp; meta robots)</label>
                </div>
            </div>

            <div class="col-12 pt-3 border-top border-secondary-subtle d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary-brand px-4">Save SEO Settings</button>
                <a href="/sitemap.xml" target="_blank" class="btn btn-outline-brand">Preview Sitemap.xml</a>
                <a href="/robots.txt" target="_blank" class="btn btn-outline-brand">Preview Robots.txt</a>
            </div>
        </div>
    </form>
</div>
