<div class="admin-card p-4">
    <div class="mb-4 pb-3 border-bottom border-secondary-subtle">
        <h2 class="h5 fw-bold mb-1">About Section Management</h2>
        <p class="small text-muted-custom mb-0">Edit your personal introduction, academic overview, technical interests, fellowship journey, and career objectives.</p>
    </div>

    <form method="POST" action="/admin/about" novalidate>
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-12">
                <label for="full_bio" class="form-label small fw-semibold">Personal Professional Introduction <span class="text-danger">*</span></label>
                <textarea id="full_bio" name="full_bio" rows="4" class="form-control <?= !empty($errors['full_bio']) ? 'is-invalid' : '' ?>" required><?= old('full_bio', $profile['full_bio'] ?? '') ?></textarea>
                <?php if (!empty($errors['full_bio'])): ?><div class="invalid-feedback"><?= e($errors['full_bio']) ?></div><?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="about_education" class="form-label small fw-semibold">Education Background <span class="text-danger">*</span></label>
                <textarea id="about_education" name="about_education" rows="4" class="form-control <?= !empty($errors['about_education']) ? 'is-invalid' : '' ?>" required><?= old('about_education', $profile['about_education'] ?? '') ?></textarea>
                <?php if (!empty($errors['about_education'])): ?><div class="invalid-feedback"><?= e($errors['about_education']) ?></div><?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="technical_interests" class="form-label small fw-semibold">Technical Interests <span class="text-danger">*</span></label>
                <textarea id="technical_interests" name="technical_interests" rows="4" class="form-control <?= !empty($errors['technical_interests']) ? 'is-invalid' : '' ?>" required><?= old('technical_interests', $profile['technical_interests'] ?? '') ?></textarea>
                <?php if (!empty($errors['technical_interests'])): ?><div class="invalid-feedback"><?= e($errors['technical_interests']) ?></div><?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="fellowship_journey" class="form-label small fw-semibold">Fellowship Journey <span class="text-danger">*</span></label>
                <textarea id="fellowship_journey" name="fellowship_journey" rows="4" class="form-control <?= !empty($errors['fellowship_journey']) ? 'is-invalid' : '' ?>" required><?= old('fellowship_journey', $profile['fellowship_journey'] ?? '') ?></textarea>
                <?php if (!empty($errors['fellowship_journey'])): ?><div class="invalid-feedback"><?= e($errors['fellowship_journey']) ?></div><?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="career_objectives" class="form-label small fw-semibold">Career Objectives <span class="text-danger">*</span></label>
                <textarea id="career_objectives" name="career_objectives" rows="4" class="form-control <?= !empty($errors['career_objectives']) ? 'is-invalid' : '' ?>" required><?= old('career_objectives', $profile['career_objectives'] ?? '') ?></textarea>
                <?php if (!empty($errors['career_objectives'])): ?><div class="invalid-feedback"><?= e($errors['career_objectives']) ?></div><?php endif; ?>
            </div>

            <div class="col-12 pt-3 border-top border-secondary-subtle">
                <button type="submit" class="btn btn-primary-brand px-4">Update About Content</button>
            </div>
        </div>
    </form>
</div>
