<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">
    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>ALL ALBUMS</h1>
            <p>Manage the albums in your TuneLog collection.</p>
        </div>

        <a href="<?= base_url('admin/albums/create') ?>" class="admin-primary-btn">
            + ADD ALBUM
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

    <form method="get" action="<?= base_url('admin/albums') ?>" class="admin-filter-bar">
        <input
            type="text"
            name="q"
            class="admin-filter-input"
            placeholder="Search album, artist, or label..."
            value="<?= esc($search ?? '') ?>"
        >
        <button type="submit" class="admin-primary-btn admin-filter-btn">SEARCH</button>
        <?php if (($search ?? '') !== ''): ?>
            <a href="<?= base_url('admin/albums') ?>" class="admin-secondary-btn admin-filter-clear">CLEAR</a>
        <?php endif; ?>
    </form>

    <?php if (!empty($albums)): ?>

    <form action="<?= base_url('admin/albums/bulk-action') ?>" method="POST"
          onsubmit="return confirmBulkAction(this, 'album');">
        <?= csrf_field() ?>

        <div class="bulk-action-bar">
            <label class="bulk-select-all">
                <input type="checkbox" id="select-all-albums"> SELECT ALL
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
                        <th class="bulk-col"><input type="checkbox" id="select-all-albums-th"></th>
                        <th>ALBUM</th>
                        <th>ARTIST</th>
                        <th>RELEASE DATE</th>
                        <th>LABEL</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($albums as $album): ?>
                        <tr>
                            <td class="bulk-col">
                                <input type="checkbox" name="ids[]" value="<?= $album['id'] ?>">
                            </td>
                            <td>
                                <strong><?= esc($album['title']) ?></strong>
                            </td>

                            <td><?= esc($album['artist_name']) ?></td>

                            <td>
                                <?= $album['release_date']
                                    ? esc($album['release_date'])
                                    : 'N/A' ?>
                            </td>

                            <td>
                                <?= $album['label']
                                    ? esc($album['label'])
                                    : 'N/A' ?>
                            </td>

                            <td>
                                <div class="admin-table-actions">
                                    <a href="<?= base_url('admin/albums/edit/' . $album['id']) ?>" class="table-action-edit">
                                        EDIT
                                    </a>

                                    <form action="<?= base_url('admin/albums/delete/' . $album['id']) ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this album?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="table-action-delete">
                                            DELETE
                                        </button>
                                    </form>

                                    <?php if (empty($album['spotify_album_id'])): ?>
                                        <button
                                            type="button"
                                            class="table-action-edit backfill-btn"
                                            data-album-id="<?= $album['id'] ?>"
                                            data-backfill-url="<?= base_url('admin/albums/backfill/' . $album['id']) ?>"
                                        >
                                            BACKFILL
                                        </button>
                                        <span class="backfill-status" id="backfill-status-<?= $album['id'] ?>"></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </form>

    <p class="admin-record-count">
        <?= esc((string) ($total ?? count($albums))) ?> album(s) found
    </p>

    <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
        <div class="admin-pagination">
            <?= $pager->links('default', 'default_full') ?>
        </div>
    <?php endif; ?>

    <?php else: ?>

        <div class="admin-empty-state">
            <h2><?= ($search ?? '') !== '' ? 'NO MATCHING ALBUMS.' : 'NO ALBUMS FOUND' ?></h2>
            <p><?= ($search ?? '') !== '' ? 'Try a different search term.' : 'Your album collection is currently empty.' ?></p>
        </div>

    <?php endif; ?>
</div>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrfTokenName = '<?= csrf_token() ?>';
    const csrfHash = '<?= csrf_hash() ?>';

    document.querySelectorAll('.backfill-btn').forEach((button) => {
        const statusId = 'backfill-status-' + button.dataset.albumId;
        const statusEl = document.getElementById(statusId);

        button.addEventListener('click', async () => {
            if (button.disabled) return;

            if (!confirm('Backfill Spotify ID and tracks for this album?')) {
                return;
            }

            button.disabled = true;
            button.textContent = 'BACKFILLING...';
            statusEl.textContent = '';
            statusEl.className = 'backfill-status';

            try {
                const response = await fetch(button.dataset.backfillUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        [csrfTokenName]: csrfHash,
                    },
                });

                const data = await response.json();

                if (data.success) {
                    statusEl.textContent = 'Backfilled: ' + data.message;
                    statusEl.className = 'backfill-status backfill-success';
                    button.textContent = 'BACKFILLED';
                    button.style.background = 'var(--lime)';
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    statusEl.textContent = 'Error: ' + data.message;
                    statusEl.className = 'backfill-status backfill-error';
                    button.textContent = 'BACKFILL';
                    button.disabled = false;
                }
            } catch (error) {
                statusEl.textContent = 'Error: Unable to complete backfill.';
                statusEl.className = 'backfill-status backfill-error';
                button.textContent = 'BACKFILL';
                button.disabled = false;
            }
        });
    });

    const thCb = document.getElementById('select-all-albums-th');
    const barCb = document.getElementById('select-all-albums');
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

<?= $this->endSection() ?>
