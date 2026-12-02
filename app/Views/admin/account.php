<div class="row g-4">
    <div class="col-lg-6">
        <div class="admin-card p-4 h-100">
            <h2 class="h5 fw-bold mb-3">Administrator Account Details</h2>
            <form method="POST" action="/admin/account/profile" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control <?= !empty($errors['name']) ? 'is-invalid' : '' ?>" value="<?= old('name', $account['name'] ?? '') ?>" required>
                    <?php if (!empty($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" id="username" name="username" class="form-control <?= !empty($errors['username']) ? 'is-invalid' : '' ?>" value="<?= old('username', $account['username'] ?? '') ?>" required>
                    <?php if (!empty($errors['username'])): ?><div class="invalid-feedback"><?= e($errors['username']) ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" id="email" name="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>" value="<?= old('email', $account['email'] ?? '') ?>" required>
                    <?php if (!empty($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary">Update Account Details</button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-card p-4 h-100">
            <h2 class="h5 fw-bold mb-3">Change Password</h2>
            <form method="POST" action="/admin/account/password" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                    <input type="password" id="current_password" name="current_password" class="form-control <?= !empty($errors['current_password']) ? 'is-invalid' : '' ?>" required>
                    <?php if (!empty($errors['current_password'])): ?><div class="invalid-feedback"><?= e($errors['current_password']) ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label">New Password (min 10 chars, upper/lower/number) <span class="text-danger">*</span></label>
                    <input type="password" id="new_password" name="new_password" class="form-control <?= !empty($errors['new_password']) ? 'is-invalid' : '' ?>" required>
                    <?php if (!empty($errors['new_password'])): ?><div class="invalid-feedback"><?= e($errors['new_password']) ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control <?= !empty($errors['confirm_password']) ? 'is-invalid' : '' ?>" required>
                    <?php if (!empty($errors['confirm_password'])): ?><div class="invalid-feedback"><?= e($errors['confirm_password']) ?></div><?php endif; ?>
                </div>
                <button type="submit" class="btn btn-warning">Change Password</button>
            </form>
        </div>
    </div>
</div>
