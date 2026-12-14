<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>ADD NEW REVIEW</h1>
            <p>Write and publish a new album review.</p>
        </div>
        <a href="<?= base_url('admin/reviews') ?>" class="admin-primary-btn">
            ← BACK TO REVIEWS
        </a>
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

        <?php if (empty($albums)): ?>

            <div class="admin-error-message">
                All existing albums already have reviews.
                Add another album before creating a new review.
            </div>

        <?php else: ?>

            <form action="<?= base_url('admin/reviews/store') ?>" method="POST">

                <?= csrf_field() ?>

                <div class="admin-form-group">
                    <label for="album_id">Album *</label>

                    <select id="album_id" name="album_id" required>
                        <option value="">Select Album</option>

                        <?php foreach ($albums as $album): ?>
                            <option
                                value="<?= $album['id'] ?>"
                                <?= old('album_id') == $album['id'] ? 'selected' : '' ?>
                            >
                                <?= esc($album['title']) ?> -
                                <?= esc($album['artist_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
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
                        value="<?= esc(old('rating')) ?>"
                        placeholder="e.g. 9.5"
                        required
                    >

                    <small>The verdict is generated automatically from the rating.</small>
                </div>

                <div class="admin-form-group">
                    <label for="headline">Headline</label>

                    <input
                        type="text"
                        id="headline"
                        name="headline"
                        maxlength="255"
                        value="<?= esc(old('headline')) ?>"
                        placeholder="e.g. A reckless, tender leap forward that never loses the hook"
                    >
                </div>

                <div class="admin-form-group">
                    <label for="content">Review Content *</label>

                    <textarea
                        id="content"
                        name="content"
                        class="rich-text-editor"
                        rows="15"
                        placeholder="Write your album review here..."
                        data-rich-editor="review"
                    ><?= esc((string) old('content')) ?></textarea>
                    <small>Use the editor for formatting. Links, headings, lists, and quotes are supported.</small>
                </div>

                <div class="admin-form-group">
                    <label for="status">Publication Status *</label>

                    <select id="status" name="status" required>
                        <option value="draft"
                            <?= old('status', 'draft') === 'draft' ? 'selected' : '' ?>>
                            Draft
                        </option>

                        <option value="published"
                            <?= old('status') === 'published' ? 'selected' : '' ?>>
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
                        SAVE REVIEW
                    </button>
                </div>

            </form>

        <?php endif; ?>

    </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="<?= base_url('assets/js/rich-editor.js') ?>"></script>
<?= $this->endSection() ?>