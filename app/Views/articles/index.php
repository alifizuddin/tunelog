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
        <?= $pager->getTotal('articles') ?> ARTICLES PUBLISHED
    </div>

</section>

<section class="album-filters article-filters">

    <form action="<?= base_url('articles') ?>" method="GET">

        <div class="filter-search">
            <input
                type="text"
                name="search"
                placeholder="Search articles..."
                value="<?= esc($search ?? '') ?>"
            >
        </div>

        <div class="filter-options">

            <select name="category">
                <option value="">ALL CATEGORIES</option>
                <?php foreach (($categories ?? []) as $categoryOption): ?>
                    <option
                        value="<?= esc($categoryOption) ?>"
                        <?= ($selectedCategory ?? '') === $categoryOption ? 'selected' : '' ?>
                    >
                        <?= esc($categoryOption) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="brutal-button">
                FILTER
            </button>

            <a href="<?= base_url('articles') ?>" class="clear-filter">
                CLEAR
            </a>

        </div>

    </form>

    <p class="filter-result-count">
        <?= $pager->getTotal('articles') ?> ARTICLES FOUND
    </p>

</section>

<section class="archive-content">

    <?php if (empty($featuredArticle) && empty($articles)): ?>

        <div class="empty-state">

            <span class="empty-icon">✎</span>

            <h2>NO STORIES ON THE PAGE YET.</h2>

            <p>
                <?php if (! empty($search) || ! empty($selectedCategory)): ?>
                    Try adjusting your search or category filter.
                <?php else: ?>
                    The next big music conversation is still being written.
                    Check back soon.
                <?php endif; ?>
            </p>

        </div>

    <?php else: ?>

        <?php if (! empty($featuredArticle)): ?>
            <?php
                $featuredCover = $featuredArticle['cover_image'] ?? '';
                $featuredCoverSrc = $featuredCover !== '' && preg_match('#^https?://#i', $featuredCover)
                    ? $featuredCover
                    : ($featuredCover !== '' ? base_url($featuredCover) : '');
                $featuredWords = str_word_count(strip_tags((string) ($featuredArticle['content'] ?? '')));
                $featuredReadTime = max(1, (int) ceil($featuredWords / 220));
            ?>

            <a href="<?= base_url('articles/' . $featuredArticle['slug']) ?>" class="article-featured">
                <div class="article-featured-media">
                    <?php if ($featuredCoverSrc !== ''): ?>
                        <img
                            src="<?= esc($featuredCoverSrc) ?>"
                            alt="<?= esc($featuredArticle['title']) ?>"
                            loading="lazy"
                        >
                    <?php else: ?>
                        <div class="article-featured-placeholder">
                            <span>TUNELOG</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="article-featured-body">
                    <div class="article-featured-meta">
                        <span class="content-label"><?= esc($featuredArticle['category'] ?? 'EDITORIAL') ?></span>
                        <span class="article-featured-note">LATEST STORY</span>
                    </div>

                    <h2><?= esc($featuredArticle['title']) ?></h2>

                    <?php if (! empty($featuredArticle['excerpt'])): ?>
                        <p><?= esc($featuredArticle['excerpt']) ?></p>
                    <?php endif; ?>

                    <div class="article-featured-footer">
                        <span class="article-date">
                            <?php if (! empty($featuredArticle['published_at'])): ?>
                                <?= date('d M Y', strtotime($featuredArticle['published_at'])) ?>
                            <?php endif; ?>
                            · <?= $featuredReadTime ?> MIN READ
                        </span>

                        <span class="article-read-cta">READ ARTICLE <span aria-hidden="true">&nearr;</span></span>
                    </div>
                </div>
            </a>
        <?php endif; ?>

        <?php if (! empty($articles)): ?>
            <div class="article-grid">

                <?php foreach ($articles as $article): ?>
                    <?php
                        $coverImage = $article['cover_image'] ?? '';
                        $coverImageSrc = $coverImage !== '' && preg_match('#^https?://#i', $coverImage)
                            ? $coverImage
                            : ($coverImage !== '' ? base_url($coverImage) : '');
                        $wordCount = str_word_count(strip_tags((string) ($article['content'] ?? '')));
                        $readTime = max(1, (int) ceil($wordCount / 220));
                    ?>

                    <a href="<?= base_url('articles/' . $article['slug']) ?>" class="article-card article-card-link">

                        <?php if ($coverImageSrc !== ''): ?>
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

                            <div class="article-card-top">
                                <span class="content-label">
                                    <?= esc($article['category'] ?? 'EDITORIAL') ?>
                                </span>
                                <span class="article-read-time"><?= $readTime ?> MIN READ</span>
                            </div>

                            <h2><?= esc($article['title']) ?></h2>

                            <?php if (! empty($article['excerpt'])): ?>
                                <p><?= esc($article['excerpt']) ?></p>
                            <?php endif; ?>

                            <div class="article-card-footer">
                                <?php if (! empty($article['published_at'])): ?>
                                    <span class="article-date">
                                        <?= date('d M Y', strtotime($article['published_at'])) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="article-date">DRAFT</span>
                                <?php endif; ?>

                                <span class="article-read-cta">READ <span aria-hidden="true">&nearr;</span></span>
                            </div>

                        </div>

                    </a>

                <?php endforeach; ?>

            </div>
        <?php endif; ?>

        <?php if ($pager->getPageCount('articles') > 1): ?>
            <div class="album-pagination">
                <?= $pager->links('articles') ?>
            </div>
        <?php endif; ?>

    <?php endif; ?>

</section>

<?= $this->endSection() ?>