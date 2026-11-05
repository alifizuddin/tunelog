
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

    <article class="featured-card">

        <div class="featured-artwork">
            <span>RADIOHEAD</span>
            <h3>IN<br>RAINBOWS</h3>
            <span>2007 · XL RECORDINGS</span>
        </div>

        <div class="featured-content">
            <span class="content-label">ALBUM REVIEW</span>

            <h2>In Rainbows</h2>

            <p class="artist-name">Radiohead · 2007</p>

            <p>
                A beautifully constructed record that
                balances intimacy, experimentation
                and emotional depth.
            </p>

            <div class="featured-footer">
                <div class="rating-box">
                    <strong>9.5</strong>
                    <span>/10</span>
                </div>

                <a href="#" class="text-link-brutal">
                    READ REVIEW ↗
                </a>
            </div>
        </div>

    </article>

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

        <article class="review-card">
            <div class="album-artwork artwork-yellow">
                <span>TPAB</span>
            </div>

            <div class="review-card-info">
                <span class="content-label">HIP-HOP</span>
                <h3>To Pimp a Butterfly</h3>
                <p>Kendrick Lamar · 2015</p>
                <strong>10.0</strong>
            </div>
        </article>

        <article class="review-card">
            <div class="album-artwork artwork-pink">
                <span>DISCOVERY</span>
            </div>

            <div class="review-card-info">
                <span class="content-label">ELECTRONIC</span>
                <h3>Discovery</h3>
                <p>Daft Punk · 2001</p>
                <strong>9.0</strong>
            </div>
        </article>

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
