
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="archive-header">
    <span class="content-label">THE TUNELOG ARCHIVE</span>

    <h1>ALBUM REVIEWS<span>.</span></h1>

    <p>
        Records we've spent time with, thoughts we've put into words,
        and scores that tell part of the story.
    </p>

    <div class="archive-count">
        <?= $pager->getTotal('reviews') ?> REVIEWS PUBLISHED
    </div>

    <?php if ($search !== ''): ?>
        <p class="filter-result-count">
            SEARCH RESULTS FOR "<?= esc($search) ?>"
        </p>
    <?php endif; ?>

</section>

<!-- Review search -->

<section class="review-search">
    <form action="<?= base_url('reviews') ?>" method="GET">
        <div class="filter-search">
            <input
                type="text"
                name="search"
                placeholder="Search album or artist..."
                value="<?= esc($search) ?>"
            >
        </div>
        <button type="submit" class="brutal-button">
            SEARCH
        </button>
        <a href="<?= base_url('reviews') ?>" class="clear-filter">
            CLEAR
        </a>
    </form>
</section>

<section class="archive-content">

    <?php if (empty($reviews)): ?>

        <div class="empty-state">
            <span class="empty-icon">♫</span>

            <h2>NOTHING ON THE TURNTABLE YET.</h2>

            <p>
                No album reviews have been published.
                Check back when the next record drops.
            </p>
        </div>

    <?php else: ?>

        <div class="review-grid">

            <?php foreach ($reviews as $review): ?>

                <a
    href="<?= base_url('reviews/' . $review['album_slug']) ?>"
    class="review-card review-card-link"
>

                    <?php if (! empty($review['cover_image'])): ?>

                        <?php
                            $coverImage = $review['cover_image'];
                            $coverImageSrc = preg_match('#^https?://#i', $coverImage)
                                ? $coverImage
                                : base_url($coverImage);
                        ?>
                        <img
                            class="album-artwork-image"
                            src="<?= esc($coverImageSrc) ?>"
                            alt="<?= esc($review['album_title']) ?> album artwork"
                            width="400"
                            height="400"
                            loading="lazy"
                        >

                    <?php else: ?>

                        <div class="album-artwork artwork-yellow">
                            <span><?= esc($review['album_title']) ?></span>
                        </div>

                    <?php endif; ?>

                    <div class="review-card-info">

                        <span class="content-label">
                            <?= esc($review['verdict'] ?? 'ALBUM REVIEW') ?>
                        </span>

                        <h3><?= esc($review['album_title']) ?></h3>

                        <p>
                            <?= esc($review['artist_name']) ?>
                            <?php if (! empty($review['release_date'])): ?>
                                · <?= date('Y', strtotime($review['release_date'])) ?>
                            <?php endif; ?>
                        </p>

                        <strong>
                            <?= number_format((float) $review['rating'], 1) ?>
                        </strong>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

        <?php if ($pager->getPageCount('reviews') > 1): ?>
            <div class="review-pagination">
                <?= $pager->links('reviews') ?>
            </div>
        <?php endif; ?>

    <?php endif; ?>

</section>

<?= $this->endSection() ?>
