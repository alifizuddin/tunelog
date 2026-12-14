
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>ADD NEW ARTICLE</h1>
            <p>Write and publish your latest music thoughts.</p>
        </div>
        <a href="<?= base_url('admin/articles') ?>" class="admin-primary-btn">
            ← BACK TO ARTICLES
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

        <form action="<?= base_url('admin/articles/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="admin-form-group">
                <label for="title">ARTICLE TITLE</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= esc(old('title')) ?>"
                    placeholder="Enter article title"
                    required
                >
            </div>

            <div class="admin-form-group">
                <label for="category">CATEGORY</label>
                <input
                    type="text"
                    id="category"
                    name="category"
                    value="<?= esc(old('category')) ?>"
                    placeholder="e.g. MUSIC ESSAY, OPINION, RANKING"
                >
            </div>

            <div class="admin-form-group">
                <label for="excerpt">EXCERPT</label>
                <textarea
                    id="excerpt"
                    name="excerpt"
                    rows="3"
                    placeholder="A short introduction to your article..."
                ><?= esc(old('excerpt')) ?></textarea>
            </div>

            <div class="admin-form-group">
                <label for="cover_image">COVER IMAGE URL</label>
                <input
                    type="url"
                    id="cover_image"
                    name="cover_image"
                    value="<?= esc(old('cover_image')) ?>"
                    placeholder="https://example.com/image.jpg"
                >
                <small>Optional. Enter a direct link to an image.</small>
            </div>

            <div class="admin-form-group">
                <label for="content">ARTICLE CONTENT</label>
                <textarea
                    id="content"
                    name="content"
                    class="rich-text-editor"
                    rows="15"
                    placeholder="Start writing your article..."
                    data-rich-editor="article"
                ><?= esc((string) old('content')) ?></textarea>
                <small>Use the editor for formatting. Links, headings, lists, and quotes are supported.</small>
            </div>

            <div class="admin-form-group">
                <label for="status">PUBLICATION STATUS</label>
                <select id="status" name="status" required>
                    <option value="draft" <?= old('status', 'draft') === 'draft' ? 'selected' : '' ?>>
                        Draft
                    </option>
                    <option value="published" <?= old('status') === 'published' ? 'selected' : '' ?>>
                        Published
                    </option>
                </select>
            </div>

            <div class="admin-form-actions">
                <a href="<?= base_url('admin/articles') ?>" class="admin-secondary-btn">
                    CANCEL
                </a>
                <button type="submit" class="admin-primary-btn">
                    SAVE ARTICLE →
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
