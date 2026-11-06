<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="archive-header">

    <span class="content-label">THE TUNELOG COLLECTION</span>

    <h1>ALBUM ARCHIVE<span>.</span></h1>

    <p>
        Every record in the collection. From timeless classics
        to modern discoveries.
    </p>

    <div class="archive-count">
        <?= $pager->getTotal('albums') ?> ALBUMS IN THE ARCHIVE
    </div>

</section>

<section class="album-filters">

    <form action="<?= base_url('albums') ?>" method="GET">

        <div class="filter-search">

            <input
                type="text"
                name="search"
                placeholder="Search albums or artists..."
                value="<?= esc($search) ?>"
            >

        </div>

        <div class="filter-options">

            <select name="genre">

                <option value="">ALL GENRES</option>

                <?php foreach ($genres as $genre): ?>

                    <option
                        value="<?= esc($genre['slug']) ?>"
                        <?= $selectedGenre === $genre['slug'] ? 'selected' : '' ?>
                    >
                        <?= esc($genre['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <select name="year">

                <option value="">ALL YEARS</option>

                <?php foreach ($years as $year): ?>

                    <option
                        value="<?= esc($year['release_year']) ?>"
                        <?= $selectedYear === (string) $year['release_year'] ? 'selected' : '' ?>
                    >
                        <?= esc($year['release_year']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit" class="brutal-button">
                FILTER
            </button>

            <a href="<?= base_url('albums') ?>" class="clear-filter">
                CLEAR
            </a>

        </div>

    </form>

    <p class="filter-result-count">
        <?= $pager->getTotal('albums') ?> ALBUMS FOUND
    </p>

</section>

<section class="archive-content">

    <?php if (empty($albums)): ?>

        <div class="empty-state">

            <span class="empty-icon">♫</span>

            <h2>NO ALBUMS FOUND.</h2>
            <p>
                <?php if ($search !== '' || $selectedGenre !== '' || $selectedYear !== ''): ?>
                    Try adjusting your search or filters.
                <?php else: ?>
                    No albums have been added to the archive yet.
                <?php endif; ?>
            </p>

        </div>

    <?php else: ?>

        <div class="album-grid">

            <?php foreach ($albums as $album): ?>

                <a href="<?= base_url('albums/' . $album['slug']) ?>" class="album-card">

                    <?php if (! empty($album['cover_image'])): ?>

                        <?php
                            $coverImage = $album['cover_image'];
                            $coverImageSrc = preg_match('#^https?://#i', $coverImage)
                                ? $coverImage
                                : (str_starts_with($coverImage, 'assets/') || str_starts_with($coverImage, 'uploads/')
                                    ? base_url($coverImage)
                                    : base_url('assets/images/' . $coverImage));
                        ?>
                        <img
                            class="album-cover-image"
                            src="<?= esc($coverImageSrc) ?>"
                            alt="<?= esc($album['title']) ?> album artwork"
                            width="400"
                            height="400"
                            loading="lazy"
                        >

                    <?php else: ?>

                        <div class="album-placeholder">
                            <span><?= esc($album['title']) ?></span>
                        </div>

                    <?php endif; ?>

                    <div class="album-card-info">

                        <h2><?= esc($album['title']) ?></h2>

                        <p><?= esc($album['artist_name']) ?></p>

                        <?php if (! empty($album['release_date'])): ?>

                            <span class="album-release-year">
                                <?= date('Y', strtotime($album['release_date'])) ?>
                            </span>

                        <?php endif; ?>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

        <?php if ($pager->getPageCount('albums') > 1): ?>
            <div class="album-pagination">
                <?= $pager->links('albums') ?>
            </div>
        <?php endif; ?>

    <?php endif; ?>

</section>

<?= $this->endSection() ?>