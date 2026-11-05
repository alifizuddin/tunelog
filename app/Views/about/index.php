<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="about-page">

    <div class="about-hero">
        <p class="section-label">ABOUT TUNELOG</p>

        <h1>
            MUSIC DESERVES<br>
            MORE THAN A<br>
            PLAYLIST.
        </h1>

        <p class="about-intro">
            An independent music journal exploring albums,
            artists and the stories behind the music.
        </p>
    </div>

    <div class="about-content">

        <div class="about-section">
            <h2>THE PUBLICATION</h2>

            <p>
                TuneLog is a personal music publication dedicated
                to exploring and appreciating music through album
                reviews, essays, recommendations and personal
                perspectives.
            </p>

            <p>
                From critically acclaimed classics to overlooked
                releases, TuneLog is a space to document musical
                discoveries and share thoughts about the records
                that leave an impression.
            </p>
        </div>

        <div class="about-section">
            <h2>WHAT YOU'LL FIND HERE</h2>

            <ul>
                <li>Album reviews and ratings</li>
                <li>Music essays and opinion pieces</li>
                <li>Album rankings and recommendations</li>
                <li>Discussions about artists, genres and music culture</li>
            </ul>
        </div>

        <div class="about-section">
            <h2>THE REVIEW PHILOSOPHY</h2>

            <p>
                Every album offers a different listening experience.
                TuneLog aims to look beyond the numbers and explore
                what makes each record interesting, memorable or
                worth revisiting.
            </p>
        </div>

    </div>

    <div class="about-footer">
        <h2>KEEP LISTENING.</h2>
        <a href="<?= base_url('reviews') ?>" class="btn-primary">
            EXPLORE REVIEWS →
        </a>
    </div>

</section>

<?= $this->endSection() ?>
