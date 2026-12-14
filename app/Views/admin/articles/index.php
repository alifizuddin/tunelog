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
        TOTAL ARTICLES: <?= count($articles) ?>
    </div>

    <?php else: ?>

        <div class="admin-empty-state">
            <h2>NO ARTICLES YET.</h2>
            <p>Start writing your first article.</p>
        </div>

    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const thCb = document.getElementById('select-all-articles-th');
    const rowCbs = document.querySelectorAll('input[name="ids[]"]');

    thCb.addEventListener('change', () => {
        rowCbs.forEach(cb => cb.checked = thCb.checked);
    });

    rowCbs.forEach(cb => {
        cb.addEventListener('change', () => {
            thCb.checked = [...rowCbs].every(c => c.checked);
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
