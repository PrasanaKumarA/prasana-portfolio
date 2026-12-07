<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h5 fw-bold mb-0">Experience Management</h2>
        <div class="small text-muted-custom">Maintain roles, fellowships, timelines, and responsibilities.</div>
    </div>
    <a href="/admin/experience/create" class="btn btn-sm btn-primary-brand"><i class="bi bi-plus-lg me-1"></i> Add Experience</a>
</div>

<div class="admin-card p-3 mb-3">
    <form method="GET" action="/admin/experience" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="search" class="form-label small mb-1">Search</label>
            <input type="text" id="search" name="search" class="form-control form-control-sm" value="<?= e($filters['search']) ?>" placeholder="Organization or role...">
        </div>
        <div class="col-md-3">
            <label for="status" class="form-label small mb-1">Status</label>
            <select id="status" name="status" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="visible" <?= $filters['status'] === 'visible' ? 'selected' : '' ?>>Visible</option>
                <option value="hidden" <?= $filters['status'] === 'hidden' ? 'selected' : '' ?>>Hidden</option>
                <option value="current" <?= $filters['status'] === 'current' ? 'selected' : '' ?>>Current</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="sort" class="form-label small mb-1">Sort By</label>
            <select id="sort" name="sort" class="form-select form-select-sm">
                <option value="order" <?= $filters['sort'] === 'order' ? 'selected' : '' ?>>Order</option>
                <option value="start_date" <?= $filters['sort'] === 'start_date' ? 'selected' : '' ?>>Start Date</option>
                <option value="organization" <?= $filters['sort'] === 'organization' ? 'selected' : '' ?>>Organization</option>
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
                    <th>Role &amp; Organization</th>
                    <th>Duration</th>
                    <th>Visible</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr><td colspan="5" class="text-center text-muted-custom py-4">No experience records found.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="font-mono-code small"><?= (int) $item['display_order'] ?></td>
                        <td>
                            <div class="fw-bold"><?= e($item['role']) ?></div>
                            <div class="small text-muted-custom"><?= e($item['organization']) ?></div>
                        </td>
                        <td class="small font-mono-code">
                            <?= e(format_date($item['start_date'], 'M Y')) ?> –
                            <?= !empty($item['end_date']) ? e(format_date($item['end_date'], 'M Y')) : 'Present' ?>
                        </td>
                        <td><?= (int) $item['is_visible'] === 1 ? '<span class="badge text-bg-success">Visible</span>' : '<span class="badge text-bg-secondary">Hidden</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="/admin/experience/<?= (int) $item['id'] ?>/edit" class="btn btn-sm btn-outline-brand">Edit</a>
                            <form method="POST" action="/admin/experience/<?= (int) $item['id'] ?>/delete" class="d-inline" data-confirm="Delete experience at '<?= e($item['organization']) ?>'?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= \App\Core\View::partial('pagination', ['pagination' => $pagination, 'basePath' => '/admin/experience', 'query' => $filters]) ?>
</div>
