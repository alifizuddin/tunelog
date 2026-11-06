<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="archive-header">

    <span class="content-label">BEYOND THE ALBUM</span>

    <h1>ARTICLES<span>.</span></h1>

    <p>
        Opinions, essays, rankings and conversations about
        the music that keeps us listening.
    </p>

    <div class="archive-count">
        <?= count($articles) ?> ARTICLES PUBLISHED
    </div>

</section>

<section class="archive-content">

    <?php if (empty($articles)): ?>

        <div class="empty-state">

            <span class="empty-icon">✎</span>

            <h2>NO STORIES ON THE PAGE YET.</h2>

            <p>
                The next big music conversation is still being written.
                Check back soon.
            </p>

        </div>

    <?php else: ?>

        <div class="article-grid">

            <?php foreach ($articles as $article): ?>

                <a href="<?= base_url('articles/' . $article['slug']) ?>" class="article-card article-card-link">
                

                    <?php if (! empty($article['cover_image'])): ?>

                        <?php
                            $coverImage = $article['cover_image'];
                            $coverImageSrc = preg_match('#^https?://#i', $coverImage)
                                ? $coverImage
                                : base_url($coverImage);
                        ?>
                        <img
                            class="article-cover-image"
                            src="<?= esc($coverImageSrc) ?>"
                            alt="<?= esc($article['title']) ?>"
                            width="640"
                            height="360"
                            loading="lazy"
                        >

                    <?php else: ?>

                        <div class="article-placeholder">
                            <span>TUNELOG</span>
                        </div>

                    <?php endif; ?>

                    <div class="article-card-info">

                        <span class="content-label">
                            <?= esc($article['category'] ?? 'EDITORIAL') ?>
                        </span>

                        <h2><?= esc($article['title']) ?></h2>

                        <?php if (! empty($article['excerpt'])): ?>

                            <p><?= esc($article['excerpt']) ?></p>

                        <?php endif; ?>

                        <?php if (! empty($article['published_at'])): ?>

                            <span class="article-date">
                                <?= date('d M Y', strtotime($article['published_at'])) ?>
                            </span>

                        <?php endif; ?>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?= $this->endSection() ?>