<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h5 fw-bold mb-0">Skill Categories</h2>
        <div class="small text-muted-custom">Group your technical skills into clean domain headings.</div>
    </div>
    <a href="/admin/skill-categories/create" class="btn btn-sm btn-primary-brand"><i class="bi bi-plus-lg me-1"></i> Add Category</a>
</div>

<div class="admin-card p-3 mb-3">
    <form method="GET" action="/admin/skill-categories" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="search" class="form-label small mb-1">Search</label>
            <input type="text" id="search" name="search" class="form-control form-control-sm" value="<?= e($filters['search']) ?>" placeholder="Category name...">
        </div>
        <div class="col-md-3">
            <label for="status" class="form-label small mb-1">Status</label>
            <select id="status" name="status" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="sort" class="form-label small mb-1">Sort By</label>
            <select id="sort" name="sort" class="form-select form-select-sm">
                <option value="order" <?= $filters['sort'] === 'order' ? 'selected' : '' ?>>Order</option>
                <option value="name" <?= $filters['sort'] === 'name' ? 'selected' : '' ?>>Name</option>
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
                    <th>Category</th>
                    <th>Skills</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr><td colspan="5" class="text-center text-muted-custom py-4">No skill categories found.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="font-mono-code small"><?= (int) $item['display_order'] ?></td>
                        <td><i class="bi <?= e($item['icon']) ?> me-2 text-primary"></i><strong><?= e($item['name']) ?></strong></td>
                        <td><?= (int) ($item['skills_count'] ?? 0) ?></td>
                        <td><?= (int) $item['is_active'] === 1 ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Inactive</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="/admin/skill-categories/<?= (int) $item['id'] ?>/edit" class="btn btn-sm btn-outline-brand">Edit</a>
                            <form method="POST" action="/admin/skill-categories/<?= (int) $item['id'] ?>/delete" class="d-inline" data-confirm="Delete category '<?= e($item['name']) ?>'?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= \App\Core\View::partial('pagination', ['pagination' => $pagination, 'basePath' => '/admin/skill-categories', 'query' => $filters]) ?>
</div>
