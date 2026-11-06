<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">
    <div class="admin-form-container" style="text-align:center;">
        <p class="section-label">ARTIST ADDED</p>
        <h1><?= esc($artist['name']) ?></h1>
        <p>The artist has been added to TuneLog. You can return to your album tab and refresh the artist list.</p>

        <div class="admin-form-actions" style="justify-content:center;">
            <button type="button" class="admin-primary-btn" id="close-artist-tab-btn">CLOSE THIS TAB</button>
            <a href="<?= base_url('admin/artists') ?>" class="admin-secondary-btn">GO TO ARTISTS</a>
        </div>
    </div>
</div>

<script>
(function () {
    var payload = {
        type: 'tunelog:artist-created',
        id: <?= (int) $artist['id'] ?>,
        name: <?= json_encode($artist['name'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
    };

    try {
        if (window.opener && !window.opener.closed) {
            window.opener.postMessage(payload, window.location.origin);
        }
    } catch (e) {}

    var closeBtn = document.getElementById('close-artist-tab-btn');
    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            window.close();
            setTimeout(function () {
                window.location.href = <?= json_encode(base_url('admin/artists')) ?>;
            }, 150);
        });
    }
})();
</script>

<?= $this->endSection() ?>
