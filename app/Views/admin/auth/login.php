<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>">
</head>
<body class="admin-login-body">

    <main class="admin-login-container">

        <div class="admin-login-card">

            <a href="<?= base_url('/') ?>" class="admin-login-logo">
                TUNELOG<span>.</span>
            </a>

            <p class="admin-login-label">PRIVATE ADMINISTRATION</p>

            <h1>WELCOME<br>BACK.</h1>

            <p class="admin-login-description">
                Sign in to manage your music publication.
            </p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="login-error">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/authenticate') ?>" method="POST">

                <?= csrf_field() ?>

                <div class="login-form-group">
                    <label for="username">USERNAME</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username"
                        required
                        autocomplete="username"
                    >
                </div>

                <div class="login-form-group">
                    <label for="password">PASSWORD</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="login-submit-btn">
                    SIGN IN →
                </button>

            </form>

            <a href="<?= base_url('/') ?>" class="login-back-link">
                ← BACK TO TUNELOG
            </a>

        </div>

        <p class="admin-login-footer">
            TUNELOG © <?= date('Y') ?> · PRIVATE ACCESS ONLY
        </p>

    </main>

</body>
</html>
