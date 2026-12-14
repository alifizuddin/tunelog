
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="archive-header">
    <span class="section-label">EXPLORE THE MUSIC</span>
    <h1>ARTISTS<span>.</span></h1>
    <p>Discover the artists behind the music.</p>

    <div class="archive-count">
        <?= $pager->getTotal('artists') ?> ARTISTS IN THE COLLECTION
    </div>
</section>

<section class="album-filters artist-filters">

    <form action="<?= base_url('artists') ?>" method="GET">

        <div class="filter-search">
            <input
                type="text"
                name="search"
                placeholder="Search artists..."
                value="<?= esc($search ?? '') ?>"
            >
        </div>

        <div class="filter-options">
            <button type="submit" class="brutal-button">
                SEARCH
            </button>

            <a href="<?= base_url('artists') ?>" class="clear-filter">
                CLEAR
            </a>
        </div>

    </form>

    <p class="filter-result-count">
        <?= $pager->getTotal('artists') ?> ARTISTS FOUND
    </p>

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

        <?php if ($pager->getPageCount('artists') > 1): ?>
            <div class="artist-pagination">
                <?= $pager->links('artists') ?>
            </div>
        <?php endif; ?>

    <?php else: ?>

        <div class="empty-state">
            <h2>NO ARTISTS FOUND.</h2>
            <p>
                <?php if (! empty($search)): ?>
                    Try adjusting your search.
                <?php else: ?>
                    Artists will appear here once they have been added.
                <?php endif; ?>
            </p>
        </div>

    <?php endif; ?>

</section>

<?= $this->endSection() ?>
