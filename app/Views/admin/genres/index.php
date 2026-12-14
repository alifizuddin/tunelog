<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>ALL GENRES</h1>
            <p>Manage genres used across albums.</p>
        </div>

        <a href="<?= base_url('admin/genres/create') ?>" class="admin-primary-btn">
            + ADD GENRE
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

    <form method="get" action="<?= base_url('admin/genres') ?>" class="admin-filter-bar">
        <input
            type="text"
            name="q"
            class="admin-filter-input"
            placeholder="Search genre name or slug..."
            value="<?= esc($search ?? '') ?>"
        >
        <button type="submit" class="admin-primary-btn admin-filter-btn">SEARCH</button>
        <?php if (($search ?? '') !== ''): ?>
            <a href="<?= base_url('admin/genres') ?>" class="admin-secondary-btn admin-filter-clear">CLEAR</a>
        <?php endif; ?>
    </form>

    <?php if (!empty($genres)): ?>

    <form action="<?= base_url('admin/genres/bulk-action') ?>" method="POST"
          onsubmit="return confirmBulkAction(this, 'genre');">
        <?= csrf_field() ?>

        <div class="bulk-action-bar">
            <label class="bulk-select-all">
                <input type="checkbox" id="select-all-genres"> SELECT ALL
            </label>
            <select name="action">
                <option value="">BULK ACTION</option>
                <option value="delete">DELETE SELECTED</option>
            </select>
            <button type="submit" class="admin-primary-btn bulk-apply-btn">APPLY</button>
        </div>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="bulk-col"><input type="checkbox" id="select-all-genres-th"></th>
                        <th>GENRE</th>
                        <th>SLUG</th>
                        <th>ALBUMS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($genres as $genre): ?>
                        <tr>
                            <td class="bulk-col">
                                <input type="checkbox" name="ids[]" value="<?= $genre['id'] ?>">
                            </td>
                            <td>
                                <strong><?= esc($genre['name']) ?></strong>
                            </td>

                            <td><?= esc($genre['slug']) ?></td>

                            <td><?= esc($genre['album_count']) ?></td>

                            <td>
                                <div class="table-actions">
                                    <a href="<?= base_url('admin/genres/edit/' . $genre['id']) ?>" class="table-action-edit">
                                        EDIT
                                    </a>
                                    <form action="<?= base_url('admin/genres/delete/' . $genre['id']) ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this genre?');">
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
        <?= esc((string) ($total ?? count($genres))) ?> genre(s) found
    </div>

    <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
        <div class="admin-pagination">
            <?= $pager->links('default', 'default_full') ?>
        </div>
    <?php endif; ?>

    <?php else: ?>

        <div class="admin-empty-state">
            <h3><?= ($search ?? '') !== '' ? 'NO MATCHING GENRES.' : 'NO GENRES YET.' ?></h3>
            <p><?= ($search ?? '') !== '' ? 'Try a different search term.' : 'Add your first genre to get started.' ?></p>
        </div>

    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const thCb = document.getElementById('select-all-genres-th');
    const barCb = document.getElementById('select-all-genres');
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
