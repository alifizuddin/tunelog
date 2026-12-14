<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="album-detail">

    <div class="album-meta-bar">

        <a href="<?= base_url('albums') ?>" class="back-link">
            &larr; BACK TO ALBUM ARCHIVE
        </a>

        <span class="album-meta-label">ALBUM PROFILE</span>

    </div>

    <section class="album-spotlight" aria-label="Album spotlight">

        <!-- Album Artwork -->
        <div class="album-spotlight-artwork">

            <div class="album-artwork-frame">

                <?php if (!empty($album['cover_image'])): ?>
                    <?php
                        $coverImage = $album['cover_image'];
                        $coverImageSrc = preg_match('#^https?://#i', $coverImage)
                            ? $coverImage
                            : (str_starts_with($coverImage, 'assets/') || str_starts_with($coverImage, 'uploads/')
                                ? base_url($coverImage)
                                : base_url('assets/images/' . $coverImage));
                    ?>
                    <img
                        src="<?= esc($coverImageSrc) ?>"
                        alt="<?= esc($album['title']) ?> album cover"
                        width="400"
                        height="400"
                        loading="lazy"
                    >
                <?php else: ?>
                    <div class="album-artwork-placeholder">
                        NO ARTWORK
                    </div>
                <?php endif; ?>

            </div>

        </div>

        <!-- Album Information -->
        <div class="album-spotlight-info">

            <div class="album-title-block">
                <h1><?= esc($album['title']) ?><span class="album-name-accent" aria-hidden="true"></span></h1>

                <a href="<?= base_url('artists/' . $album['artist_slug']) ?>" class="album-artist-link">
                    <?= esc($album['artist_name']) ?>
                    <span class="album-link-arrow" aria-hidden="true">&nearr;</span>
                </a>
            </div>

            <dl class="album-facts">

                <div>
                    <dt>Release Date</dt>
                    <dd>
                        <?= !empty($album['release_date'])
                            ? date('d M Y', strtotime($album['release_date']))
                            : 'UNKNOWN' ?>
                    </dd>
                </div>

                <div>
                    <dt>Record Label</dt>
                    <dd><?= esc(!empty($album['label']) ? $album['label'] : 'UNKNOWN') ?></dd>
                </div>

                <div>
                    <dt>Tracks</dt>
                    <dd><?= esc($trackCount) ?> <?= $trackCount === 1 ? 'Track' : 'Tracks' ?></dd>
                </div>

                <div>
                    <dt>Runtime</dt>
                    <dd><?= $totalDurationMs > 0 ? esc(format_duration_ms($totalDurationMs, true)) : '&mdash;' ?></dd>
                </div>

            </dl>

            <div class="album-genres">
                <span class="album-genres-label">GENRES</span>

                <div class="genre-list">
                    <?php if (!empty($genres)): ?>
                        <?php foreach ($genres as $genre): ?>
                            <span class="album-genre-tag"><?= esc($genre['name']) ?></span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span class="album-genres-empty">NO GENRES ADDED</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Review Status -->
            <div class="album-review-panel">

                <div class="album-review-copy">
                    <span class="section-label">TUNELOG REVIEW</span>

                    <?php if ($review): ?>

                        <div class="album-review-score-row">
                            <span class="album-review-score rating--<?= rating_tier($review['rating']) ?>">
                                <?= esc(number_format((float) $review['rating'], 1)) ?>
                            </span>

                            <span class="album-review-verdict">
                                <?= esc($review['verdict'] ?? 'REVIEW AVAILABLE') ?>
                            </span>
                        </div>

                    <?php else: ?>

                        <p>NO REVIEW YET. STAY TUNED.</p>

                    <?php endif; ?>
                </div>

                <?php if ($review): ?>

                    <a
                        href="<?= base_url('reviews/' . $album['slug']) ?>"
                        class="album-review-button"
                    >
                        READ THE REVIEW <span aria-hidden="true">&rarr;</span>
                    </a>

                <?php else: ?>

                    <span class="album-review-status">QUEUED</span>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- Tracklist + Artist Preview -->
    <section class="album-lower-grid<?= empty($tracks) ? ' album-lower-grid--solo' : '' ?>" aria-label="Tracklist and artist">

        <?php if (!empty($tracks)): ?>
            <div class="album-tracklist">
                <?= $this->include('partials/tracklist') ?>
            </div>
        <?php endif; ?>

        <aside class="album-artist-preview" aria-label="Artist preview">

            <div class="album-artist-preview-header">
                <h2>ARTIST</h2>
            </div>

            <?php
                $artistBio = trim((string) ($album['artist_bio'] ?? ''));
                $artistBioExcerpt = $artistBio !== ''
                    ? (mb_strlen($artistBio) > 160 ? mb_substr($artistBio, 0, 160) . '…' : $artistBio)
                    : 'No artist biography available yet.';
            ?>

            <div class="album-artist-preview-body">

                <div class="album-artist-preview-image">
                    <?php if (!empty($album['artist_image'])): ?>
                        <img
                            src="<?= esc(preg_match('#^https?://#i', $album['artist_image']) ? $album['artist_image'] : base_url($album['artist_image'])) ?>"
                            alt="<?= esc($album['artist_name']) ?>"
                            width="192"
                            height="192"
                            loading="lazy"
                        >
                    <?php else: ?>
                        <?= esc(strtoupper(substr($album['artist_name'], 0, 1))) ?>
                    <?php endif; ?>
                </div>

                <div class="album-artist-preview-copy">
                    <span class="section-label">ARTIST PROFILE</span>
                    <h3><?= esc($album['artist_name']) ?></h3>
                    <p><?= esc($artistBioExcerpt) ?></p>
                </div>

            </div>

            <div class="album-artist-preview-footer">

                <span class="album-artist-preview-count">
                    <?= esc($artistAlbumCount) ?>
                    <?= $artistAlbumCount === 1 ? 'Album' : 'Albums' ?> in catalogue
                </span>

                <a href="<?= base_url('artists/' . $album['artist_slug']) ?>" class="album-artist-preview-link">
                    VIEW ARTIST <span aria-hidden="true">&nearr;</span>
                </a>

            </div>

        </aside>

    </section>

</section>

<?= $this->endSection() ?>
