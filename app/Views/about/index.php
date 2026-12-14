<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="about-page">

    <div class="about-hero">
        <div class="about-hero-top">
            <p class="about-kicker">INDEPENDENT MUSIC JOURNAL</p>
            <p class="about-hero-note">EST. 2026 / ALBUMS FIRST</p>
        </div>

        <h1 class="about-hero-title">
            MUSIC DESERVES<br>
            MORE THAN A<br>
            PLAYLIST<span class="about-title-dot" aria-hidden="true"></span>
        </h1>

        <p class="about-intro">
            TuneLog is an independent editorial journal and catalog built for listeners who care about
            full albums, context, and criticism written without algorithmic pressure.
        </p>
    </div>

    <div class="about-content-grid">

        <article class="about-panel">
            <div class="about-panel-header">
                <h2>HOW WE REVIEW</h2>
            </div>

            <p class="about-panel-lead">
                Every record enters the catalog with its tracklist, release details, and context first.
                Reviews are written after full listens, not rushed first impressions.
            </p>

            <div class="about-score-grid">
                <div class="about-score-card">
                    <p class="about-score-range">9.0 - 10.0 / ESSENTIAL</p>
                    <p class="about-score-desc">Landmark records that define a moment, scene, or artist.</p>
                </div>
                <div class="about-score-card">
                    <p class="about-score-range">8.0 - 8.9 / AMAZING</p>
                    <p class="about-score-desc">Focused, replayable albums with clear artistic intent.</p>
                </div>
                <div class="about-score-card">
                    <p class="about-score-range">7.0 - 7.9 / WORTH A SPIN</p>
                    <p class="about-score-desc">Strong highlights and real craft, even with rough edges.</p>
                </div>
                <div class="about-score-card">
                    <p class="about-score-range">QUEUED / UNREVIEWED</p>
                    <p class="about-score-desc">Logged in the archive and waiting for a proper listen.</p>
                </div>
            </div>
        </article>

        <article class="about-panel">
            <div class="about-panel-header">
                <h2>WHAT YOU WILL FIND HERE</h2>
            </div>

            <p class="about-panel-lead">
                Everything on TuneLog is organized around full records and the people who make them,
                without sponsored placements or feed-driven noise.
            </p>

            <ul class="about-feature-list">
                <li class="about-feature-item">
                    <span class="about-feature-name">Album Reviews</span>
                    <span class="about-feature-meta">Scores &amp; Verdicts</span>
                </li>
                <li class="about-feature-item">
                    <span class="about-feature-name">Editorial Articles</span>
                    <span class="about-feature-meta">Essays &amp; Perspectives</span>
                </li>
                <li class="about-feature-item">
                    <span class="about-feature-name">Artist Directory</span>
                    <span class="about-feature-meta">Profiles &amp; Discographies</span>
                </li>
                <li class="about-feature-item">
                    <span class="about-feature-name">Record Catalog</span>
                    <span class="about-feature-meta">Tracklists &amp; Details</span>
                </li>
            </ul>
        </article>

    </div>

    <div class="about-cta">
        <div class="about-cta-copy">
            <p class="section-label">START LISTENING</p>
            <h2>READY TO DIG INTO THE ARCHIVE?</h2>
            <p>
                Read the latest reviews, explore articles, or browse every logged record by artist and album.
            </p>
        </div>

        <div class="about-cta-actions">
            <a href="<?= base_url('reviews') ?>" class="about-btn about-btn-primary">
                EXPLORE REVIEWS <span aria-hidden="true">↗</span>
            </a>
            <a href="<?= base_url('albums') ?>" class="about-btn about-btn-secondary">
                BROWSE ALBUMS
            </a>
        </div>
    </div>

</section>

<?= $this->endSection() ?>
