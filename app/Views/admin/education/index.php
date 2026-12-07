<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h5 fw-bold mb-0">Education Management</h2>
        <div class="small text-muted-custom">Maintain academic qualifications, institutions, years, and scores.</div>
    </div>
    <a href="/admin/education/create" class="btn btn-sm btn-primary-brand"><i class="bi bi-plus-lg me-1"></i> Add Education</a>
</div>

<div class="admin-card p-3 mb-3">
    <form method="GET" action="/admin/education" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="search" class="form-label small mb-1">Search</label>
            <input type="text" id="search" name="search" class="form-control form-control-sm" value="<?= e($filters['search']) ?>" placeholder="Degree, institution, or location...">
        </div>
        <div class="col-md-3">
            <label for="status" class="form-label small mb-1">Visibility</label>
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
                <option value="year" <?= $filters['sort'] === 'year' ? 'selected' : '' ?>>Year</option>
                <option value="qualification" <?= $filters['sort'] === 'qualification' ? 'selected' : '' ?>>Qualification</option>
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
                    <th>Qualification</th>
                    <th>Institution</th>
                    <th>Year / Score</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr><td colspan="6" class="text-center text-muted-custom py-4">No education records found.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="font-mono-code small"><?= (int) $item['display_order'] ?></td>
                        <td><strong><?= e($item['qualification']) ?></strong></td>
                        <td><?= e($item['institution']) ?><?= !empty($item['location']) ? ' · ' . e($item['location']) : '' ?></td>
                        <td class="small font-mono-code"><?= e((string) ($item['end_year'] ?? '')) ?> <?= !empty($item['score_value']) ? '(' . e($item['score_value']) . ')' : '' ?></td>
                        <td><?= (int) $item['is_visible'] === 1 ? '<span class="badge text-bg-success">Visible</span>' : '<span class="badge text-bg-secondary">Hidden</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="/admin/education/<?= (int) $item['id'] ?>/edit" class="btn btn-sm btn-outline-brand">Edit</a>
                            <form method="POST" action="/admin/education/<?= (int) $item['id'] ?>/delete" class="d-inline" data-confirm="Delete education record?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= \App\Core\View::partial('pagination', ['pagination' => $pagination, 'basePath' => '/admin/education', 'query' => $filters]) ?>
</div>
