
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

    <?php if (empty($artists)): ?>

        <div class="admin-empty-state">
            <h3>NO ARTISTS YET.</h3>
            <p>Add your first artist to get started.</p>
        </div>

    <?php else: ?>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ARTIST</th>
                        <th>ALBUMS</th>
                        <th>WEBSITE</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($artists as $artist): ?>
                        <tr>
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

    <div class="admin-record-count">
        TOTAL ARTISTS: <?= count($artists) ?>
    </div>

    <?php endif; ?>

</div>

<?= $this->endSection() ?>
