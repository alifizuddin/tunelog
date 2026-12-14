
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

    <title><?= esc($title ?? 'TuneLog') ?></title>
</head>

<body>

    <a href="#main-content" class="skip-to-content">Skip to content</a>

    <header>
        <div class="container navbar">
            <a href="<?= base_url('/') ?>" class="logo">
                TuneLog.
            </a>

            <nav>
                <ul class="nav-links">
                    <li><a href="<?= base_url('/') ?>">Home</a></li>
                    <li><a href="<?= base_url('reviews') ?>">Reviews</a></li>
                    <li><a href="<?= base_url('articles') ?>">Articles</a></li>
                    <li><a href="<?= base_url('artists') ?>">Artists</a></li>
                    <li><a href="<?= base_url('albums') ?>">Albums</a></li>
                    <li><a href="<?= base_url('about') ?>">About</a></li>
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
