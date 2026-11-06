
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="archive-header">
    <span class="section-label">EXPLORE THE MUSIC</span>
    <h1>ARTISTS</h1>
    <p>Discover the artists behind the music.</p>
</section>

<section class="archive-content">

    <?php if (!empty($artists)): ?>

        <div class="artist-grid">

            <?php foreach ($artists as $artist): ?>

                <a
                    href="<?= base_url('artists/' . $artist['slug']) ?>"
                    class="artist-card"
                >

                    <div class="artist-card-image">

                        <?php if (!empty($artist['image'])): ?>

                            <img
                                src="<?= esc(preg_match('#^https?://#i', $artist['image']) ? $artist['image'] : base_url($artist['image'])) ?>"
                                alt="<?= esc($artist['name']) ?>"
                                width="400"
                                height="400"
                                loading="lazy"
                            >

                        <?php else: ?>

                            <div class="artist-placeholder">
                                <?= esc(strtoupper(substr($artist['name'], 0, 1))) ?>
                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="artist-card-info">
                        <h2><?= esc($artist['name']) ?></h2>

                        <span>
                            <?= esc($artist['album_count']) ?>
                            <?= $artist['album_count'] == 1 ? 'ALBUM' : 'ALBUMS' ?>
                        </span>
                    </div>

                </a>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty-state">
            <h2>NO ARTISTS FOUND.</h2>
            <p>Artists will appear here once they have been added.</p>
        </div>

    <?php endif; ?>

</section>

<?= $this->endSection() ?>
