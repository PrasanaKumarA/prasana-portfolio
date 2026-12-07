<div class="auth-card p-4 p-md-5">
    <div class="text-center mb-4">
        <div class="admin-monogram mx-auto mb-3" style="width: 44px; height: 44px; font-size: 1rem;">PK</div>
        <span class="badge text-bg-warning px-3 py-1 mb-2">One-Time Setup</span>
        <h1 class="h4 fw-bold mb-1">Create Initial Administrator</h1>
        <p class="small text-muted-custom mb-0">This screen locks permanently once the first admin account is created.</p>
    </div>

    <?= \App\Core\View::partial('flash', ['flashes' => $flashes ?? []]) ?>

    <form method="POST" action="/admin/setup" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="setup_token" class="form-label small fw-semibold">Server Setup Token <span class="text-danger">*</span></label>
            <input type="password" id="setup_token" name="setup_token" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" class="form-control <?= !empty($errors['name']) ? 'is-invalid' : '' ?>" value="<?= old('name', 'Prasana Kumar A') ?>" required>
            <?php if (!empty($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="username" class="form-label small fw-semibold">Username <span class="text-danger">*</span></label>
            <input type="text" id="username" name="username" class="form-control <?= !empty($errors['username']) ? 'is-invalid' : '' ?>" value="<?= old('username') ?>" required>
            <?php if (!empty($errors['username'])): ?><div class="invalid-feedback"><?= e($errors['username']) ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
            <input type="email" id="email" name="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>" value="<?= old('email') ?>" required>
            <?php if (!empty($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">Strong Password (min 10 chars, upper/lower/number) <span class="text-danger">*</span></label>
            <input type="password" id="password" name="password" class="form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>" required>
            <?php if (!empty($errors['password'])): ?><div class="invalid-feedback"><?= e($errors['password']) ?></div><?php endif; ?>
        </div>

        <div class="mb-4">
            <label for="confirm_password" class="form-label small fw-semibold">Confirm Password <span class="text-danger">*</span></label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control <?= !empty($errors['confirm_password']) ? 'is-invalid' : '' ?>" required>
            <?php if (!empty($errors['confirm_password'])): ?><div class="invalid-feedback"><?= e($errors['confirm_password']) ?></div><?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary-brand w-100 py-2">Create Administrator Account</button>
    </form>
</div>
