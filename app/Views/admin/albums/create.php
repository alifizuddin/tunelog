<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-page">

    <div class="spotify-search-section"
        id="spotify-search"
        data-search-url="<?= esc(site_url('admin/spotify/search')) ?>"
        data-create-artist-url="<?= esc(site_url('admin/artists/create')) ?>"
        data-artists-options-url="<?= esc(site_url('admin/artists/options')) ?>">

        <div class="spotify-search-heading">
            <p class="section-label">SPOTIFY</p>
            <h2>FIND AN ALBUM</h2>
            <p>Search Spotify to find album information.</p>
        </div>

        <form id="spotify-search-form" class="spotify-search-form">
            <input
                type="text"
                id="spotify-search-input"
                placeholder="Search album or artist..."
                autocomplete="off"
                aria-label="Search Spotify albums"
            >

            <button type="submit" id="spotify-search-button" class="admin-primary-btn">
                SEARCH SPOTIFY
            </button>
        </form>

        <p id="spotify-search-message" aria-live="polite"></p>

        <div id="spotify-search-results" class="spotify-search-results"></div>

        <p class="spotify-attribution">
            Search results and album artwork provided by Spotify.
        </p>
    </div>


    <div class="admin-page-header">
        <div>
            <p class="section-label">CONTENT MANAGEMENT</p>
            <h1>ADD NEW ALBUM</h1>
            <p>Add an album to your TuneLog collection.</p>
        </div>

        <a href="<?= base_url('admin/albums') ?>" class="admin-primary-btn">
            ← BACK TO ALBUMS
        </a>
    </div>

    <div class="admin-form-container">

        <form action="<?= base_url('admin/albums/store') ?>" method="POST">


            <?php if (session()->has('errors')): ?>
    <div class="admin-error-message">
        <strong>PLEASE CHECK THE FOLLOWING:</strong>

        <ul>
            <?php foreach (session('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?= csrf_field() ?>

            <input type="hidden" name="spotify_album_id" id="spotify-album-id">

            <!-- Album Title -->
            <div class="admin-form-group">
                <label for="title">ALBUM TITLE</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= esc(old('title')) ?>"
                    placeholder="e.g. In Rainbows"
                    required
                >
            </div>

            <!-- Artist -->
            <div class="admin-form-group">
                <label for="artist-search-input">ARTIST</label>

                <div class="artist-search-wrapper">
                    <div class="combobox" id="artist-combobox">
                        <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <line x1="21" y1="21" x2="16.5" y2="16.5"></line>
                        </svg>

                        <input
                            type="text"
                            id="artist-search-input"
                            class="combobox-input"
                            placeholder="Search or add artist..."
                            autocomplete="off"
                            role="combobox"
                            aria-expanded="false"
                            aria-controls="artist-options-listbox"
                            aria-autocomplete="list"
                        >

                        <ul class="combobox-listbox" id="artist-options-listbox" role="listbox" hidden></ul>
                    </div>

                    <select id="artist_id" name="artist_id" class="combobox-native" tabindex="-1" aria-hidden="true">
                        <option value="">Select an artist</option>

                        <?php foreach ($artists as $artist): ?>
                            <option value="<?= esc($artist['id']) ?>" <?= (string) old('artist_id') === (string) $artist['id'] ? 'selected' : '' ?>>
                                <?= esc($artist['name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <small>
                    After adding an artist, use
                    <button type="button" id="refresh-artists-button" class="admin-inline-link-btn">REFRESH ARTIST LIST</button>
                    or reload this page.
                </small>
                <div id="artist-selection-message"
                     class="artist-selection-notice"
                     role="status"
                     aria-live="polite"
                     hidden></div>
            </div>

            <!-- Release Date -->
            <div class="admin-form-group">
                <label for="release_date">RELEASE DATE</label>

                <input
                    type="date"
                    id="release_date"
                    name="release_date"
                    value="<?= esc(old('release_date')) ?>"
                >
            </div>

            <!-- Record Label -->
            <div class="admin-form-group">
                <label for="label">RECORD LABEL</label>

                <input
                    type="text"
                    id="label"
                    name="label"
                    value="<?= esc(old('label')) ?>"
                    placeholder="e.g. XL Recordings"
                >
            </div>

            <!-- Genres -->
            <div class="admin-form-group">
                <label for="genre-search-input">GENRES</label>

                <div class="genre-search-wrapper">
                    <div class="combobox genre-combobox" id="genre-combobox">
                        <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <line x1="21" y1="21" x2="16.5" y2="16.5"></line>
                        </svg>

                        <input
                            type="text"
                            id="genre-search-input"
                            class="combobox-input"
                            placeholder="Search genres..."
                            autocomplete="off"
                            role="combobox"
                            aria-expanded="false"
                            aria-controls="genre-options-listbox"
                            aria-autocomplete="list"
                        >

                        <ul class="combobox-listbox" id="genre-options-listbox" role="listbox" hidden></ul>
                    </div>

                    <div class="genre-selected" id="genre-selected"></div>

                    <div id="genre-checkboxes" hidden>
                        <?php $oldGenres = old('genres') ?? []; ?>

                        <?php foreach ($genres as $genre): ?>
                            <input
                                type="checkbox"
                                name="genres[]"
                                value="<?= esc($genre['id']) ?>"
                                data-name="<?= esc($genre['name']) ?>"
                                <?= in_array((string) $genre['id'], array_map('strval', (array) $oldGenres), true) ? 'checked' : '' ?>
                            >
                        <?php endforeach; ?>
                    </div>
                </div>

                <small><span id="genre-selected-count">0</span> genre(s) selected</small>
            </div>

            <!-- Cover Image URL -->
            <div class="admin-form-group">
                <label for="cover_image">ALBUM COVER IMAGE URL</label>

                <input
                    type="url"
                    id="cover_image"
                    name="cover_image"
                    value="<?= esc(old('cover_image')) ?>"
                    placeholder="https://example.com/album-cover.jpg"
                >

                <small>Optional. Enter a direct link to an image.</small>
            </div>

            <!-- Submit -->
            <div class="admin-form-actions">
                <button type="submit" class="admin-primary-btn">
                    SAVE ALBUM →
                </button>

                <a href="<?= base_url('admin/albums') ?>">
                    CANCEL
                </a>
            </div>

        </form>

    </div>

</div>

<script>
    (function () {
        // ----- Artist combobox -----
        const combobox = document.getElementById('artist-combobox');
        const artistInput = document.getElementById('artist-search-input');
        const artistSelect = document.getElementById('artist_id');
        const listbox = document.getElementById('artist-options-listbox');

        if (combobox && artistInput && artistSelect && listbox) {
            let activeIndex = -1;

            const getOptions = () => Array.from(artistSelect.options).filter(o => o.value !== '');

            function openList() {
                listbox.hidden = false;
                combobox.classList.add('is-open');
                artistInput.setAttribute('aria-expanded', 'true');
            }

            function closeList() {
                listbox.hidden = true;
                combobox.classList.remove('is-open');
                artistInput.setAttribute('aria-expanded', 'false');
                activeIndex = -1;
            }

            function selectArtist(value, text) {
                artistSelect.value = value;
                artistSelect.dispatchEvent(new Event('change', { bubbles: true }));
                artistInput.value = text;
                closeList();
            }

            function renderList(filter) {
                const term = filter.trim().toLowerCase();
                const matches = getOptions().filter(o => o.textContent.toLowerCase().includes(term));

                listbox.replaceChildren();
                activeIndex = -1;

                if (matches.length === 0) {
                    const empty = document.createElement('li');
                    empty.className = 'combobox-empty';
                    empty.textContent = 'No artists found.';
                    listbox.appendChild(empty);
                } else {
                    matches.forEach(opt => {
                        const li = document.createElement('li');
                        li.className = 'combobox-option';
                        li.setAttribute('role', 'option');
                        li.dataset.value = opt.value;
                        li.textContent = opt.textContent;
                        li.addEventListener('mousedown', (e) => {
                            e.preventDefault();
                            selectArtist(opt.value, opt.textContent);
                        });
                        listbox.appendChild(li);
                    });
                }

                openList();
            }

            // Keep the text field in sync when the selection changes elsewhere
            // (e.g. a Spotify match or the refresh-artists flow).
            artistSelect.addEventListener('change', () => {
                const opt = artistSelect.options[artistSelect.selectedIndex];
                artistInput.value = opt && opt.value ? opt.textContent : '';
            });

            artistInput.addEventListener('focus', () => {
                const opt = artistSelect.options[artistSelect.selectedIndex];
                if (opt && opt.value && !artistInput.value) {
                    artistInput.value = opt.textContent;
                }
                renderList(artistInput.value);
            });

            artistInput.addEventListener('input', () => renderList(artistInput.value));

            artistInput.addEventListener('keydown', (e) => {
                const options = Array.from(listbox.querySelectorAll('.combobox-option'));

                if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (options.length === 0) return;
                    activeIndex += e.key === 'ArrowDown' ? 1 : -1;
                    if (activeIndex < 0) activeIndex = options.length - 1;
                    if (activeIndex >= options.length) activeIndex = 0;
                    options.forEach((o, i) => o.classList.toggle('is-active', i === activeIndex));
                    options[activeIndex].scrollIntoView({ block: 'nearest' });
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (activeIndex >= 0 && options[activeIndex]) {
                        options[activeIndex].dispatchEvent(new MouseEvent('mousedown'));
                    }
                } else if (e.key === 'Escape') {
                    closeList();
                }
            });

            document.addEventListener('click', (e) => {
                if (!combobox.contains(e.target)) closeList();
            });
        }

        // ----- Genre multi-select combobox -----
        const genreCombobox = document.getElementById('genre-combobox');
        const genreInput = document.getElementById('genre-search-input');
        const genreListbox = document.getElementById('genre-options-listbox');
        const genreSelected = document.getElementById('genre-selected');
        const genreCount = document.getElementById('genre-selected-count');
        const genreCheckboxes = Array.from(document.querySelectorAll('#genre-checkboxes input[name="genres[]"]'));

        if (genreCombobox && genreInput && genreListbox && genreSelected) {
            const checkedGenres = () => genreCheckboxes.filter(cb => cb.checked);

            function updateGenreCount() {
                if (genreCount) genreCount.textContent = checkedGenres().length;
            }

            function renderSelected() {
                genreSelected.replaceChildren();
                const checked = checkedGenres();

                if (checked.length === 0) {
                    const empty = document.createElement('p');
                    empty.className = 'genre-selected-empty';
                    empty.textContent = 'No genres selected yet.';
                    genreSelected.appendChild(empty);
                } else {
                    checked.forEach(cb => {
                        const chip = document.createElement('span');
                        chip.className = 'genre-selected-chip';
                        chip.append(document.createTextNode(cb.dataset.name));

                        const remove = document.createElement('button');
                        remove.type = 'button';
                        remove.className = 'genre-chip-remove';
                        remove.setAttribute('aria-label', 'Remove ' + cb.dataset.name);
                        remove.textContent = '\u00d7';
                        remove.addEventListener('click', () => {
                            cb.checked = false;
                            renderSelected();
                            renderList(genreInput.value);
                        });

                        chip.appendChild(remove);
                        genreSelected.appendChild(chip);
                    });
                }

                updateGenreCount();
            }

            function openGenreList() {
                genreListbox.hidden = false;
                genreCombobox.classList.add('is-open');
                genreInput.setAttribute('aria-expanded', 'true');
            }

            function closeGenreList() {
                genreListbox.hidden = true;
                genreCombobox.classList.remove('is-open');
                genreInput.setAttribute('aria-expanded', 'false');
            }

            function renderList(filter) {
                const term = filter.trim().toLowerCase();
                const matches = genreCheckboxes.filter(cb => cb.dataset.name.toLowerCase().includes(term));

                genreListbox.replaceChildren();

                if (matches.length === 0) {
                    const empty = document.createElement('li');
                    empty.className = 'combobox-empty';
                    empty.textContent = 'No genres found.';
                    genreListbox.appendChild(empty);
                } else {
                    matches.forEach(cb => {
                        const li = document.createElement('li');
                        li.className = 'combobox-option';
                        li.setAttribute('role', 'option');
                        li.dataset.value = cb.value;
                        li.textContent = cb.dataset.name;
                        if (cb.checked) li.classList.add('is-selected');

                        li.addEventListener('mousedown', (e) => {
                            e.preventDefault();
                            cb.checked = !cb.checked;
                            renderSelected();
                            renderList(genreInput.value);
                        });

                        genreListbox.appendChild(li);
                    });
                }

                openGenreList();
            }

            genreInput.addEventListener('focus', () => renderList(genreInput.value));
            genreInput.addEventListener('input', () => renderList(genreInput.value));

            genreInput.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeGenreList();
            });

            document.addEventListener('click', (e) => {
                if (!genreCombobox.contains(e.target)) closeGenreList();
            });

            renderSelected();
        }

        // ----- Require an artist before saving -----
        const form = document.querySelector('form[action*="albums/store"]');
        if (form && artistSelect && artistInput) {
            form.addEventListener('submit', (e) => {
                if (!artistSelect.value) {
                    e.preventDefault();
                    const msg = document.getElementById('artist-selection-message');
                    if (msg) {
                        msg.className = 'artist-selection-notice artist-selection-notice--warning';
                        msg.textContent = 'Please select an artist before saving.';
                        msg.hidden = false;
                    }
                    artistInput.focus();
                }
            });
        }
    })();
</script>

<script src="<?= base_url('assets/js/spotify-search.js') ?>"></script>
<?= $this->endSection() ?>
