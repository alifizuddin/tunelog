<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">
    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>EDIT ALBUM</h1>
            <p>Update album information and its associated genres.</p>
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

        <form action="<?= base_url('admin/albums/update/' . $album['id']) ?>" method="POST">

            <?= csrf_field() ?>

            <div class="admin-form-group">
                <label for="title">Album Title *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= esc(old('title', $album['title'])) ?>"
                    required
                >
            </div>

            <div class="admin-form-group">
                <label for="artist_id">Artist *</label>
                <select id="artist_id" name="artist_id" required>
                    <option value="">Select Artist</option>

                    <?php foreach ($artists as $artist): ?>
                        <option
                            value="<?= $artist['id'] ?>"
                            <?= old('artist_id', $album['artist_id']) == $artist['id'] ? 'selected' : '' ?>
                        >
                            <?= esc($artist['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="admin-form-group">
                <label for="release_date">Release Date</label>
                <input
                    type="date"
                    id="release_date"
                    name="release_date"
                    value="<?= esc(old('release_date', $album['release_date'])) ?>"
                >
            </div>

            <div class="admin-form-group">
                <label for="label">Record Label</label>
                <input
                    type="text"
                    id="label"
                    name="label"
                    value="<?= esc(old('label', $album['label'])) ?>"
                >
            </div>

            <div class="admin-form-group">
                <label>Genres</label>

                <div class="admin-genre-options">
                    <?php foreach ($genres as $genre): ?>
                        <?php
                            $isSelected = in_array(
                                $genre['id'],
                                old('genres', $selectedGenreIds)
                            );
                        ?>

                        <label class="admin-genre-option">
                            <input
                                type="checkbox"
                                name="genres[]"
                                value="<?= $genre['id'] ?>"
                                <?= $isSelected ? 'checked' : '' ?>
                            >
                            <?= esc($genre['name']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="admin-form-group">
                <label for="cover_image">Cover Image URL</label>
                <input
                    type="url"
                    id="cover_image"
                    name="cover_image"
                    value="<?= esc(old('cover_image', $album['cover_image'])) ?>"
                    placeholder="https://example.com/album-cover.jpg"
                >
                <small>Optional. Enter a direct link to an image.</small>
            </div>

            <div class="admin-form-actions">
                <a href="<?= base_url('admin/albums') ?>" class="admin-secondary-btn">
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