<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="admin-stat-card h-100">
            <div class="small text-secondary">Projects</div>
            <div class="fs-3 fw-bold text-primary"><?= (int) $stats['projects'] ?></div>
            <a href="/admin/projects" class="small text-decoration-none">Manage &rarr;</a>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="admin-stat-card h-100">
            <div class="small text-secondary">Skills</div>
            <div class="fs-3 fw-bold text-info"><?= (int) $stats['skills'] ?></div>
            <a href="/admin/skills" class="small text-decoration-none">Manage &rarr;</a>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="admin-stat-card h-100">
            <div class="small text-secondary">Experience</div>
            <div class="fs-3 fw-bold"><?= (int) $stats['experiences'] ?></div>
            <a href="/admin/experience" class="small text-decoration-none">Manage &rarr;</a>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="admin-stat-card h-100">
            <div class="small text-secondary">Total Messages</div>
            <div class="fs-3 fw-bold"><?= (int) $stats['messages_total'] ?></div>
            <a href="/admin/messages" class="small text-decoration-none">Inbox &rarr;</a>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="admin-stat-card h-100">
            <div class="small text-secondary">Unread Messages</div>
            <div class="fs-3 fw-bold text-warning"><?= (int) $stats['messages_unread'] ?></div>
            <a href="/admin/messages?status=unread" class="small text-decoration-none">Review &rarr;</a>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="admin-stat-card h-100">
            <div class="small text-secondary">Certifications</div>
            <div class="fs-3 fw-bold"><?= (int) $stats['certifications'] ?></div>
            <a href="/admin/certifications" class="small text-decoration-none">Manage &rarr;</a>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="admin-card p-3 p-md-4 mb-4">
    <h2 class="h6 fw-bold mb-3">Quick Actions</h2>
    <div class="d-flex flex-wrap gap-2">
        <a href="/admin/projects/create" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle me-1"></i> New Project</a>
        <a href="/admin/skills/create" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-circle me-1"></i> Add Skill</a>
        <a href="/admin/experience/create" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-circle me-1"></i> Add Experience</a>
        <a href="/admin/certifications/create" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-circle me-1"></i> Add Certification</a>
        <a href="/admin/resume" class="btn btn-sm btn-outline-info"><i class="bi bi-file-earmark-pdf me-1"></i> Upload Resume</a>
        <a href="/admin/profile" class="btn btn-sm btn-outline-secondary"><i class="bi bi-person me-1"></i> Edit Profile</a>
        <a href="/admin/seo" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search me-1"></i> SEO Settings</a>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Contact Messages -->
    <div class="col-lg-6">
        <div class="admin-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Recent Messages</h2>
                <a href="/admin/messages" class="small text-decoration-none">View All</a>
            </div>
            <?php if (!empty($recentMessages)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($recentMessages as $msg): ?>
                        <a href="/admin/messages/<?= (int) $msg['id'] ?>" class="list-group-item list-group-item-action bg-transparent border-secondary-subtle px-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="small"><?= e($msg['sender_name']) ?></strong>
                                <?php if ((int) $msg['is_read'] === 0): ?>
                                    <span class="badge text-bg-warning">Unread</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Read</span>
                                <?php endif; ?>
                            </div>
                            <div class="small text-info"><?= e($msg['subject']) ?></div>
                            <div class="small text-secondary"><?= e(format_date($msg['created_at'], 'M d, Y H:i')) ?></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="small text-secondary mb-0">No contact messages received yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Latest Audit Activity -->
    <div class="col-lg-6">
        <div class="admin-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Latest Admin Updates &amp; Security Log</h2>
                <span class="badge text-bg-secondary">Audit Trail</span>
            </div>
            <?php if (!empty($auditLogs)): ?>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Details</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($auditLogs as $log): ?>
                                <tr>
                                    <td><span class="badge text-bg-primary bg-opacity-75"><?= e($log['action']) ?></span></td>
                                    <td class="small"><?= e($log['details'] ?? $log['entity_type']) ?></td>
                                    <td class="small text-secondary text-nowrap"><?= e(format_date($log['created_at'], 'M d, H:i')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="small text-secondary mb-0">No admin activity recorded yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
