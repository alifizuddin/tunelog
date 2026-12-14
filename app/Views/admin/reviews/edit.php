<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>EDIT REVIEW</h1>
            <p>Update your album review and publication details.</p>
        </div>
    </div>

    <div class="admin-form-container">

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="admin-error-message">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/reviews/update/' . $review['id']) ?>"
              method="POST">

            <?= csrf_field() ?>

            <div class="admin-form-group">
                <label>Album</label>

                <input
                    type="text"
                    value="<?= esc($album['title'] . ' - ' . $album['artist_name']) ?>"
                    disabled
                >

                <small>The associated album cannot be changed.</small>
            </div>

            <div class="admin-form-group">
                <label for="rating">Rating (0–10) *</label>

                <input
                    type="number"
                    id="rating"
                    name="rating"
                    min="0"
                    max="10"
                    step="0.1"
                    value="<?= esc(old('rating', $review['rating'])) ?>"
                    required
                >

                <small>The verdict is generated automatically from the rating.</small>
            </div>

            <div class="admin-form-group">
                <label for="verdict">Verdict</label>

                <input
                    type="text"
                    id="verdict"
                    value="<?= esc($review['verdict']) ?>"
                    disabled
                >
            </div>

            <div class="admin-form-group">
                <label for="headline">Headline</label>

                <input
                    type="text"
                    id="headline"
                    name="headline"
                    maxlength="255"
                    value="<?= esc(old('headline', $review['headline'] ?? '')) ?>"
                >
            </div>

            <div class="admin-form-group">
                <label for="content">Review Content *</label>

                <textarea
                    id="content"
                    name="content"
                    class="rich-text-editor"
                    rows="15"
                    data-rich-editor="review"
                ><?= esc((string) old('content', $review['content'] ?? '')) ?></textarea>
                <small>Use the editor for formatting. Links, headings, lists, and quotes are supported.</small>
            </div>

            <div class="admin-form-group">
                <label for="status">Publication Status *</label>

                <select id="status" name="status" required>

                    <option value="draft"
                        <?= old('status', $review['status']) === 'draft' ? 'selected' : '' ?>>
                        Draft
                    </option>

                    <option value="published"
                        <?= old('status', $review['status']) === 'published' ? 'selected' : '' ?>>
                        Published
                    </option>

                </select>
            </div>

            <div class="admin-form-actions">

                <a href="<?= base_url('admin/reviews') ?>"
                   class="admin-secondary-btn">
                    CANCEL
                </a>

                <button type="submit" class="admin-primary-btn">
                    SAVE CHANGES
                </button>

            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="<?= base_url('assets/js/rich-editor.js') ?>"></script>
<?= $this->endSection() ?>