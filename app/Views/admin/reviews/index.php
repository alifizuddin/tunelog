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

    <div class="admin-table-container">

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ALBUM</th>
                    <th>ARTIST</th>
                    <th>RATING</th>
                    <th>STATUS</th>
                    <th>CREATED</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($reviews)): ?>

                    <?php foreach ($reviews as $review): ?>
                        <tr>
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

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="admin-empty-state">
                            No reviews found. Start by creating your first review.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <div class="admin-record-count">
        <?= count($reviews) ?> review(s) found
    </div>

</div>

<?= $this->endSection() ?>