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

    <?php if (empty($genres)): ?>

        <div class="admin-empty-state">
            <h3>NO GENRES YET.</h3>
            <p>Add your first genre to get started.</p>
        </div>

    <?php else: ?>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>GENRE</th>
                        <th>SLUG</th>
                        <th>ALBUMS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($genres as $genre): ?>
                        <tr>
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

        <div class="admin-record-count">
            TOTAL GENRES: <?= count($genres) ?>
        </div>

    <?php endif; ?>

</div>

<?= $this->endSection() ?>
