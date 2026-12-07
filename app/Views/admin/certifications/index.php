<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h5 fw-bold mb-0">Certifications Management</h2>
        <div class="small text-muted-custom">Publish verified certifications, verification links, and certificate PDFs/images.</div>
    </div>
    <a href="/admin/certifications/create" class="btn btn-sm btn-primary-brand"><i class="bi bi-plus-lg me-1"></i> Add Certification</a>
</div>

<div class="admin-card p-3 mb-3">
    <form method="GET" action="/admin/certifications" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="search" class="form-label small mb-1">Search</label>
            <input type="text" id="search" name="search" class="form-control form-control-sm" value="<?= e($filters['search']) ?>" placeholder="Name, issuer, or credential ID...">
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
                <option value="name" <?= $filters['sort'] === 'name' ? 'selected' : '' ?>>Name</option>
                <option value="issue_date" <?= $filters['sort'] === 'issue_date' ? 'selected' : '' ?>>Issue Date</option>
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
                    <th>Certification</th>
                    <th>Issuer</th>
                    <th>Verification</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr><td colspan="6" class="text-center text-muted-custom py-4">No certifications recorded yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="font-mono-code small"><?= (int) $item['display_order'] ?></td>
                        <td>
                            <strong><?= e($item['name']) ?></strong>
                            <?php if (!empty($item['issue_date'])): ?>
                                <div class="small text-muted-custom">Issued <?= e(format_date($item['issue_date'], 'M Y')) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($item['issuing_organization']) ?></td>
                        <td class="small">
                            <?php if (!empty($item['verification_url'])): ?>
                                <a href="<?= e($item['verification_url']) ?>" target="_blank" rel="noopener noreferrer">Verify &nearr;</a>
                            <?php endif; ?>
                            <?php if (!empty($item['certificate_file'])): ?>
                                <a href="<?= e(upload_url($item['certificate_file']) ?? '#') ?>" target="_blank" class="ms-2">File &nearr;</a>
                            <?php endif; ?>
                        </td>
                        <td><?= (int) $item['is_visible'] === 1 ? '<span class="badge text-bg-success">Visible</span>' : '<span class="badge text-bg-secondary">Hidden</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="/admin/certifications/<?= (int) $item['id'] ?>/edit" class="btn btn-sm btn-outline-brand">Edit</a>
                            <form method="POST" action="/admin/certifications/<?= (int) $item['id'] ?>/delete" class="d-inline" data-confirm="Delete certification '<?= e($item['name']) ?>'?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= \App\Core\View::partial('pagination', ['pagination' => $pagination, 'basePath' => '/admin/certifications', 'query' => $filters]) ?>
</div>
