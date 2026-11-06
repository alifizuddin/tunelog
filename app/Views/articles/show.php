<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<article class="article-detail">

    <a href="<?= base_url('articles') ?>" class="back-link">
        ← BACK TO ARTICLES
    </a>

    <header class="article-detail-header">

        <span class="content-label">
            <?= esc($article['category'] ?? 'EDITORIAL') ?>
        </span>

        <h1><?= esc($article['title']) ?></h1>

        <?php if (! empty($article['excerpt'])): ?>

            <p class="article-detail-excerpt">
                <?= esc($article['excerpt']) ?>
            </p>

        <?php endif; ?>

        <?php if (! empty($article['published_at'])): ?>

            <div class="article-detail-date">
                PUBLISHED ON
                <?= date('d F Y', strtotime($article['published_at'])) ?>
            </div>

        <?php endif; ?>

    </header>

    <?php if (! empty($article['cover_image'])): ?>

        <?php
            $coverImage = $article['cover_image'];
            $coverImageSrc = preg_match('#^https?://#i', $coverImage)
                ? $coverImage
                : base_url($coverImage);
        ?>
        <div class="article-detail-cover">

            <img
                src="<?= esc($coverImageSrc) ?>"
                alt="<?= esc($article['title']) ?>"
                width="640"
                height="360"
                loading="lazy"
            >

        </div>

    <?php endif; ?>

    <section class="article-detail-content">

        <div class="article-body">
            <?= nl2br(esc($article['content'])) ?>
        </div>

    </section>

</article>

<?= $this->endSection() ?>