<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h5 fw-bold mb-0">Social Links Management</h2>
        <div class="small text-muted-custom">Manage GitHub, LinkedIn, YouTube, email, and other profile links.</div>
    </div>
    <a href="/admin/social-links/create" class="btn btn-sm btn-primary-brand"><i class="bi bi-plus-lg me-1"></i> Add Link</a>
</div>

<div class="admin-card p-3 mb-3">
    <form method="GET" action="/admin/social-links" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="search" class="form-label small mb-1">Search</label>
            <input type="text" id="search" name="search" class="form-control form-control-sm" value="<?= e($filters['search']) ?>" placeholder="Platform, label, or URL...">
        </div>
        <div class="col-md-3">
            <label for="status" class="form-label small mb-1">Status</label>
            <select id="status" name="status" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="visible" <?= $filters['status'] === 'visible' ? 'selected' : '' ?>>Visible</option>
                <option value="hidden" <?= $filters['status'] === 'hidden' ? 'selected' : '' ?>>Hidden</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="sort" class="form-label small mb-1">Sort By</label>
            <select id="sort" name="sort" class="form-select form-select-sm">
                <option value="order" <?= $filters['sort'] === 'order' ? 'selected' : '' ?>>Order</option>
                <option value="platform" <?= $filters['sort'] === 'platform' ? 'selected' : '' ?>>Platform</option>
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
                    <th>Order</th>
                    <th>Platform</th>
                    <th>URL</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr><td colspan="5" class="text-center text-muted-custom py-4">No social links configured.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="font-mono-code small"><?= (int) $item['display_order'] ?></td>
                        <td><i class="bi <?= e($item['icon']) ?> me-2 text-primary"></i><strong><?= e($item['label']) ?></strong> <span class="small text-muted-custom">(<?= e($item['platform']) ?>)</span></td>
                        <td class="small text-truncate" style="max-width: 280px;"><?= e($item['url']) ?></td>
                        <td><?= (int) $item['is_visible'] === 1 ? '<span class="badge text-bg-success">Visible</span>' : '<span class="badge text-bg-secondary">Hidden</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="/admin/social-links/<?= (int) $item['id'] ?>/edit" class="btn btn-sm btn-outline-brand">Edit</a>
                            <form method="POST" action="/admin/social-links/<?= (int) $item['id'] ?>/delete" class="d-inline" data-confirm="Delete social link '<?= e($item['label']) ?>'?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= \App\Core\View::partial('pagination', ['pagination' => $pagination, 'basePath' => '/admin/social-links', 'query' => $filters]) ?>
</div>
