<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>EDIT GENRE</h1>
            <p>Update genre information.</p>
        </div>
    </div>

    <div class="admin-form-container">

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="admin-error-message">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/genres/update/' . $genre['id']) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="admin-form-group">
                <label for="name">GENRE NAME *</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= esc(old('name', $genre['name'])) ?>"
                    placeholder="Enter genre name"
                    required
                >
            </div>

            <div class="admin-form-group">
                <label for="description">DESCRIPTION</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="Write a short genre description..."
                ><?= esc(old('description', $genre['description'] ?? '')) ?></textarea>
            </div>

            <div class="admin-form-actions">
                <a href="<?= base_url('admin/genres') ?>" class="admin-secondary-btn">
                    CANCEL
                </a>
                <button type="submit" class="admin-primary-btn">
                    SAVE CHANGES
                </button>
            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>
