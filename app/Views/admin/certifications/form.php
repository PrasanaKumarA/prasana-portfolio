<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary-subtle">
        <h2 class="h5 fw-bold mb-0"><?= $item ? 'Edit Certification' : 'Add Certification' ?></h2>
        <a href="/admin/certifications" class="btn btn-sm btn-outline-brand">Back</a>
    </div>

    <form method="POST" action="<?= e($action) ?>" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label small fw-semibold">Certification Name <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control <?= !empty($errors['name']) ? 'is-invalid' : '' ?>" value="<?= old('name', $item['name'] ?? '') ?>" required>
                <?php if (!empty($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label for="issuing_organization" class="form-label small fw-semibold">Issuing Organization <span class="text-danger">*</span></label>
                <input type="text" id="issuing_organization" name="issuing_organization" class="form-control <?= !empty($errors['issuing_organization']) ? 'is-invalid' : '' ?>" value="<?= old('issuing_organization', $item['issuing_organization'] ?? '') ?>" required>
                <?php if (!empty($errors['issuing_organization'])): ?><div class="invalid-feedback"><?= e($errors['issuing_organization']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-4">
                <label for="issue_date" class="form-label small fw-semibold">Issue Date</label>
                <input type="date" id="issue_date" name="issue_date" class="form-control" value="<?= old('issue_date', $item['issue_date'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label for="expiryDateInput" class="form-label small fw-semibold">Expiry Date</label>
                <input type="date" id="expiryDateInput" name="expiry_date" class="form-control" value="<?= old('expiry_date', $item['expiry_date'] ?? '') ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="doesNotExpireCheck" name="does_not_expire" value="1" <?= (int) ($item['does_not_expire'] ?? 0) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="doesNotExpireCheck">Does not expire</label>
                </div>
            </div>
            <div class="col-md-6">
                <label for="credential_id" class="form-label small fw-semibold">Credential ID</label>
                <input type="text" id="credential_id" name="credential_id" class="form-control" value="<?= old('credential_id', $item['credential_id'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label for="verification_url" class="form-label small fw-semibold">Verification URL</label>
                <input type="url" id="verification_url" name="verification_url" class="form-control <?= !empty($errors['verification_url']) ? 'is-invalid' : '' ?>" value="<?= old('verification_url', $item['verification_url'] ?? '') ?>">
                <?php if (!empty($errors['verification_url'])): ?><div class="invalid-feedback"><?= e($errors['verification_url']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label for="certificate_file" class="form-label small fw-semibold">Certificate Image or PDF</label>
                <input type="file" id="certificate_file" name="certificate_file" class="form-control <?= !empty($errors['certificate_file']) ? 'is-invalid' : '' ?>" accept=".jpg,.jpeg,.png,.webp,.pdf">
                <?php if (!empty($errors['certificate_file'])): ?><div class="invalid-feedback"><?= e($errors['certificate_file']) ?></div><?php endif; ?>
                <?php if (!empty($item['certificate_file'])): ?>
                    <div class="mt-2 small">
                        <a href="<?= e(upload_url($item['certificate_file']) ?? '#') ?>" target="_blank">Current uploaded file</a>
                        <div class="form-check mt-1">
                            <input class="form-check-input" type="checkbox" id="remove_certificate_file" name="remove_certificate_file" value="1">
                            <label class="form-check-label" for="remove_certificate_file">Remove file</label>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-3">
                <label for="display_order" class="form-label small fw-semibold">Display Order</label>
                <input type="number" id="display_order" name="display_order" class="form-control" value="<?= old('display_order', (string) ($item['display_order'] ?? 0)) ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="1" <?= (int) ($item['is_visible'] ?? 1) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="is_visible">Visible</label>
                </div>
            </div>
            <div class="col-12 pt-3 border-top border-secondary-subtle">
                <button type="submit" class="btn btn-primary-brand px-4"><?= $item ? 'Update Certification' : 'Create Certification' ?></button>
            </div>
        </div>
    </form>
</div>
