
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&amp;display=block" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>">

    <?php
        $metaDescription = trim((string) ($metaDescription ?? 'TuneLog is an independent music journal for album reviews, articles, and artist stories.'));
        $metaType = $metaType ?? 'website';
        $metaImage = $metaImage ?? null;

        if (! empty($metaImage) && ! preg_match('#^https?://#i', (string) $metaImage)) {
            $metaImage = base_url((string) $metaImage);
        }
    ?>

    <title><?= esc($title ?? 'TuneLog') ?></title>
    <meta name="description" content="<?= esc($metaDescription) ?>">
    <meta property="og:title" content="<?= esc($title ?? 'TuneLog') ?>">
    <meta property="og:description" content="<?= esc($metaDescription) ?>">
    <meta property="og:type" content="<?= esc($metaType) ?>">
    <?php if (! empty($metaImage)): ?>
        <meta property="og:image" content="<?= esc($metaImage) ?>">
    <?php endif; ?>
</head>

<body>

    <a href="#main-content" class="skip-to-content">Skip to content</a>

    <header>
        <div class="container navbar">
            <a href="<?= base_url('/') ?>" class="logo">
                TuneLog.
            </a>

            <?php
                $uri = service('uri');
                $path = trim($uri->getPath(), '/');
                $isActive = static function (string $section) use ($path): bool {
                    if ($section === '') {
                        return $path === '' || $path === 'index.php';
                    }

                    return $path === $section || str_starts_with($path, $section . '/');
                };
            ?>
            <button
                type="button"
                class="nav-toggle"
                aria-expanded="false"
                aria-controls="primary-nav"
                data-nav-toggle
            >
                <span class="nav-toggle-box" aria-hidden="true">
                    <span class="nav-toggle-line"></span>
                    <span class="nav-toggle-line"></span>
                    <span class="nav-toggle-line"></span>
                </span>
                <span class="nav-toggle-label">Menu</span>
            </button>

            <nav aria-label="Primary navigation" class="site-nav" id="primary-nav" data-nav-menu>
                <ul class="nav-links">
                    <li><a href="<?= base_url('/') ?>" class="<?= $isActive('') ? 'is-active' : '' ?>"<?= $isActive('') ? ' aria-current="page"' : '' ?>>Home</a></li>
                    <li><a href="<?= base_url('reviews') ?>" class="<?= $isActive('reviews') ? 'is-active' : '' ?>"<?= $isActive('reviews') ? ' aria-current="page"' : '' ?>>Reviews</a></li>
                    <li><a href="<?= base_url('articles') ?>" class="<?= $isActive('articles') ? 'is-active' : '' ?>"<?= $isActive('articles') ? ' aria-current="page"' : '' ?>>Articles</a></li>
                    <li><a href="<?= base_url('artists') ?>" class="<?= $isActive('artists') ? 'is-active' : '' ?>"<?= $isActive('artists') ? ' aria-current="page"' : '' ?>>Artists</a></li>
                    <li><a href="<?= base_url('albums') ?>" class="<?= $isActive('albums') ? 'is-active' : '' ?>"<?= $isActive('albums') ? ' aria-current="page"' : '' ?>>Albums</a></li>
                    <li><a href="<?= base_url('about') ?>" class="<?= $isActive('about') ? 'is-active' : '' ?>"<?= $isActive('about') ? ' aria-current="page"' : '' ?>>About</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container" id="main-content">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p><strong>TuneLog.</strong></p>
            <p>Music deserves more than a playlist.</p>
            <p>&copy; <?= date('Y') ?> TuneLog. All rights reserved.</p>
        </div>
    </footer>
    <script src="<?= base_url('assets/js/main.js') ?>"></script>

</body>
</html>
