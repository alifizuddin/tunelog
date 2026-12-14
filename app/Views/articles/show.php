<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?php
    $plainContent = rich_text_plain((string) ($article['content'] ?? ''));
    $wordCount = str_word_count($plainContent);
    $readTime = max(1, (int) ceil($wordCount / 220));

    $coverImage = $article['cover_image'] ?? '';
    $coverImageSrc = $coverImage !== '' && preg_match('#^https?://#i', $coverImage)
        ? $coverImage
        : ($coverImage !== '' ? base_url($coverImage) : '');

    $publishedAt = ! empty($article['published_at']) ? strtotime($article['published_at']) : null;
    $updatedAt = ! empty($article['updated_at']) ? strtotime($article['updated_at']) : null;
    $showUpdated = $updatedAt !== null && ($publishedAt === null || date('Y-m-d', $updatedAt) !== date('Y-m-d', $publishedAt));
?>

<article class="article-detail">

    <!-- Contextual Back Link -->
    <div class="article-meta-bar">
        <a href="<?= base_url('articles') ?>" class="back-link">
            &larr; BACK TO ARTICLES
        </a>

        <span class="article-meta-label">THE JOURNAL</span>
    </div>

    <!-- Centered Editorial Header -->
    <header class="article-detail-header">

        <div class="article-detail-badges">
            <span class="article-badge article-badge--category">
                <?= esc(! empty($article['category']) ? $article['category'] : 'EDITORIAL') ?>
            </span>

            <span class="article-badge article-badge--time">
                <?= esc($readTime) ?> MIN READ
            </span>
        </div>

        <h1>
            <?= esc($article['title']) ?>
        </h1>

        <?php if (! empty($article['excerpt'])): ?>
            <p class="article-detail-excerpt">
                <?= esc($article['excerpt']) ?>
            </p>
        <?php endif; ?>

        <div class="article-detail-meta-row">
            <?php if ($publishedAt !== null): ?>
                <time datetime="<?= esc(date('Y-m-d', $publishedAt)) ?>" class="article-detail-meta">
                    <?= date('d M Y', $publishedAt) ?>
                </time>
            <?php endif; ?>

            <?php if ($showUpdated): ?>
                <span class="article-detail-meta">
                    UPDATED <?= date('d M Y', $updatedAt) ?>
                </span>
            <?php endif; ?>
        </div>

    </header>

    <?php if ($coverImageSrc !== ''): ?>
        <figure class="article-detail-cover">
            <div class="article-detail-cover-frame">
                <img
                    src="<?= esc($coverImageSrc) ?>"
                    alt="<?= esc($article['title']) ?>"
                    width="1200"
                    height="675"
                    loading="lazy"
                >
            </div>
        </figure>
    <?php endif; ?>

    <!-- Editorial Body + Article Details -->
    <section class="article-body-grid" aria-label="Article body and details">

        <article class="article-body-card">
            <div class="article-body rich-text-content">
                <?= render_rich_text((string) ($article['content'] ?? '')) ?>
            </div>
        </article>

        <aside class="article-sidebar" aria-label="Article details">

            <div class="article-sidebar-card">

                <div class="article-sidebar-header">
                    <h2>ARTICLE DETAILS</h2>
                    <span>TUNELOG</span>
                </div>

                <dl class="article-sidebar-facts">
                    <div>
                        <dt>Category</dt>
                        <dd><?= esc(! empty($article['category']) ? $article['category'] : 'EDITORIAL') ?></dd>
                    </div>

                    <div>
                        <dt>Published</dt>
                        <dd>
                            <?= $publishedAt !== null
                                ? date('d M Y', $publishedAt)
                                : 'UNPUBLISHED' ?>
                        </dd>
                    </div>

                    <div>
                        <dt>Read Time</dt>
                        <dd><?= esc($readTime) ?> MIN</dd>
                    </div>

                    <div>
                        <dt>Word Count</dt>
                        <dd><?= esc(number_format($wordCount)) ?></dd>
                    </div>
                </dl>

                <a href="<?= base_url('articles') ?>" class="article-sidebar-link">
                    ALL ARTICLES <span aria-hidden="true">&nearr;</span>
                </a>

            </div>

        </aside>

    </section>

    <?php if (! empty($moreArticles)): ?>
        <section class="article-continue" aria-label="More articles">

            <div class="article-continue-header">
                <h2>CONTINUE READING</h2>

                <a href="<?= base_url('articles') ?>" class="article-continue-all">
                    ALL ARTICLES <span aria-hidden="true">&nearr;</span>
                </a>
            </div>

            <div class="article-continue-grid">
                <?php foreach ($moreArticles as $moreArticle): ?>
                    <?php
                        $moreCover = $moreArticle['cover_image'] ?? '';
                        $moreCoverSrc = $moreCover !== '' && preg_match('#^https?://#i', $moreCover)
                            ? $moreCover
                            : ($moreCover !== '' ? base_url($moreCover) : '');

                        $moreWords = str_word_count(strip_tags((string) ($moreArticle['content'] ?? '')));
                        $moreReadTime = max(1, (int) ceil($moreWords / 220));
                    ?>

                    <a href="<?= base_url('articles/' . $moreArticle['slug']) ?>" class="article-continue-card">

                        <div class="article-continue-media">
                            <div class="article-continue-frame">
                                <?php if ($moreCoverSrc !== ''): ?>
                                    <img
                                        src="<?= esc($moreCoverSrc) ?>"
                                        alt="<?= esc($moreArticle['title']) ?>"
                                        width="640"
                                        height="360"
                                        loading="lazy"
                                    >
                                <?php else: ?>
                                    <div class="article-continue-placeholder">
                                        <span>TUNELOG</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="article-continue-body">

                            <span class="article-continue-meta">
                                <?= esc(! empty($moreArticle['category']) ? $moreArticle['category'] : 'EDITORIAL') ?>
                                &middot; <?= esc($moreReadTime) ?> MIN READ
                            </span>

                            <h3><?= esc($moreArticle['title']) ?></h3>

                            <div class="article-continue-footer">
                                <span class="article-continue-date">
                                    <?= ! empty($moreArticle['published_at'])
                                        ? date('d M Y', strtotime($moreArticle['published_at']))
                                        : '' ?>
                                </span>

                                <span class="article-continue-read">
                                    READ <span aria-hidden="true">&nearr;</span>
                                </span>
                            </div>

                        </div>

                    </a>
                <?php endforeach; ?>
            </div>

        </section>
    <?php endif; ?>

</article>

<?= $this->endSection() ?>
