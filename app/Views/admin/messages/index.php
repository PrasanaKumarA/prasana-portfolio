<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h5 fw-bold mb-0">Contact Messages</h2>
        <div class="small text-muted-custom">Review, filter, mark read/unread, and manage contact form submissions.</div>
    </div>
</div>

<div class="admin-card p-3 mb-3">
    <form method="GET" action="/admin/messages" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="search" class="form-label small mb-1">Search</label>
            <input type="text" id="search" name="search" class="form-control form-control-sm" value="<?= e($filters['search']) ?>" placeholder="Sender, email, subject, or message...">
        </div>
        <div class="col-md-3">
            <label for="status" class="form-label small mb-1">Status</label>
            <select id="status" name="status" class="form-select form-select-sm">
                <option value="">All Messages</option>
                <option value="unread" <?= $filters['status'] === 'unread' ? 'selected' : '' ?>>Unread</option>
                <option value="read" <?= $filters['status'] === 'read' ? 'selected' : '' ?>>Read</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="sort" class="form-label small mb-1">Sort By</label>
            <select id="sort" name="sort" class="form-select form-select-sm">
                <option value="created_at" <?= $filters['sort'] === 'created_at' ? 'selected' : '' ?>>Received Date</option>
                <option value="sender_name" <?= $filters['sort'] === 'sender_name' ? 'selected' : '' ?>>Sender</option>
                <option value="status" <?= $filters['sort'] === 'status' ? 'selected' : '' ?>>Status</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-sm btn-outline-brand">Filter</button>
        </div>
    </form>
</div>

<div class="admin-card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Sender</th>
                    <th>Subject</th>
                    <th>Received</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr><td colspan="5" class="text-center text-muted-custom py-4">No messages in inbox.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                    <tr class="<?= (int) $item['is_read'] === 0 ? 'fw-semibold' : '' ?>">
                        <td>
                            <?= (int) $item['is_read'] === 0
                                ? '<span class="badge text-bg-warning">Unread</span>'
                                : '<span class="badge text-bg-secondary">Read</span>' ?>
                        </td>
                        <td>
                            <div><?= e($item['sender_name']) ?></div>
                            <div class="small text-muted-custom"><?= e($item['sender_email']) ?></div>
                        </td>
                        <td>
                            <a href="/admin/messages/<?= (int) $item['id'] ?>" class="text-decoration-none"><?= e($item['subject']) ?></a>
                        </td>
                        <td class="small text-muted-custom text-nowrap"><?= e(format_date($item['created_at'], 'M d, Y H:i')) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="/admin/messages/<?= (int) $item['id'] ?>" class="btn btn-sm btn-outline-brand">Open</a>
                            <?php if ((int) $item['is_read'] === 0): ?>
                                <form method="POST" action="/admin/messages/<?= (int) $item['id'] ?>/read" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-success">Mark Read</button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="/admin/messages/<?= (int) $item['id'] ?>/unread" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Mark Unread</button>
                                </form>
                            <?php endif; ?>
                            <form method="POST" action="/admin/messages/<?= (int) $item['id'] ?>/delete" class="d-inline" data-confirm="Delete this message permanently?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= \App\Core\View::partial('pagination', ['pagination' => $pagination, 'basePath' => '/admin/messages', 'query' => $filters]) ?>
</div>
