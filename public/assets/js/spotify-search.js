document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('spotify-search');

    // Only run on pages containing the Spotify search interface.
    if (!container) return;

    const form = document.getElementById('spotify-search-form');
    const input = document.getElementById('spotify-search-input');
    const button = document.getElementById('spotify-search-button');
    const message = document.getElementById('spotify-search-message');
    const resultsContainer = document.getElementById('spotify-search-results');
    const artistSelectionMessage = document.getElementById('artist-selection-message');
    const refreshArtistsButton = document.getElementById('refresh-artists-button');

    const searchUrl = container.dataset.searchUrl;
    const artistsOptionsUrl = container.dataset.artistsOptionsUrl;
    const artistField = document.querySelector('select[name="artist_id"]');

    function showArtistNotice(text, actionLink = null, type = 'warning') {
        if (!artistSelectionMessage) return;

        artistSelectionMessage.replaceChildren();
        artistSelectionMessage.className = `artist-selection-notice artist-selection-notice--${type}`;
        artistSelectionMessage.append(document.createTextNode(text));

        if (actionLink) {
            artistSelectionMessage.append(' ');
            artistSelectionMessage.appendChild(actionLink);
        }

        artistSelectionMessage.hidden = false;
    }

    function clearArtistNotice() {
        if (!artistSelectionMessage) return;
        artistSelectionMessage.replaceChildren();
        artistSelectionMessage.hidden = true;
    }

    artistField?.addEventListener('change', clearArtistNotice);

    async function refreshArtistOptions(selectId = null, selectName = null) {
        if (!artistsOptionsUrl) return;

        const artistField = document.querySelector('select[name="artist_id"]');
        if (!artistField) return;

        const currentValue = artistField.value;

        try {
            const response = await fetch(artistsOptionsUrl, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error();

            const previous = artistField.value;
            artistField.replaceChildren();

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Select an artist';
            artistField.appendChild(placeholder);

            data.artists.forEach((artist) => {
                const option = document.createElement('option');
                option.value = String(artist.id);
                option.textContent = artist.name;
                artistField.appendChild(option);
            });

            if (selectId && artistField.querySelector(`option[value="${CSS.escape(String(selectId))}"]`)) {
                artistField.value = String(selectId);
            } else if (selectName) {
                const target = selectName.trim().toLowerCase();
                const match = Array.from(artistField.options).find(
                    (option) => option.textContent.trim().toLowerCase() === target
                );
                if (match) artistField.value = match.value;
                else if (currentValue) artistField.value = currentValue;
            } else if (previous) {
                artistField.value = previous;
            }
        } catch (e) {
            // Keep the existing options if refresh fails.
        }
    }

    if (refreshArtistsButton) {
        refreshArtistsButton.addEventListener('click', () => {
            refreshArtistOptions(null, container.dataset.pendingArtist || null);
        });
    }

    window.addEventListener('message', (event) => {
        if (event.origin !== window.location.origin) return;
        const data = event.data;
        if (!data || data.type !== 'tunelog:artist-created') return;

        refreshArtistOptions(data.id, data.name || container.dataset.pendingArtist || null).then(() => {
            delete container.dataset.pendingArtist;
            const artistField = document.querySelector('select[name="artist_id"]');
            if (artistField && String(artistField.value) === String(data.id)) {
                showArtistNotice(`Artist added: ${data.name}. You can save the album now.`, null, 'success');
            } else {
                showArtistNotice(`Artist added: ${data.name}. Select it from the artist list if needed.`, null, 'success');
            }
        });
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const query = input.value.trim();

        if (!query) {
            message.textContent = 'Please enter an album or artist name.';
            resultsContainer.replaceChildren();
            return;
        }

        button.disabled = true;
        button.textContent = 'SEARCHING...';
        message.textContent = 'Searching Spotify...';
        resultsContainer.replaceChildren();

        try {
            const url = `${searchUrl}?q=${encodeURIComponent(query)}`;

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Search failed.');
            }

            if (data.albums.length === 0) {
                message.textContent = 'No albums found.';
                return;
            }

            message.textContent = `${data.albums.length} albums found.`;

            data.albums.forEach((album) => {
                
                const card = document.createElement('div');
                card.className = 'spotify-result-card';

                // Album artwork.
                if (album.image) {
                    const image = document.createElement('img');
                    image.src = album.image;
                    image.alt = `${album.name} album artwork`;
                    image.loading = 'lazy';
                    card.appendChild(image);
                }

                // Album information.
                const info = document.createElement('div');
                info.className = 'spotify-result-info';

                const title = document.createElement('h3');
                title.textContent = album.name;

                const artist = document.createElement('p');
                artist.textContent = album.artists.join(', ');

                const release = document.createElement('p');
                release.textContent = `Released: ${album.release_date || 'Unknown'}`;

                info.append(title, artist, release);

                // Spotify link.
                const link = document.createElement('a');
                link.href = album.spotify_url;
                link.textContent = 'Open on Spotify';
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.className = 'spotify-result-link';

                info.appendChild(link);

// Use This Album button.
const useButton = document.createElement('button');

useButton.type = 'button';
useButton.textContent = 'USE THIS ALBUM';
useButton.className = 'spotify-use-result-button';

useButton.addEventListener('click', () => {
    const titleField = document.querySelector(
        'input[name="title"]'
    );

    const artistField = document.querySelector(
        'select[name="artist_id"]'
    );

    const releaseDateField = document.querySelector(
        'input[name="release_date"]'
    );

    const coverImageField = document.querySelector(
        'input[name="cover_image"]'
    );

    // Populate album title.
    if (titleField) {
        titleField.value = album.name;
    }

    // Populate the album artwork URL.
    if (coverImageField && album.image) {
        coverImageField.value = album.image;
    }

    // Store the Spotify album ID so tracks can be fetched on save.
    const spotifyAlbumIdField = document.getElementById('spotify-album-id');
    if (spotifyAlbumIdField && album.id) {
        spotifyAlbumIdField.value = album.id;
    }

    // Match the Spotify artist with an existing TuneLog artist.
    let artistMatched = false;
    let artistLink = null;

    if (artistField && album.artists.length > 0) {
        const spotifyArtist = album.artists[0].trim().toLowerCase();

        const matchingOption = Array.from(artistField.options)
            .find(option =>
                option.textContent.trim().toLowerCase() === spotifyArtist
            );

        if (matchingOption) {
            artistField.value = matchingOption.value;
            artistField.dispatchEvent(new Event('change', {
                bubbles: true
            }));

            artistMatched = true;
        }
    }

    if (!artistMatched && album.artists.length > 0) {
        const artistName = album.artists[0].trim();
        container.dataset.pendingArtist = artistName;

        artistLink = document.createElement('a');
        const createUrl = new URL(container.dataset.createArtistUrl, window.location.origin);
        createUrl.searchParams.set('name', artistName);
        createUrl.searchParams.set('from', 'album');
        artistLink.href = createUrl.toString();
        artistLink.textContent = 'ADD ARTIST IN TUNELOG';
        artistLink.target = '_blank';
        artistLink.rel = 'noopener noreferrer';
        artistLink.className = 'spotify-add-artist-link';
    } else {
        delete container.dataset.pendingArtist;
        clearArtistNotice();
    }

    // Populate release date only when Spotify provides an exact date.
    let dateMatched = false;

    if (
        releaseDateField &&
        album.release_date_precision === 'day' &&
        /^\d{4}-\d{2}-\d{2}$/.test(album.release_date)
    ) {
        releaseDateField.value = album.release_date;
        dateMatched = true;
    }

    let resultMessage = `Selected: ${album.name}.`;
    if (!dateMatched) {
        resultMessage += ' Release date needs manual verification.';
    }

    message.textContent = resultMessage;

    if (!artistMatched && album.artists.length > 0) {
        showArtistNotice(
            `Artist "${album.artists[0]}" not found in TuneLog. Add the artist to continue.`,
            artistLink
        );
    }

    // Bring the user to the field that needs attention.
    const nextField = artistMatched ? titleField : artistField;
    nextField?.scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });
});

info.appendChild(useButton);

card.appendChild(info);
resultsContainer.appendChild(card);
            });


        } catch (error) {
            message.textContent = error.message || 'Unable to search Spotify.';
        } finally {
            button.disabled = false;
            button.textContent = 'SEARCH SPOTIFY';
        }
    });
});
