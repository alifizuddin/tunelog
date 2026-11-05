
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<section class="dashboard-welcome">
    <div>
        <p class="section-label">WELCOME BACK</p>
        <h2>READY TO PUBLISH?</h2>
        <p>
            Manage your music reviews, articles and
            editorial content from one place.
        </p>
    </div>
</section>

<!-- Statistics -->
<section class="dashboard-section">

    <h2>CONTENT OVERVIEW</h2>

    <div class="dashboard-stats">

        <div class="stat-card stat-lime">
            <p>PUBLISHED REVIEWS</p>
            <h3><?= esc($reviewCount) ?></h3>
        </div>

        <div class="stat-card stat-pink">
            <p>PUBLISHED ARTICLES</p>
            <h3><?= esc($articleCount) ?></h3>
        </div>

        <div class="stat-card stat-yellow">
            <p>TOTAL ALBUMS</p>
            <h3><?= esc($albumCount) ?></h3>
        </div>

        <div class="stat-card stat-white">
            <p>TOTAL ARTISTS</p>
            <h3><?= esc($artistCount) ?></h3>
        </div>

    </div>

</section>

<!-- Quick Actions -->
<section class="dashboard-section">

    <h2>QUICK ACTIONS</h2>

    <div class="dashboard-actions">

        <div class="action-card">
            <h3>WRITE A REVIEW</h3>
            <p>Share your thoughts on an album.</p>
            <span>COMING SOON</span>
        </div>

        <div class="action-card">
            <h3>WRITE AN ARTICLE</h3>
            <p>Publish essays and music opinions.</p>
            <span>COMING SOON</span>
        </div>

        <div class="action-card">
            <h3>ADD AN ALBUM</h3>
            <p>Expand your music archive.</p>
            <span>COMING SOON</span>
        </div>

    </div>

</section>

<?= $this->endSection() ?>
