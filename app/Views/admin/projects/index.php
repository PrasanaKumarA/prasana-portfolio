<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h5 fw-bold mb-0">Projects Management</h2>
    <a href="/admin/projects/create" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Create Project</a>
</div>

<div class="admin-card p-3 mb-3">
    <form method="GET" action="/admin/projects" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="search" class="form-label small mb-1">Search</label>
            <input type="text" id="search" name="search" class="form-control form-control-sm" value="<?= e($filters['search']) ?>" placeholder="Title, stack, or summary...">
        </div>
        <div class="col-md-3">
            <label for="category" class="form-label small mb-1">Category</label>
            <select id="category" name="category" class="form-select form-select-sm">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (string) $cat['id'] === $filters['category'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label for="status" class="form-label small mb-1">Status</label>
            <select id="status" name="status" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="completed" <?= $filters['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                <option value="in_progress" <?= $filters['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                <option value="planned" <?= $filters['status'] === 'planned' ? 'selected' : '' ?>>Planned</option>
                <option value="featured" <?= $filters['status'] === 'featured' ? 'selected' : '' ?>>Featured</option>
                <option value="visible" <?= $filters['status'] === 'visible' ? 'selected' : '' ?>>Visible</option>
                <option value="hidden" <?= $filters['status'] === 'hidden' ? 'selected' : '' ?>>Hidden</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="sort" class="form-label small mb-1">Sort By</label>
            <select id="sort" name="sort" class="form-select form-select-sm">
                <option value="order" <?= $filters['sort'] === 'order' ? 'selected' : '' ?>>Order</option>
                <option value="title" <?= $filters['sort'] === 'title' ? 'selected' : '' ?>>Title</option>
                <option value="status" <?= $filters['sort'] === 'status' ? 'selected' : '' ?>>Status</option>
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-sm btn-outline-primary">Apply</button>
        </div>
    </form>
</div>

<div class="admin-card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Project</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Visibility</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr><td colspan="6" class="text-center text-secondary py-4">No projects found.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= (int) $item['display_order'] ?></td>
                        <td>
                            <div class="fw-bold"><?= e($item['title']) ?></div>
                            <div class="small text-secondary"><?= e($item['tech_stack']) ?></div>
                        </td>
                        <td><?= e($item['category_name']) ?></td>
                        <td>
                            <span class="badge text-bg-secondary"><?= e($item['status']) ?></span>
                            <?php if ((int) $item['is_featured'] === 1): ?>
                                <span class="badge text-bg-info">Featured</span>
                            <?php endif; ?>
                        </td>
                        <td><?= (int) $item['is_visible'] === 1 ? '<span class="badge text-bg-success">Visible</span>' : '<span class="badge text-bg-secondary">Hidden</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="/projects/<?= e(rawurlencode((string) $item['slug'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="/admin/projects/<?= (int) $item['id'] ?>/edit" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="/admin/projects/<?= (int) $item['id'] ?>/delete" class="d-inline" data-confirm="Delete project '<?= e($item['title']) ?>'?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= \App\Core\View::partial('pagination', ['pagination' => $pagination, 'basePath' => '/admin/projects', 'query' => $filters]) ?>
</div>
