<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>ADD NEW ALBUM</h1>
            <p>Add an album to your TuneLog collection.</p>
        </div>

        <a href="<?= base_url('admin/albums') ?>" class="admin-primary-btn">
            ← BACK TO ALBUMS
        </a>
    </div>

    <div class="admin-form-container">

        <form action="<?= base_url('admin/albums/store') ?>" method="POST">


            <?php if (session()->has('errors')): ?>
    <div class="admin-error-message">
        <strong>PLEASE CHECK THE FOLLOWING:</strong>

        <ul>
            <?php foreach (session('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?= csrf_field() ?>

            <!-- Album Title -->
            <div class="admin-form-group">
                <label for="title">ALBUM TITLE</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    placeholder="e.g. In Rainbows"
                    required
                >
            </div>

            <!-- Artist -->
            <div class="admin-form-group">
                <label for="artist_id">ARTIST</label>

                <select id="artist_id" name="artist_id" required>
                    <option value="">Select an artist</option>

                    <?php foreach ($artists as $artist): ?>
                        <option value="<?= esc($artist['id']) ?>">
                            <?= esc($artist['name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Release Date -->
            <div class="admin-form-group">
                <label for="release_date">RELEASE DATE</label>

                <input
                    type="date"
                    id="release_date"
                    name="release_date"
                >
            </div>

            <!-- Record Label -->
            <div class="admin-form-group">
                <label for="label">RECORD LABEL</label>

                <input
                    type="text"
                    id="label"
                    name="label"
                    placeholder="e.g. XL Recordings"
                >
            </div>

            <!-- Genres -->
            <div class="admin-form-group">
                <label>GENRES</label>

                <div class="admin-genre-options">

                    <?php foreach ($genres as $genre): ?>
                        <label class="admin-genre-option">
                            <input
                                type="checkbox"
                                name="genres[]"
                                value="<?= esc($genre['id']) ?>"
                            >

                            <span><?= esc($genre['name']) ?></span>
                        </label>
                    <?php endforeach; ?>

                </div>
            </div>

            <!-- Cover Image URL -->
            <div class="admin-form-group">
                <label for="cover_image">ALBUM COVER IMAGE URL</label>

                <input
                    type="url"
                    id="cover_image"
                    name="cover_image"
                    value="<?= esc(old('cover_image')) ?>"
                    placeholder="https://example.com/album-cover.jpg"
                >

                <small>Optional. Enter a direct link to an image.</small>
            </div>

            <!-- Submit -->
            <div class="admin-form-actions">
                <button type="submit" class="admin-primary-btn">
                    SAVE ALBUM →
                </button>

                <a href="<?= base_url('admin/albums') ?>">
                    CANCEL
                </a>
            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>
