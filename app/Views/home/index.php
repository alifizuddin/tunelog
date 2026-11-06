
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero -->
<section class="hero-brutal">
    <div class="hero-label">
        <span>INDEPENDENT MUSIC JOURNAL</span>
        <span>ISSUE NO. 001 / 2026</span>
    </div>

    <h1>
        MUSIC DESERVES
        <span>MORE THAN</span>
        A PLAYLIST<span class="accent-dot">.</span>
    </h1>

    <div class="hero-bottom">
        <p>
            An independent journal about albums,
            artists and everything in between.
        </p>

        <a href="<?= base_url('reviews') ?>" class="brutal-button">
            EXPLORE REVIEWS ↗
        </a>
    </div>

    <div class="hero-decoration">♫</div>
</section>

<!-- Featured Review -->
<section class="home-section">

    <div class="section-heading-brutal">
        <h2>THE LATEST LISTEN<span>.</span></h2>
        <span>01 / FEATURED</span>
    </div>

    <?php if ($featuredReview): ?>
    <article class="featured-card">

        <div class="featured-artwork">
            <span><?= esc($featuredReview['artist_name']) ?></span>
            <h3><?= esc($featuredReview['album_title']) ?></h3>
            <span><?= $featuredReview['release_date'] ?> · <?= esc($featuredReview['label'] ?? 'XL RECORDINGS') ?></span>
        </div>

        <div class="featured-content">
            <span class="content-label">ALBUM REVIEW</span>

            <h2><?= esc($featuredReview['album_title']) ?></h2>

            <p class="artist-name"><?= esc($featuredReview['artist_name']) ?> · <?= $featuredReview['release_date'] ?></p>

            <p>
                <?= esc($featuredReview['verdict']) ?>
            </p>

            <div class="featured-footer">
                <div class="rating-box">
                    <strong><?= $featuredReview['rating'] ?></strong>
                    <span>/10</span>
                </div>

                <a href="<?= base_url('reviews/' . $featuredReview['album_slug']) ?>" class="text-link-brutal">
                    READ REVIEW ↗
                </a>
            </div>
        </div>

    </article>
    <?php endif ?>

</section>

<!-- Latest Reviews -->
<section class="home-section">

    <div class="section-heading-brutal">
        <h2>FRESH OFF THE TURNTABLE<span>.</span></h2>

        <a href="<?= base_url('reviews') ?>">
            VIEW ALL ↗
        </a>
    </div>

    <div class="review-grid">

        <?php if (!empty($latestReviews)): ?>
        <?php foreach ($latestReviews as $review): ?>
        <article class="review-card">
            <div class="album-artwork artwork-yellow">
                <span><?= esc($review['artist_name']) ?></span>
            </div>

            <div class="review-card-info">
                <span class="content-label">ALBUM REVIEW</span>
                <h3><?= esc($review['album_title']) ?></h3>
                <p><?= esc($review['artist_name']) ?> · <?= $review['release_date'] ?></p>
                <strong><?= $review['rating'] ?></strong>
            </div>
        </article>
        <?php endforeach; ?>
        <?php endif; ?>

    </div>

</section>

<!-- Articles -->
<section class="article-banner">
    <span class="content-label">BEYOND THE TRACKLIST</span>

    <h2>THOUGHTS, OPINIONS<br>& EVERYTHING IN BETWEEN.</h2>

    <p>
        Essays, recommendations, rankings and
        conversations about the music we love.
    </p>

    <a href="<?= base_url('articles') ?>" class="brutal-button">
        EXPLORE ARTICLES ↗
    </a>
</section>

<?= $this->endSection() ?>
