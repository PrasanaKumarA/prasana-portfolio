<?php
/** @var \App\Helpers\Pagination $pagination */
if (!isset($pagination) || !$pagination->hasPages()) {
    return;
}
$query = $query ?? [];
?>
<nav aria-label="Pagination" class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div class="small text-secondary">
        Showing page <?= $pagination->page ?> of <?= $pagination->totalPages ?> (<?= $pagination->total ?> total)
    </div>
    <ul class="pagination pagination-sm mb-0">
        <li class="page-item <?= $pagination->hasPrev() ? '' : 'disabled' ?>">
            <a class="page-link" href="<?= e($pagination->pageUrl($basePath, $pagination->page - 1, $query)) ?>">Previous</a>
        </li>
        <?php for ($p = 1; $p <= $pagination->totalPages; $p++): ?>
            <li class="page-item <?= $p === $pagination->page ? 'active' : '' ?>">
                <a class="page-link" href="<?= e($pagination->pageUrl($basePath, $p, $query)) ?>"><?= $p ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item <?= $pagination->hasNext() ? '' : 'disabled' ?>">
            <a class="page-link" href="<?= e($pagination->pageUrl($basePath, $pagination->page + 1, $query)) ?>">Next</a>
        </li>
    </ul>
</nav>
