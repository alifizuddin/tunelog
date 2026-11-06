
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="album-detail">

    <a href="<?= base_url('albums') ?>" class="back-link">
        &larr; BACK TO ALBUM ARCHIVE
    </a>

    <div class="album-detail-grid">

        <!-- Album Artwork -->
        <div class="album-detail-artwork">
            <?php if (!empty($album['cover_image'])): ?>
                <?php
                    $coverImage = $album['cover_image'];
                    $coverImageSrc = preg_match('#^https?://#i', $coverImage)
                        ? $coverImage
                        : (str_starts_with($coverImage, 'assets/') || str_starts_with($coverImage, 'uploads/')
                            ? base_url($coverImage)
                            : base_url('assets/images/' . $coverImage));
                ?>
                <img
                    src="<?= esc($coverImageSrc) ?>"
                    alt="<?= esc($album['title']) ?> album cover"
                    width="400"
                    height="400"
                    loading="lazy"
                >
            <?php else: ?>
                <div class="album-detail-placeholder">
                    NO ARTWORK
                </div>
            <?php endif; ?>
        </div>

        <!-- Album Information -->
        <div class="album-detail-info">

            <span class="section-label">ALBUM SPOTLIGHT</span>

            <h1><?= esc($album['title']) ?></h1>

            <h2><?= esc($album['artist_name']) ?></h2>

            <div class="album-metadata">

                <p>
                    <strong>RELEASE DATE</strong>
                    <?= !empty($album['release_date'])
                        ? date('d F Y', strtotime($album['release_date']))
                        : 'UNKNOWN' ?>
                </p>

                <p>
                    <strong>RECORD LABEL</strong>
                    <?= esc($album['label'] ?? 'UNKNOWN') ?>
                </p>

            </div>

            <!-- Album Genres -->
            <div class="album-genres">
                <strong>GENRES</strong>

                <div class="genre-list">
                    <?php if (!empty($genres)): ?>
                        <?php foreach ($genres as $genre): ?>
                            <span class="genre-tag">
                                <?= esc($genre['name']) ?>
                            </span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span>NO GENRES ADDED</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Review Information -->
            <div class="album-review-link">

                <?php if ($review): ?>

                    <span class="section-label">TUNELOG REVIEW</span>

                    <div class="review-rating">
                        <?= esc(number_format((float) $review['rating'], 1)) ?>
                        <span>/ 10</span>
                    </div>

                    <p>
                        <?= esc($review['verdict'] ?? 'REVIEW AVAILABLE') ?>
                    </p>

                    <a
                        href="<?= base_url('reviews/' . $album['slug']) ?>"
                        class="brutal-button"
                    >
                        READ THE REVIEW &rarr;
                    </a>

                <?php else: ?>

                    <span class="section-label">TUNELOG REVIEW</span>

                    <p>NO REVIEW YET. STAY TUNED.</p>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>

<?= $this->endSection() ?>
