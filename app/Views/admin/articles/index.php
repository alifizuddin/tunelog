<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>ALL ARTICLES</h1>
            <p>Manage your published articles and drafts.</p>
        </div>

        <a href="<?= base_url('admin/articles/create') ?>" class="admin-primary-btn">
            + ADD ARTICLE
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="admin-success-message">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="admin-error-message">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <form method="get" action="<?= base_url('admin/articles') ?>" class="admin-filter-bar">
        <input
            type="text"
            name="q"
            class="admin-filter-input"
            placeholder="Search title or category..."
            value="<?= esc($search ?? '') ?>"
        >
        <select name="status" class="admin-filter-select">
            <option value="">ALL STATUSES</option>
            <option value="published" <?= ($status ?? '') === 'published' ? 'selected' : '' ?>>PUBLISHED</option>
            <option value="draft" <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>DRAFT</option>
        </select>
        <button type="submit" class="admin-primary-btn admin-filter-btn">SEARCH</button>
        <?php if (($search ?? '') !== '' || ($status ?? '') !== ''): ?>
            <a href="<?= base_url('admin/articles') ?>" class="admin-secondary-btn admin-filter-clear">CLEAR</a>
        <?php endif; ?>
    </form>

    <?php if (!empty($articles)): ?>

    <form action="<?= base_url('admin/articles/bulk-action') ?>" method="POST"
          onsubmit="return confirmBulkAction(this, 'article');">
        <?= csrf_field() ?>

        <div class="bulk-action-bar">
            <label class="bulk-select-all">
                <input type="checkbox" id="select-all-articles"> SELECT ALL
            </label>
            <select name="action">
                <option value="">BULK ACTION</option>
                <option value="delete">DELETE SELECTED</option>
                <option value="publish">PUBLISH SELECTED</option>
                <option value="draft">SET TO DRAFT</option>
            </select>
            <button type="submit" class="admin-primary-btn bulk-apply-btn">APPLY</button>
        </div>

    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th class="bulk-col"><input type="checkbox" id="select-all-articles-th"></th>
                    <th>TITLE</th>
                    <th>CATEGORY</th>
                    <th>STATUS</th>
                    <th>CREATED</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($articles as $article): ?>
                    <tr>
                        <td class="bulk-col">
                            <input type="checkbox" name="ids[]" value="<?= $article['id'] ?>">
                        </td>
                        <td>
                            <strong><?= esc($article['title']) ?></strong>
                        </td>

                        <td>
                            <?= esc($article['category'] ?? 'Uncategorised') ?>
                        </td>

                        <td>
                            <span class="status-badge status-<?= esc($article['status']) ?>">
                                <?= strtoupper(esc($article['status'])) ?>
                            </span>
                        </td>

                        <td>
                            <?= date('d M Y', strtotime($article['created_at'])) ?>
                        </td>

                        <td>
                            <div class="table-actions">
                                <a href="<?= base_url('admin/articles/edit/' . $article['id']) ?>" class="table-action-edit">
                                    EDIT
                                </a>
                                <form action="<?= base_url('admin/articles/delete/' . $article['id']) ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this article?');" style="display:inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="table-action-delete">
                                        DELETE
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    </form>

    <div class="admin-record-count">
        <?= esc((string) ($total ?? count($articles))) ?> article(s) found
    </div>

    <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
        <div class="admin-pagination">
            <?= $pager->links('default', 'default_full') ?>
        </div>
    <?php endif; ?>

    <?php else: ?>

        <div class="admin-empty-state">
            <h2><?= (($search ?? '') !== '' || ($status ?? '') !== '') ? 'NO MATCHING ARTICLES.' : 'NO ARTICLES YET.' ?></h2>
            <p><?= (($search ?? '') !== '' || ($status ?? '') !== '') ? 'Try a different search or filter.' : 'Start writing your first article.' ?></p>
        </div>

    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const thCb = document.getElementById('select-all-articles-th');
    const barCb = document.getElementById('select-all-articles');
    const rowCbs = document.querySelectorAll('input[name="ids[]"]');

    const setChecked = (checked) => {
        rowCbs.forEach(cb => cb.checked = checked);
        if (thCb) thCb.checked = checked;
        if (barCb) barCb.checked = checked;
    };

    if (thCb) {
        thCb.addEventListener('change', () => {
            setChecked(thCb.checked);
        });
    }

    if (barCb) {
        barCb.addEventListener('change', () => {
            setChecked(barCb.checked);
        });
    }

    rowCbs.forEach(cb => {
        cb.addEventListener('change', () => {
            const checked = [...rowCbs].length > 0 && [...rowCbs].every(c => c.checked);

            if (thCb) thCb.checked = checked;
            if (barCb) barCb.checked = checked;
        });
    });
});

function confirmBulkAction(form, type) {
    const checked = form.querySelectorAll('input[name="ids[]"]:checked');
    if (checked.length === 0) {
        alert('Please select at least one ' + type + '.');
        return false;
    }
    return confirm('Perform this bulk action on ' + checked.length + ' ' + type + '(s)?');
}
</script>

<?= $this->endSection() ?>
