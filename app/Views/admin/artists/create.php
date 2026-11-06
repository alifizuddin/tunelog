
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>ADD NEW ARTIST</h1>
            <p>Add a new artist to your music archive.</p>
        </div>
        <a href="<?= base_url('admin/artists') ?>" class="admin-primary-btn">
            ← BACK TO ARTISTS
        </a>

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

        <form action="<?= base_url('admin/artists/store') ?>" method="post">
            <?= csrf_field() ?>
            <?php if (!empty($fromAlbum)): ?>
                <input type="hidden" name="from" value="album">
            <?php endif; ?>

            <div class="admin-form-group">
                <label for="name">ARTIST NAME *</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= esc(old('name', $prefillName ?? '')) ?>"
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
                ><?= esc(old('bio')) ?></textarea>
            </div>

            <div class="admin-form-group">
                <label for="image">ARTIST IMAGE URL</label>
                <input
                    type="url"
                    id="image"
                    name="image"
                    value="<?= esc(old('image')) ?>"
                    placeholder="https://example.com/artist.jpg"
                >
                <small>Optional. Enter a direct link to an image.</small>
            </div>

            <div class="admin-form-group">
                <label for="website">OFFICIAL WEBSITE</label>
                <input
                    type="url"
                    id="website"
                    name="website"
                    value="<?= esc(old('website')) ?>"
                    placeholder="https://example.com"
                >
            </div>

            <div class="admin-form-actions">
                <a href="<?= base_url('admin/artists') ?>" class="admin-secondary-btn">
                    CANCEL
                </a>
                <button type="submit" class="admin-primary-btn">
                    SAVE ARTIST
                </button>
            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>
