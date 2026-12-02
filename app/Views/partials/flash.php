<?php if (!empty($flashes) && is_array($flashes)): ?>
    <?php foreach ($flashes as $flash): ?>
        <?php
        $type = in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true)
            ? $flash['type']
            : 'info';
        ?>
        <div class="alert alert-<?= e($type) ?> alert-dismissible fade show" role="alert">
            <?= e((string) ($flash['message'] ?? '')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
