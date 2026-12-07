<div class="admin-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3 border-bottom border-secondary-subtle">
        <div>
            <h2 class="h5 fw-bold mb-1"><?= e($item['subject']) ?></h2>
            <div class="small text-muted-custom">
                From <strong><?= e($item['sender_name']) ?></strong> &lt;<a href="mailto:<?= e($item['sender_email']) ?>"><?= e($item['sender_email']) ?></a>&gt;
                · Received <?= e(format_date($item['created_at'], 'M d, Y H:i')) ?>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="/admin/messages" class="btn btn-sm btn-outline-brand">Back to Inbox</a>
            <?php if ((int) $item['is_read'] === 1): ?>
                <form method="POST" action="/admin/messages/<?= (int) $item['id'] ?>/unread" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-warning">Mark Unread</button>
                </form>
            <?php endif; ?>
            <form method="POST" action="/admin/messages/<?= (int) $item['id'] ?>/delete" class="d-inline" data-confirm="Delete this message?">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>
    </div>

    <div class="p-4 rounded border border-secondary-subtle mb-3" style="white-space: pre-wrap; background: var(--bg-canvas-alt);"><?= e($item['message_body']) ?></div>

    <div class="small text-muted-custom font-mono-code">
        IP Address: <?= e($item['ip_address'] ?? 'N/A') ?>
    </div>
</div>
