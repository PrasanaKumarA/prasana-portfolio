<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h5 fw-bold mb-0">Skills Management</h2>
        <div class="small text-muted-custom">Organize technical skills, categories, featured highlights, and ordering.</div>
    </div>
    <a href="/admin/skills/create" class="btn btn-sm btn-primary-brand"><i class="bi bi-plus-lg me-1"></i> Add Skill</a>
</div>

<div class="admin-card p-3 mb-3">
    <form method="GET" action="/admin/skills" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="search" class="form-label small mb-1">Search</label>
            <input type="text" id="search" name="search" class="form-control form-control-sm" value="<?= e($filters['search']) ?>" placeholder="Skill or category name...">
        </div>
        <div class="col-md-3">
            <label for="category" class="form-label small mb-1">Category</label>
            <select id="category" name="category" class="form-select form-select-sm">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (string) $cat['id'] === $filters['category'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label for="status" class="form-label small mb-1">Filter</label>
            <select id="status" name="status" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                <option value="featured" <?= $filters['status'] === 'featured' ? 'selected' : '' ?>>Featured</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="sort" class="form-label small mb-1">Sort By</label>
            <select id="sort" name="sort" class="form-select form-select-sm">
                <option value="order" <?= $filters['sort'] === 'order' ? 'selected' : '' ?>>Order</option>
                <option value="name" <?= $filters['sort'] === 'name' ? 'selected' : '' ?>>Name</option>
                <option value="category" <?= $filters['sort'] === 'category' ? 'selected' : '' ?>>Category</option>
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-sm btn-outline-brand">Apply</button>
        </div>
    </form>
</div>

<div class="admin-card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Skill</th>
                    <th>Category</th>
                    <th>Featured</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr><td colspan="6" class="text-center text-muted-custom py-4">No skills found.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="font-mono-code small"><?= (int) $item['display_order'] ?></td>
                        <td><i class="bi <?= e($item['icon']) ?> me-2 text-primary"></i><strong><?= e($item['name']) ?></strong></td>
                        <td><?= e($item['category_name']) ?></td>
                        <td><?= (int) $item['is_featured'] === 1 ? '<span class="badge text-bg-primary">Featured</span>' : '<span class="text-muted-custom small">Standard</span>' ?></td>
                        <td><?= (int) $item['is_active'] === 1 ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Inactive</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="/admin/skills/<?= (int) $item['id'] ?>/edit" class="btn btn-sm btn-outline-brand">Edit</a>
                            <form method="POST" action="/admin/skills/<?= (int) $item['id'] ?>/delete" class="d-inline" data-confirm="Delete skill '<?= e($item['name']) ?>'?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= \App\Core\View::partial('pagination', ['pagination' => $pagination, 'basePath' => '/admin/skills', 'query' => $filters]) ?>
</div>
