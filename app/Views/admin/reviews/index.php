<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>ALL REVIEWS</h1>
            <p>Manage your album reviews and publication status.</p>
        </div>

        <a href="<?= base_url('admin/reviews/create') ?>"
           class="admin-primary-btn">
            + ADD REVIEW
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

    <?php if (!empty($reviews)): ?>

    <form action="<?= base_url('admin/reviews/bulk-action') ?>" method="POST"
          onsubmit="return confirmBulkAction(this, 'review');">
        <?= csrf_field() ?>

        <div class="bulk-action-bar">
            <label class="bulk-select-all">
                <input type="checkbox" id="select-all-reviews"> SELECT ALL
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
                    <th class="bulk-col"><input type="checkbox" id="select-all-reviews-th"></th>
                    <th>ALBUM</th>
                    <th>ARTIST</th>
                    <th>RATING</th>
                    <th>STATUS</th>
                    <th>CREATED</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($reviews as $review): ?>
                    <tr>
                        <td class="bulk-col">
                            <input type="checkbox" name="ids[]" value="<?= $review['id'] ?>">
                        </td>
                        <td>
                            <strong><?= esc($review['album_title']) ?></strong>
                        </td>

                        <td>
                            <?= esc($review['artist_name']) ?>
                        </td>

                        <td>
                            <strong><?= esc($review['rating']) ?>/10</strong>
                        </td>

                        <td>
                            <span class="status-badge status-<?= esc($review['status']) ?>">
                                <?= strtoupper(esc($review['status'])) ?>
                            </span>
                        </td>

                        <td>
                            <?= date('d M Y', strtotime($review['created_at'])) ?>
                        </td>

                        <td>
                            <div class="table-actions">
                                <a href="<?= base_url('admin/reviews/edit/' . $review['id']) ?>"
                                   class="table-action-edit">
                                    EDIT
                                </a>

                                <a href="<?= base_url('reviews/' . $review['album_slug']) ?>"
                                   target="_blank"
                                   class="table-action-view">
                                    VIEW
                                </a>
                                <form action="<?= base_url('admin/reviews/delete/' . $review['id']) ?>"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this review?');"
                                      class="table-action-delete-form">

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
        <?= count($reviews) ?> review(s) found
    </div>

    <?php else: ?>

    <div class="admin-empty-state">
        No reviews found. Start by creating your first review.
    </div>

    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const thCb = document.getElementById('select-all-reviews-th');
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
