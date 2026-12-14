
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="home-page">

    <!-- Above-the-fold asymmetric split: editorial hero (7 cols) + featured review (5 cols) -->
    <section class="home-lead" aria-label="Editorial lead and featured review">

        <!-- Left: lime editorial hero -->
        <div class="home-hero">
            <div class="home-hero-meta">
                <span class="home-label">Independent Music Journal</span>
                <div class="home-hero-issue">
                    <span class="home-label">Issue No. 001 / 2026</span>
                    <span class="material-symbols-outlined home-hero-icon" aria-hidden="true">music_note</span>
                </div>
            </div>

            <h1 class="home-display">
                Music deserves more than a playlist<span class="home-title-dot" aria-hidden="true"></span>
            </h1>

            <div class="home-hero-bottom">
                <p class="home-dek">
                    An independent journal about albums, artists and everything in between.
                </p>

                <a href="<?= base_url('reviews') ?>" class="home-button">
                    <span>Explore Reviews</span>
                    <span class="material-symbols-outlined home-button-icon" aria-hidden="true">arrow_outward</span>
                </a>
            </div>
        </div>

        <!-- Right: the latest listen (featured review) -->
        <div class="home-featured">
            <div class="home-section-heading">
                <h2 class="home-section-title">
                    <span>The Latest Listen</span>
                    <span class="home-heading-dot" aria-hidden="true"></span>
                </h2>
                <span class="home-section-note">01 / Featured</span>
            </div>

            <?php if ($featuredReview): ?>
            <article class="home-featured-card">
                <div class="home-featured-artwork">
                    <div class="home-featured-frame">
                        <?php if (!empty($featuredReview['cover_image'])): ?>
                            <?php
                                $coverImage = $featuredReview['cover_image'];
                                $coverImageSrc = preg_match('#^https?#i', $coverImage)
                                    ? $coverImage
                                    : base_url($coverImage);
                            ?>
                            <a href="<?= base_url('reviews/' . $featuredReview['album_slug']) ?>" class="home-featured-link">
                                <img src="<?= esc($coverImageSrc) ?>" alt="<?= esc($featuredReview['album_title']) ?> album cover by <?= esc($featuredReview['artist_name']) ?>" />
                            </a>
                        <?php else: ?>
                            <span class="home-artwork-fallback"><?= esc($featuredReview['artist_name']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="home-featured-body">
                    <header class="home-card-header">
                        <div class="home-card-meta-row">
                            <span class="home-label home-label--muted">Album Review</span>
                        </div>
                        <h3 class="home-featured-title"><?= esc($featuredReview['album_title']) ?></h3>
                        <p class="home-card-meta"><?= esc($featuredReview['artist_name']) ?> · <?= esc($featuredReview['release_date']) ?></p>
                    </header>

                    <footer class="home-featured-footer">
                        <span class="home-badge home-badge--rating rating--<?= rating_tier($featuredReview['rating']) ?>" role="status">
                            <span class="home-rating-value"><?= esc($featuredReview['rating']) ?></span>
                        </span>

                        <a href="<?= base_url('reviews/' . $featuredReview['album_slug']) ?>" class="home-button">
                            <span>Read Review</span>
                            <span class="material-symbols-outlined home-read-icon" aria-hidden="true">arrow_outward</span>
                        </a>
                    </footer>
                </div>
            </article>
            <?php else: ?>
                <p class="home-empty">No featured review yet. Check back soon.</p>
            <?php endif; ?>
        </div>

    </section>

    <!-- Fresh off the turntable -->
    <section class="home-latest" aria-label="Fresh off the turntable">
        <div class="home-section-heading">
            <h2 class="home-section-title">
                <span>Fresh Off The Turntable</span>
                <span class="home-heading-dot" aria-hidden="true"></span>
            </h2>
            <a href="<?= base_url('reviews') ?>" class="home-view-all">
                <span>View All</span>
                <span class="material-symbols-outlined home-read-icon" aria-hidden="true">arrow_outward</span>
            </a>
        </div>

        <?php if (!empty($latestReviews)): ?>
        <div class="home-review-grid">
            <?php foreach ($latestReviews as $review): ?>
            <a href="<?= base_url('reviews/' . $review['album_slug']) ?>" class="home-review-card">
                <div class="home-review-artwork">
                    <div class="home-review-frame">
                        <?php if (!empty($review['cover_image'])): ?>
                            <?php
                                $coverImage = $review['cover_image'];
                                $coverImageSrc = preg_match('#^https?#i', $coverImage)
                                    ? $coverImage
                                    : base_url($coverImage);
                            ?>
                            <img src="<?= esc($coverImageSrc) ?>" alt="<?= esc($review['album_title']) ?> album cover by <?= esc($review['artist_name']) ?>" loading="lazy" />
                        <?php else: ?>
                            <span class="home-artwork-fallback"><?= esc($review['artist_name']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="home-review-body">
                    <header class="home-card-header">
                        <span class="home-label home-label--muted">Album Review</span>
                        <h3 class="home-review-title"><?= esc($review['album_title']) ?></h3>
                        <p class="home-card-meta"><?= esc($review['artist_name']) ?> · <?= esc($review['release_date']) ?></p>
                    </header>

                    <div class="home-review-footer">
                        <span class="home-badge home-badge--rating-sm rating--<?= rating_tier($review['rating']) ?>" role="status"><?= esc($review['rating']) ?></span>
                        <span class="home-read-sm">Read <span aria-hidden="true">&#8599;</span></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
            <p class="home-empty">No reviews yet. Check back soon.</p>
        <?php endif; ?>
    </section>

    <?php if (! empty($latestArticles)): ?>
    <section class="home-articles" aria-label="Latest articles">
        <div class="home-section-heading">
            <h2 class="home-section-title">
                <span>From The Journal</span>
                <span class="home-heading-dot" aria-hidden="true"></span>
            </h2>
            <a href="<?= base_url('articles') ?>" class="home-view-all">
                <span>All Articles</span>
                <span class="material-symbols-outlined home-read-icon" aria-hidden="true">arrow_outward</span>
            </a>
        </div>

        <div class="home-article-grid">
            <?php foreach ($latestArticles as $article): ?>
                <?php
                    $coverImage = $article['cover_image'] ?? '';
                    $coverImageSrc = $coverImage !== '' && preg_match('#^https?://#i', $coverImage)
                        ? $coverImage
                        : ($coverImage !== '' ? base_url($coverImage) : '');
                    $wordCount = str_word_count(strip_tags((string) ($article['content'] ?? '')));
                    $readTime = max(1, (int) ceil($wordCount / 220));
                ?>

                <a href="<?= base_url('articles/' . $article['slug']) ?>" class="home-article-card">
                    <div class="home-article-media">
                        <?php if ($coverImageSrc !== ''): ?>
                            <img src="<?= esc($coverImageSrc) ?>" alt="<?= esc($article['title']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="home-article-placeholder">
                                <span>TUNELOG</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="home-article-body">
                        <div class="home-card-meta-row">
                            <span class="home-label home-label--muted"><?= esc($article['category'] ?? 'Editorial') ?></span>
                            <span class="home-label home-label--muted"><?= $readTime ?> min read</span>
                        </div>

                        <h3 class="home-article-title"><?= esc($article['title']) ?></h3>

                        <?php if (! empty($article['excerpt'])): ?>
                            <p class="home-article-excerpt"><?= esc($article['excerpt']) ?></p>
                        <?php endif; ?>

                        <div class="home-article-footer">
                            <span class="home-label home-label--muted">
                                <?= ! empty($article['published_at']) ? date('d M Y', strtotime($article['published_at'])) : '' ?>
                            </span>
                            <span class="home-read-sm">Read <span aria-hidden="true">&#8599;</span></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>
