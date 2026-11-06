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
    <div class="admin-table-container">
        <?php if (empty($albums)): ?>
            <div class="admin-empty-state">
                <h2>NO ALBUMS FOUND</h2>
                <p>Your album collection is currently empty.</p>
            </div>
        <?php else: ?>

            <table class="admin-table">
                <thead>
                    <tr>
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
                                        <form action="<?= base_url('admin/albums/backfill/' . $album['id']) ?>" method="post" style="display:inline;">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="table-action-edit" onclick="return confirm('Backfill Spotify ID and tracks for this album?');">
                                                BACKFILL
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </div>

    <p class="admin-record-count">
        TOTAL ALBUMS: <?= count($albums) ?>
    </p>
</div>

<?= $this->endSection() ?>