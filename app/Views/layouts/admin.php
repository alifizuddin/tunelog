
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Admin | TuneLog') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>">
</head>

<body class="admin-dashboard-body">

    <a href="#admin-main-content" class="skip-to-content">Skip to content</a>

    <div class="admin-layout">

        <!-- Sidebar -->
        <aside class="admin-sidebar">

            <a href="<?= base_url('admin') ?>" class="admin-brand">
                TUNELOG<span>.</span>
            </a>

            <p class="sidebar-label">WORKSPACE</p>

            <nav class="admin-navigation">
                <a href="<?= base_url('admin') ?>">
                    DASHBOARD
                </a>

                <a href="<?= base_url('admin/reviews') ?>">REVIEWS</a>
                <a href="<?= base_url('admin/articles') ?>">ARTICLES</a>
                <a href="<?= base_url('admin/albums') ?>">ALBUMS</a>
                <a href="<?= base_url('admin/artists') ?>">ARTISTS</a>
                <a href="<?= base_url('admin/genres') ?>">GENRES</a>
            </nav>

            <div class="sidebar-bottom">
                <a href="<?= base_url('/') ?>" target="_blank">
                    VIEW WEBSITE ↗
                </a>

                <form action="<?= base_url('admin/logout') ?>" method="POST">
                    <?= csrf_field() ?>

                    <button type="submit" class="logout-btn">
                        LOG OUT →
                    </button>
                </form>
            </div>

        </aside>

        <!-- Main Content -->
        <main class="admin-main">

            <header class="admin-topbar">
                <div>
                    <p class="dashboard-label">TUNELOG / ADMIN</p>
                    <h1><?= esc($pageHeading ?? 'WORKSPACE.') ?></h1>
                </div>

                <div class="admin-user">
                    <span>ADMIN</span>
                    <strong>
                        <?= esc(session()->get('admin_username')) ?>
                    </strong>
                </div>
            </header>

            <!-- Dynamic Page Content -->
            <div class="admin-main-content" id="admin-main-content">
                <?= $this->renderSection('content') ?>
            </div>

            <footer class="admin-footer">
                TUNELOG ADMIN PANEL © <?= date('Y') ?>
            </footer>

        </main>

    </div>

    <?= $this->renderSection('scripts') ?>

</body>
</html>
