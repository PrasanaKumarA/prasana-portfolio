<div class="admin-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-3 border-bottom border-secondary-subtle">
        <div>
            <h2 class="h5 fw-bold mb-1">Profile Management</h2>
            <p class="small text-muted-custom mb-0">Controls your hero identity, public email, availability badge, and portrait photo.</p>
        </div>
        <a href="/admin/resume" class="btn btn-sm btn-outline-brand"><i class="bi bi-file-earmark-pdf me-1"></i> Manage Resume PDF</a>
    </div>

    <form method="POST" action="/admin/profile" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="full_name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" id="full_name" name="full_name" class="form-control <?= !empty($errors['full_name']) ? 'is-invalid' : '' ?>" value="<?= old('full_name', $profile['full_name'] ?? '') ?>" required>
                        <?php if (!empty($errors['full_name'])): ?><div class="invalid-feedback"><?= e($errors['full_name']) ?></div><?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="headline" class="form-label small fw-semibold">Professional Headline <span class="text-danger">*</span></label>
                        <input type="text" id="headline" name="headline" class="form-control <?= !empty($errors['headline']) ? 'is-invalid' : '' ?>" value="<?= old('headline', $profile['headline'] ?? '') ?>" required>
                        <?php if (!empty($errors['headline'])): ?><div class="invalid-feedback"><?= e($errors['headline']) ?></div><?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label small fw-semibold">Public Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>" value="<?= old('email', $profile['email'] ?? '') ?>" required>
                        <?php if (!empty($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="location" class="form-label small fw-semibold">Location</label>
                        <input type="text" id="location" name="location" class="form-control" value="<?= old('location', $profile['location'] ?? '') ?>">
                    </div>

                    <div class="col-md-8">
                        <label for="availability_status" class="form-label small fw-semibold">Availability Badge Text</label>
                        <input type="text" id="availability_status" name="availability_status" class="form-control" value="<?= old('availability_status', $profile['availability_status'] ?? '') ?>">
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="is_available" name="is_available" value="1" <?= (int) ($profile['is_available'] ?? 1) === 1 ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="is_available">Available for roles</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="short_bio" class="form-label small fw-semibold">Short Biography (Hero Introduction) <span class="text-danger">*</span></label>
                        <textarea id="short_bio" name="short_bio" rows="3" class="form-control <?= !empty($errors['short_bio']) ? 'is-invalid' : '' ?>" required><?= old('short_bio', $profile['short_bio'] ?? '') ?></textarea>
                        <?php if (!empty($errors['short_bio'])): ?><div class="invalid-feedback"><?= e($errors['short_bio']) ?></div><?php endif; ?>
                    </div>

                    <div class="col-12">
                        <label for="full_bio" class="form-label small fw-semibold">Full Biography <span class="text-danger">*</span></label>
                        <textarea id="full_bio" name="full_bio" rows="5" class="form-control <?= !empty($errors['full_bio']) ? 'is-invalid' : '' ?>" required><?= old('full_bio', $profile['full_bio'] ?? '') ?></textarea>
                        <?php if (!empty($errors['full_bio'])): ?><div class="invalid-feedback"><?= e($errors['full_bio']) ?></div><?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="p-3 rounded-3 border border-secondary-subtle">
                    <div class="small fw-semibold mb-2">Profile Portrait</div>
                    <?php $currentImg = upload_url($profile['profile_image'] ?? null) ?? asset_url('images/default-avatar.svg'); ?>
                    <div class="mb-3 text-center">
                        <img id="profilePreviewImg" src="<?= e($currentImg) ?>" alt="Current profile portrait" class="rounded-3 border object-fit-cover w-100" style="max-height: 240px;">
                    </div>
                    <label for="profile_image" class="form-label small text-muted-custom">Upload JPG, PNG, or WEBP (max 5 MB)</label>
                    <input type="file" id="profile_image" name="profile_image" class="form-control form-control-sm <?= !empty($errors['profile_image']) ? 'is-invalid' : '' ?>" accept=".jpg,.jpeg,.png,.webp" data-preview-target="profilePreviewImg">
                    <?php if (!empty($errors['profile_image'])): ?><div class="invalid-feedback"><?= e($errors['profile_image']) ?></div><?php endif; ?>
                    <?php if (!empty($profile['profile_image'])): ?>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="remove_profile_image" name="remove_profile_image" value="1">
                            <label class="form-check-label small" for="remove_profile_image">Remove uploaded photo</label>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-12 pt-2 border-top border-secondary-subtle">
                <button type="submit" class="btn btn-primary-brand px-4">Save Profile</button>
            </div>
        </div>
    </form>
</div>
