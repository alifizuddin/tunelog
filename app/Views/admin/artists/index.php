
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>ALL ARTISTS</h1>
            <p>Manage artist profiles and discographies.</p>
        </div>

        <a href="<?= base_url('admin/artists/create') ?>" class="admin-primary-btn">
            + ADD ARTIST
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="admin-success-message">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <form method="get" action="<?= base_url('admin/artists') ?>" class="admin-filter-bar">
        <input
            type="text"
            name="q"
            class="admin-filter-input"
            placeholder="Search artist name..."
            value="<?= esc($search ?? '') ?>"
        >
        <button type="submit" class="admin-primary-btn admin-filter-btn">SEARCH</button>
        <?php if (($search ?? '') !== ''): ?>
            <a href="<?= base_url('admin/artists') ?>" class="admin-secondary-btn admin-filter-clear">CLEAR</a>
        <?php endif; ?>
    </form>

    <?php if (!empty($artists)): ?>

    <form action="<?= base_url('admin/artists/bulk-action') ?>" method="POST"
          onsubmit="return confirmBulkAction(this, 'artist');">
        <?= csrf_field() ?>

        <div class="bulk-action-bar">
            <label class="bulk-select-all">
                <input type="checkbox" id="select-all-artists"> SELECT ALL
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
                        <th class="bulk-col"><input type="checkbox" id="select-all-artists-th"></th>
                        <th>ARTIST</th>
                        <th>ALBUMS</th>
                        <th>WEBSITE</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($artists as $artist): ?>
                        <tr>
                            <td class="bulk-col">
                                <input type="checkbox" name="ids[]" value="<?= $artist['id'] ?>">
                            </td>
                            <td>
                                <strong><?= esc($artist['name']) ?></strong>
                            </td>

                            <td>
                                <?= esc($artist['album_count']) ?>
                            </td>

                            <td>
                                <?php if (!empty($artist['website'])): ?>
                                    <a href="<?= esc($artist['website']) ?>"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        VISIT WEBSITE
                                    </a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="table-actions">
                                    <a href="<?= base_url('admin/artists/edit/' . $artist['id']) ?>" class="table-action-edit">
                                        EDIT
                                    </a>
                                    <form action="<?= base_url('admin/artists/delete/' . $artist['id']) ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this artist?');">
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
        <?= esc((string) ($total ?? count($artists))) ?> artist(s) found
    </div>

    <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
        <div class="admin-pagination">
            <?= $pager->links('default', 'default_full') ?>
        </div>
    <?php endif; ?>

    <?php else: ?>

        <div class="admin-empty-state">
            <h3><?= ($search ?? '') !== '' ? 'NO MATCHING ARTISTS.' : 'NO ARTISTS YET.' ?></h3>
            <p><?= ($search ?? '') !== '' ? 'Try a different search term.' : 'Add your first artist to get started.' ?></p>
        </div>

    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const thCb = document.getElementById('select-all-artists-th');
    const barCb = document.getElementById('select-all-artists');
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
