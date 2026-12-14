
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="artist-detail">

    <div class="artist-meta-bar">

        <a href="<?= base_url('artists') ?>" class="back-link">
            &larr; BACK TO ARTISTS
        </a>

        <span class="artist-meta-label">ARTIST PROFILE</span>

    </div>

    <div class="artist-spotlight">

        <div class="artist-spotlight-media">

            <div class="artist-profile-image">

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

        </div>

        <div class="artist-profile-info artist-spotlight-info">

            <span class="section-label">ARTIST SPOTLIGHT</span>

            <h1>
                <?= esc($artist['name']) ?><span class="artist-name-accent" aria-hidden="true"></span>
            </h1>

            <?php if (!empty($genres)): ?>

                <div class="artist-genres">

                    <?php foreach ($genres as $genre): ?>

                        <span class="artist-genre-chip"><?= esc($genre['name']) ?></span>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <dl class="artist-stats">

                <div>
                    <dt>Catalog</dt>
                    <dd><?= count($albums) ?> <?= count($albums) === 1 ? 'Album' : 'Albums' ?></dd>
                </div>

                <div>
                    <dt>Latest Release</dt>
                    <dd><?= $latestReleaseYear !== null ? esc($latestReleaseYear) : '&mdash;' ?></dd>
                </div>

                <div>
                    <dt>Reviews</dt>
                    <dd><?= esc($reviewCount) ?> Published</dd>
                </div>

            </dl>

            <div class="artist-bio-banner">

                <div class="artist-bio-copy">

                    <span class="artist-bio-label">ARTIST BIOGRAPHY</span>

                    <?php if (!empty($artist['bio'])): ?>

                        <p><?= nl2br(esc($artist['bio'])) ?></p>

                    <?php else: ?>

                        <p>No artist biography available yet.</p>

                    <?php endif; ?>

                </div>

                <?php if (!empty($artist['website'])): ?>

                    <a
                        href="<?= esc($artist['website']) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="artist-bio-link"
                    >
                        OFFICIAL WEBSITE &nearr;
                    </a>

                <?php elseif (empty($artist['bio'])): ?>

                    <span class="artist-bio-status">PENDING BIO</span>

                <?php endif; ?>

            </div>

        </div>

    </div>

    <div class="artist-discography">

        <div class="section-heading">

            <h2>
                DISCOGRAPHY
            </h2>

            <span><?= count($albums) ?> ALBUMS</span>

        </div>

        <?php if (!empty($albums)): ?>

            <div class="album-grid">

                <?php foreach ($albums as $album): ?>

                    <a
                        href="<?= base_url('albums/' . $album['slug']) ?>"
                        class="album-card"
                    >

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
                                alt="<?= esc($album['title']) ?>"
                                class="album-cover-image"
                                width="400"
                                height="400"
                                loading="lazy"
                            >

                        <?php else: ?>

                            <div class="album-placeholder">
                                NO ARTWORK
                            </div>

                        <?php endif; ?>

                        <div class="album-card-info">
                            <h3><?= esc($album['title']) ?></h3>

                            <span class="album-release-year">
                                <?= !empty($album['release_date'])
                                    ? date('Y', strtotime($album['release_date']))
                                    : 'UNKNOWN YEAR' ?>
                            </span>
                        </div>

                    </a>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="empty-state">
                <h2>NO ALBUMS YET.</h2>
                <p>There are no albums associated with this artist.</p>
            </div>

        <?php endif; ?>

    </div>

</section>

<?= $this->endSection() ?>
