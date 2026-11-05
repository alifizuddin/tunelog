<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>EDIT ARTIST</h1>
            <p>Update artist information.</p>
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

        <form action="<?= base_url('admin/artists/update/' . $artist['id']) ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="admin-form-group">
                <label for="name">ARTIST NAME *</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= esc(old('name', $artist['name'])) ?>"
                    placeholder="Enter artist or band name"
                    required
                >
            </div>

            <div class="admin-form-group">
                <label for="bio">BIOGRAPHY</label>
                <textarea
                    id="bio"
                    name="bio"
                    rows="6"
                    placeholder="Write a short artist biography..."
                ><?= esc(old('bio', $artist['bio'] ?? '')) ?></textarea>
            </div>

            <div class="admin-form-group">
                <label for="image">ARTIST IMAGE</label>
                <?php if (! empty($artist['image'])): ?>
                    <div style="margin-bottom: 0.75rem;">
                        <img
                            src="<?= esc(base_url($artist['image'])) ?>"
                            alt="<?= esc($artist['name']) ?>"
                            style="max-width: 180px; height: auto; display: block;"
                        >
                        <small>Current image. Upload a new file to replace it.</small>
                    </div>
                <?php endif; ?>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/*"
                >
                <small>Optional. Upload JPG, PNG, GIF, or WEBP.</small>
            </div>

            <div class="admin-form-group">
                <label for="website">OFFICIAL WEBSITE</label>
                <input
                    type="url"
                    id="website"
                    name="website"
                    value="<?= esc(old('website', $artist['website'] ?? '')) ?>"
                    placeholder="https://example.com"
                >
            </div>

            <div class="admin-form-actions">
                <a href="<?= base_url('admin/artists') ?>" class="admin-secondary-btn">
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
