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

    <?php if (empty($articles)): ?>

        <div class="admin-empty-state">
            <h2>NO ARTICLES YET.</h2>
            <p>Start writing your first article.</p>
        </div>

    <?php else: ?>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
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

    <?php endif; ?>

    <div class="admin-record-count">
        TOTAL ARTICLES: <?= count($articles) ?>
    </div>

</div>

<?= $this->endSection() ?>