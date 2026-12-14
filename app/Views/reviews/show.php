<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<article class="review-detail">

    <!-- Contextual Back Link -->
    <div class="review-meta-bar">
        <a href="<?= base_url('reviews') ?>" class="back-link">
            ← BACK TO REVIEWS
        </a>
        <?php if (! empty($review['id'])): ?>
        <span class="review-context">
            Review #<?= (int) $review['id'] ?>
        </span>
        <?php endif; ?>
    </div>

    <!-- Split Editorial Review Header Panel -->
    <section class="review-header-panel">
        <div class="review-header-artwork">
            <?php if (! empty($review['cover_image'])): ?>
                <?php
                    $coverImage = $review['cover_image'];
                    $coverImageSrc = preg_match('#^https?://#i', $coverImage)
                        ? $coverImage
                        : base_url($coverImage);
                ?>
                <div class="artwork-frame">
                    <img
                        src="<?= esc($coverImageSrc) ?>"
                        alt="<?= esc($review['album_title']) ?> album artwork"
                        loading="lazy"
                    >
                </div>
            <?php else: ?>
                <div class="artwork-frame">
                    <span><?= esc($review['album_title']) ?></span>
                </div>
            <?php endif; ?>
        </div>

        <div class="review-header-info">
            <div class="review-meta-top">
                <span class="content-label">ALBUM REVIEW</span>
                <span class="review-released">
                    Released
                    <?php echo ! empty($review['release_date']) ? date('Y-m-d', strtotime($review['release_date'])) : ''; ?>
                </span>
            </div>

            <h1 class="review-detail-title">
                <?= esc($review['album_title']) ?>
            </h1>

            <p class="review-detail-artist"><?= esc($review['artist_name']) ?></p>

            <?php if (! empty($review['headline']) || ! empty($review['verdict'])): ?>
            <p class="review-detail-verdict"><?= esc($review['headline'] ?: $review['verdict']) ?></p>
            <?php endif; ?>

            <?php if (! empty($genres)): ?>
            <div class="genre-chips">
                <?php foreach ($genres as $genre): ?>
                <span class="genre-chip"><?= esc($genre['name']) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Score & Verdict Row -->
            <div class="review-score-row">
                <div class="review-score-flex">
                    <span class="score-badge rating--<?= rating_tier($review['rating']) ?>">
                        <strong><?= number_format((float) $review['rating'], 1) ?></strong>
                    </span>
                    <?php if (! empty($review['verdict'])): ?>
                    <span class="verdict-badge"><?= esc($review['verdict']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Reading Body (7 cols) + Tracklist (5 cols) -->
    <section class="review-content-grid">
        <!-- Review Body -->
        <article class="review-body-panel">
            <?php if (! empty($review['headline']) || ! empty($review['verdict'])): ?>
            <div class="review-pullquote">
                <p>“<?= esc($review['headline'] ?: $review['verdict']) ?>”</p>
            </div>
            <?php endif; ?>

            <div class="review-body-content rich-text-content">
                <?= render_rich_text((string) ($review['content'] ?? '')) ?>
            </div>
        </article>

        <!-- Tracklist Card -->
        <?= $this->include('partials/tracklist', ['tracks' => $tracks]) ?>
    </section>

    <!-- You Might Also Like (Pink Panel) -->
    <?php if (!empty($randomReviews)): ?>
    <section class="review-recommendations">
        <div class="review-rec-header">
            <h2>
                YOU MIGHT ALSO LIKE
                <span class="review-rec-dot" aria-hidden="true"></span>
            </h2>
            <a href="<?= base_url('reviews') ?>" class="review-rec-view-all">
                ALL REVIEWS <span class="arrow">↗</span>
            </a>
        </div>

        <div class="review-recommendation-list">
            <?php foreach ($randomReviews as $rec): ?>
            <a
                href="<?= base_url('reviews/' . $rec['album_slug']) ?>"
                class="review-recommendation-card"
            >
                <div class="review-rec-artwork">
                    <div class="review-rec-artwork-frame">
                        <?php if (! empty($rec['cover_image'])): ?>
                            <?php
                                $recCover = $rec['cover_image'];
                                $recCoverSrc = preg_match('#^https?://#i', $recCover)
                                    ? $recCover
                                    : base_url($recCover);
                            ?>
                            <img
                                src="<?= esc($recCoverSrc) ?>"
                                alt="<?= esc($rec['album_title']) ?> album artwork"
                                loading="lazy"
                            >
                        <?php else: ?>
                            <span><?= esc($rec['album_title']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="review-rec-body">
                    <header class="review-rec-info">
                        <span class="content-label">ALBUM REVIEW</span>
                        <h3><?= esc($rec['album_title']) ?></h3>
                        <p>
                            <?= esc($rec['artist_name']) ?>
                            <?php if (! empty($rec['release_date'])): ?>
                                · <?= date('Y-m-d', strtotime($rec['release_date'])) ?>
                            <?php endif; ?>
                        </p>
                    </header>

                    <div class="review-rec-footer">
                        <span class="review-rec-score rating--<?= rating_tier($rec['rating']) ?>">
                            <?= number_format((float) $rec['rating'], 1) ?>
                        </span>
                        <span class="review-rec-read">READ ↗</span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

</article>

<?= $this->endSection() ?>
