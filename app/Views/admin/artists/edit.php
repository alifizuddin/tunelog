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

        <form action="<?= base_url('admin/artists/update/' . $artist['id']) ?>" method="POST">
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
                <label for="image">ARTIST IMAGE URL</label>
                <?php if (! empty($artist['image'])): ?>
                    <div style="margin-bottom: 0.75rem;">
                        <img
                            src="<?= esc(preg_match('#^https?://#i', $artist['image']) ? $artist['image'] : base_url($artist['image'])) ?>"
                            alt="<?= esc($artist['name']) ?>"
                            width="400"
                            height="400"
                            loading="lazy"
                            style="max-width: 180px; height: auto; display: block;"
                        >
                        <small>Current image.</small>
                    </div>
                <?php endif; ?>
                <input
                    type="url"
                    id="image"
                    name="image"
                    value="<?= esc(old('image', preg_match('#^https?://#i', $artist['image'] ?? '') ? $artist['image'] : '')) ?>"
                    placeholder="https://example.com/artist.jpg"
                >
                <small>Optional. Enter a direct image link to replace the current image.</small>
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
