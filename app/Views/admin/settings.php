<div class="admin-card p-4">
    <div class="mb-4 pb-3 border-bottom border-secondary-subtle">
        <h2 class="h5 fw-bold mb-1">Website Settings</h2>
        <p class="small text-muted-custom mb-0">Configure site branding, default color theme, contact form availability, and section visibility.</p>
    </div>

    <form method="POST" action="/admin/settings" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="site_brand_name" class="form-label small fw-semibold">Brand Name <span class="text-danger">*</span></label>
                <input type="text" id="site_brand_name" name="site_brand_name" class="form-control <?= !empty($errors['site_brand_name']) ? 'is-invalid' : '' ?>" value="<?= old('site_brand_name', $settings['site_brand_name'] ?? 'Prasana Kumar A') ?>" required>
                <?php if (!empty($errors['site_brand_name'])): ?><div class="invalid-feedback"><?= e($errors['site_brand_name']) ?></div><?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="default_theme" class="form-label small fw-semibold">Default Public Theme</label>
                <?php $themeVal = old('default_theme', $settings['default_theme'] ?? 'dark'); ?>
                <select id="default_theme" name="default_theme" class="form-select">
                    <option value="dark" <?= $themeVal === 'dark' ? 'selected' : '' ?>>Dark Theme (Midnight Navy)</option>
                    <option value="light" <?= $themeVal === 'light' ? 'selected' : '' ?>>Light Theme (Off-White &amp; Blue)</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="site_tagline" class="form-label small fw-semibold">Tagline</label>
                <input type="text" id="site_tagline" name="site_tagline" class="form-control" value="<?= old('site_tagline', $settings['site_tagline'] ?? '') ?>">
            </div>

            <div class="col-md-6">
                <label for="footer_text" class="form-label small fw-semibold">Footer Text</label>
                <input type="text" id="footer_text" name="footer_text" class="form-control" value="<?= old('footer_text', $settings['footer_text'] ?? '') ?>">
            </div>

            <div class="col-12">
                <label for="contact_intro" class="form-label small fw-semibold">Contact Section Introduction</label>
                <textarea id="contact_intro" name="contact_intro" rows="2" class="form-control"><?= old('contact_intro', $settings['contact_intro'] ?? '') ?></textarea>
            </div>

            <div class="col-md-6">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="contact_enabled" name="contact_enabled" value="1" <?= ($settings['contact_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="contact_enabled">Enable Public Contact Form</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="show_certifications_section" name="show_certifications_section" value="1" <?= ($settings['show_certifications_section'] ?? '1') === '1' ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="show_certifications_section">Show Certifications Section on Portfolio</label>
                </div>
            </div>

            <div class="col-12 pt-3 border-top border-secondary-subtle">
                <button type="submit" class="btn btn-primary-brand px-4">Save Settings</button>
            </div>
        </div>
    </form>
</div>
