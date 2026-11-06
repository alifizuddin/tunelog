<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<article class="review-detail">

    <a href="<?= base_url('reviews') ?>" class="back-link">
        ← BACK TO REVIEWS
    </a>

    <section class="review-detail-header">

        <div class="review-detail-artwork">

            <?php if (! empty($review['cover_image'])): ?>

                <?php
                    $coverImage = $review['cover_image'];
                    $coverImageSrc = preg_match('#^https?://#i', $coverImage)
                        ? $coverImage
                        : base_url($coverImage);
                ?>
                <img
                    src="<?= esc($coverImageSrc) ?>"
                    alt="<?= esc($review['album_title']) ?> album artwork"
                >

            <?php else: ?>

                <div class="album-artwork artwork-yellow">
                    <span><?= esc($review['album_title']) ?></span>
                </div>

            <?php endif; ?>

        </div>

        <div class="review-detail-info">

            <span class="content-label">TUNELOG ALBUM REVIEW</span>

            <h1><?= esc($review['album_title']) ?></h1>

            <h2><?= esc($review['artist_name']) ?></h2>

            <p class="review-album-details">
                <?php if (! empty($review['release_date'])): ?>
                    <?= date('Y', strtotime($review['release_date'])) ?>
                <?php endif; ?>

                <?php if (! empty($review['label'])): ?>
                    <?php if (! empty($review['release_date'])): ?> · <?php endif; ?>
                    <?= esc($review['label']) ?>
                <?php endif; ?>
            </p>

            <div class="review-score">
                <?= number_format((float) $review['rating'], 1) ?>
                <span>/ 10</span>
            </div>

            <?php if (! empty($review['verdict'])): ?>
                <div class="review-verdict">
                    <?= esc($review['verdict']) ?>
                </div>
            <?php endif; ?>

        </div>

    </section>

    <section class="review-show-content">
        <section class="review-detail-content">
            <div class="review-meta">
                <span>THE REVIEW</span>

                <?php if (! empty($review['published_at'])): ?>
                    <span>
                        PUBLISHED
                        <?= date('d M Y', strtotime($review['published_at'])) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="review-body">
                <?= nl2br(esc($review['content'])) ?>
            </div>
        </section>

    </section>

    <?php if (!empty($randomReviews)): ?>
        <section class="review-recommendations">
            <span class="content-label">YOU MIGHT ALSO LIKE</span>
            <h2>MORE REVIEWS TO EXPLORE</h2>

            <div class="review-recommendation-list">
                <?php foreach ($randomReviews as $rec): ?>
                    <a
                        href="<?= base_url('reviews/' . $rec['album_slug']) ?>"
                        class="review-recommendation-card"
                    >
                        <span class="content-label">
                            <?= esc($rec['verdict'] ?? 'ALBUM REVIEW') ?>
                        </span>
                        <h3><?= esc($rec['album_title']) ?></h3>
                        <p><?= esc($rec['artist_name']) ?></p>
                        <strong><?= number_format((float) $rec['rating'], 1) ?> / 10</strong>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

</article>

<?= $this->endSection() ?>
