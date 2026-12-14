<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AlbumModel;
use App\Models\ArtistModel;
use App\Models\GenreModel;
use App\Models\TrackModel;
use App\Libraries\SpotifyClient;

class AlbumManagement extends BaseController
{
    public function index()
    {
        $albumModel = new AlbumModel();
        $search     = trim((string) $this->request->getGet('q'));
        $perPage    = 15;

        $albumModel
            ->select('albums.*, artists.name AS artist_name')
            ->join('artists', 'artists.id = albums.artist_id')
            ->orderBy('albums.created_at', 'DESC');

        if ($search !== '') {
            $albumModel->groupStart()
                ->like('albums.title', $search)
                ->orLike('artists.name', $search)
                ->orLike('albums.label', $search)
                ->groupEnd();
        }

        $data = [
            'title'       => 'Manage Albums | TuneLog',
            'pageHeading' => 'MANAGE ALBUMS.',
            'albums'      => $albumModel->paginate($perPage, 'default'),
            'pager'       => $albumModel->pager,
            'search'      => $search,
            'total'       => $albumModel->pager ? $albumModel->pager->getTotal('default') : 0,
        ];

        return view('admin/albums/index', $data);
    }
    public function create()
    {
        $artistModel = new ArtistModel();
        $genreModel = new GenreModel();

        $data = [
            'title' => 'Add Album | TuneLog',
            'pageHeading' => 'ADD NEW ALBUM',
            'artists' => $artistModel->orderBy('name', 'ASC')->findAll(),
            'genres' => $genreModel->orderBy('name', 'ASC')->findAll(),
        ];

        return view('admin/albums/create', $data);
    }
    
public function store()
{
    helper('url');

    $rules = [
        'title' => 'required|max_length[255]',
        'artist_id' => 'required|is_natural_no_zero|is_not_unique[artists.id]',
        'release_date' => 'permit_empty|valid_date[Y-m-d]',
        'label' => 'permit_empty|max_length[255]',
        'cover_image' => 'permit_empty|valid_url_strict',
    ];

    // Validate the regular form fields.
    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $title = trim($this->request->getPost('title'));
    $artistId = (int) $this->request->getPost('artist_id');

    // Retrieve the selected genres.
    $genreIds = $this->request->getPost('genres') ?? [];

    if (!is_array($genreIds)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', ['genres' => 'Invalid genre selection.']);
    }

    $genreIds = array_unique($genreIds);

    // Make sure every genre ID is a positive integer.
    foreach ($genreIds as $genreId) {
        if (!ctype_digit((string) $genreId) || (int) $genreId < 1) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['genres' => 'Invalid genre selection.']);
        }
    }

    $genreIds = array_map('intval', $genreIds);

    // Confirm that all selected genres exist.
    $genreModel = new GenreModel();

    if (!empty($genreIds)) {
        $validGenreCount = $genreModel
            ->whereIn('id', $genreIds)
            ->countAllResults();

        if ($validGenreCount !== count($genreIds)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['genres' => 'One or more selected genres do not exist.']);
        }
    }

    // Retrieve artist information for slug generation.
    $artistModel = new ArtistModel();
    $artist = $artistModel->find($artistId);

    if (!$artist) {
        return redirect()->back()
            ->withInput()
            ->with('errors', ['artist_id' => 'Selected artist does not exist.']);
    }

    // Generate a URL-friendly slug.
    $slug = url_title($title . '-' . $artist['name'], '-', true);

    // Prevent duplicate album slugs.
    $albumModel = new AlbumModel();

    if ($albumModel->where('slug', $slug)->first()) {
        return redirect()->back()
            ->withInput()
            ->with('errors', ['title' => 'This album already exists for this artist.']);
    }

    // Prepare album data.
    $albumData = [
        'artist_id' => $artistId,
        'title' => $title,
        'slug' => $slug,
        'release_date' => $this->request->getPost('release_date') ?: null,
        'label' => trim($this->request->getPost('label')) ?: null,
        'cover_image' => trim($this->request->getPost('cover_image')) ?: null,
        'spotify_album_id' => trim((string) $this->request->getPost('spotify_album_id')) ?: null,
    ];

    // Save album and genre relationships together.
    $db = \Config\Database::connect();
    $db->transBegin();

    $albumId = $albumModel->insert($albumData);

    if (!$albumId) {
        $db->transRollback();

        return redirect()->back()
            ->withInput()
            ->with('errors', ['database' => 'Unable to create the album.']);
    }

    // Insert selected genres into the junction table.
    if (!empty($genreIds)) {
        $genreRows = [];

        foreach ($genreIds as $genreId) {
            $genreRows[] = [
                'album_id' => $albumId,
                'genre_id' => $genreId,
            ];
        }

        $db->table('album_genres')->insertBatch($genreRows);
    }

    // Check whether every database operation succeeded.
    if (!$db->transStatus()) {
        $db->transRollback();

        return redirect()->back()
            ->withInput()
            ->with('errors', ['database' => 'Unable to save the album and its genres.']);
    }

    $db->transCommit();

    // Fetch and store tracks from Spotify (non-fatal if it fails).
    $spotifyAlbumId = $albumData['spotify_album_id'];
    if (!empty($spotifyAlbumId)) {
        try {
            $spotify = new SpotifyClient();
            $tracks = $spotify->getAlbumTracks($spotifyAlbumId);
            $this->_persistTracks((int) $albumId, $tracks);
        } catch (\Throwable $e) {
            log_message(
                'error',
                'Failed to fetch tracks for album ' . $albumId . ': ' . $e->getMessage()
            );
        }
    }

    return redirect()->to('/admin/albums')
        ->with('success', 'Album successfully created!');
}
public function edit($id)
{
    $albumModel = new AlbumModel();
    $artistModel = new ArtistModel();
    $genreModel = new GenreModel();

    // Find the album
    $album = $albumModel->find($id);

    if (!$album) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
            'Album not found.'
        );
    }

    // Find the album's existing genre IDs
    $db = \Config\Database::connect();

    $selectedGenres = $db->table('album_genres')
        ->where('album_id', $id)
        ->get()
        ->getResultArray();

    $selectedGenreIds = array_column($selectedGenres, 'genre_id');

    $data = [
        'title' => 'Edit Album | TuneLog',
        'pageHeading' => 'EDIT ALBUM.',
        'album' => $album,
        'artists' => $artistModel->orderBy('name', 'ASC')->findAll(),
        'genres' => $genreModel->orderBy('name', 'ASC')->findAll(),
        'selectedGenreIds' => $selectedGenreIds,
    ];

    return view('admin/albums/edit', $data);
}
public function update($id)
{
    $albumModel = new AlbumModel();
    $genreModel = new GenreModel();
    $db = \Config\Database::connect();

    // Check whether the album exists
    $album = $albumModel->find($id);

    if (!$album) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
            'Album not found.'
        );
    }

    // Validate the submitted form
    $rules = [
        'title' => 'required|max_length[255]',
        'artist_id' => 'required|is_natural_no_zero|is_not_unique[artists.id]',
        'release_date' => 'permit_empty|valid_date[Y-m-d]',
        'label' => 'permit_empty|max_length[255]',
        'cover_image' => 'permit_empty|valid_url_strict',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    // Validate genre selections
    $genreIds = $this->request->getPost('genres') ?? [];

    if (!is_array($genreIds)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', ['genres' => 'Invalid genre selection.']);
    }

    $genreIds = array_unique($genreIds);

    foreach ($genreIds as $genreId) {
        if (!ctype_digit((string) $genreId) || (int) $genreId < 1) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['genres' => 'Invalid genre selection.']);
        }
    }

    $genreIds = array_map('intval', $genreIds);

    if (!empty($genreIds)) {
        $validGenreCount = $genreModel
            ->whereIn('id', $genreIds)
            ->countAllResults();

        if ($validGenreCount !== count($genreIds)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['genres' => 'One or more selected genres do not exist.']);
        }
    }

    // Prepare updated album information
    $albumData = [
        'title' => trim($this->request->getPost('title')),
        'artist_id' => (int) $this->request->getPost('artist_id'),
        'release_date' => $this->request->getPost('release_date') ?: null,
        'label' => trim($this->request->getPost('label')) ?: null,
        'cover_image' => trim($this->request->getPost('cover_image')) ?: null,
        'spotify_album_id' => trim((string) $this->request->getPost('spotify_album_id')) ?: null,
    ];

    // Start database transaction
    $db->transBegin();

    // Fetch tracks from Spotify if a Spotify album ID is provided.
    // If fetching fails, existing tracks are left untouched.
    $spotifyAlbumId = $albumData['spotify_album_id'];
    $tracksFetched = false;
    $tracks = [];

    if (!empty($spotifyAlbumId)) {
        try {
            $spotify = new SpotifyClient();
            $tracks = $spotify->getAlbumTracks($spotifyAlbumId);
            $tracksFetched = true;
        } catch (\Throwable $e) {
            log_message(
                'error',
                'Failed to fetch tracks for album ' . $id . ': ' . $e->getMessage()
            );
        }
    }

    // Update the album
    if (!$albumModel->update($id, $albumData)) {
        $db->transRollback();

        return redirect()->back()
            ->withInput()
            ->with('errors', ['database' => 'Unable to update the album.']);
    }

    // Remove the album's previous genre relationships
    $db->table('album_genres')
        ->where('album_id', $id)
        ->delete();

    // Insert the newly selected genres
    if (!empty($genreIds)) {
        $genreRows = [];

        foreach ($genreIds as $genreId) {
            $genreRows[] = [
                'album_id' => $id,
                'genre_id' => $genreId,
            ];
        }

        $db->table('album_genres')->insertBatch($genreRows);
    }

    // Replace tracks if they were successfully fetched.
    if ($tracksFetched) {
        $db->table('tracks')
            ->where('album_id', $id)
            ->delete();

        if (!empty($tracks)) {
            $trackRows = [];

            foreach ($tracks as $track) {
                $trackRows[] = [
                    'album_id' => $id,
                    'spotify_track_id' => $track['spotify_track_id'],
                    'track_number' => $track['track_number'],
                    'name' => $track['name'],
                    'duration_ms' => $track['duration_ms'],
                    'is_playable' => $track['is_playable'],
                ];
            }

            $db->table('tracks')->insertBatch($trackRows);
        }
    }

    // Check whether all database operations succeeded
    if (!$db->transStatus()) {
        $db->transRollback();

        return redirect()->back()
            ->withInput()
            ->with('errors', ['database' => 'Unable to save the album changes.']);
    }

    $db->transCommit();

    return redirect()->to('/admin/albums')
        ->with('success', 'Album successfully updated!');
}
    public function delete($id)
    {
        $albumModel = new AlbumModel();

        // Check whether the album exists
        $album = $albumModel->find($id);

        if (!$album) {
            return redirect()->to('/admin/albums')
                ->with('error', 'Album not found.');
        }

        $db = \Config\Database::connect();

        // Check whether the album has an associated review
        $reviewExists = $db->table('reviews')
            ->where('album_id', $id)
            ->countAllResults() > 0;

        if ($reviewExists) {
            return redirect()->to('/admin/albums')
                ->with('error', 'This album cannot be deleted because it has an associated review.');
        }

        // Delete album and its related records (tracks then genres, then the album itself)
        $db->transBegin();

        $db->table('tracks')
            ->where('album_id', $id)
            ->delete();

        $db->table('album_genres')
            ->where('album_id', $id)
            ->delete();

        $albumModel->delete($id);

        if (!$db->transStatus()) {
            $db->transRollback();

            return redirect()->to('/admin/albums')
                ->with('error', 'Unable to delete the album.');
        }

        $db->transCommit();

        return redirect()->to('/admin/albums')
            ->with('success', 'Album successfully deleted!');
        }

    public function bulkAction()
    {
        $action = $this->request->getPost('action');
        $ids = $this->request->getPost('ids');

        if (!is_array($ids) || empty($ids)) {
            return redirect()->back()
                ->with('error', 'No albums were selected.');
        }

        $ids = array_filter(array_map('intval', $ids));

        if (empty($ids)) {
            return redirect()->back()
                ->with('error', 'No valid albums were selected.');
        }

        if ($action !== 'delete') {
            return redirect()->back()
                ->with('error', 'Invalid bulk action.');
        }

        $db = \Config\Database::connect();
        $albumModel = new AlbumModel();

        $deleted = 0;
        $skipped = 0;

        $db->transBegin();

        foreach ($ids as $id) {
            $reviewExists = $db->table('reviews')
                ->where('album_id', $id)
                ->countAllResults() > 0;

            if ($reviewExists) {
                $skipped++;
                continue;
            }

            $db->table('tracks')->where('album_id', $id)->delete();
            $db->table('album_genres')->where('album_id', $id)->delete();

            if ($albumModel->delete($id)) {
                $deleted++;
            } else {
                $skipped++;
            }
        }

        if (!$db->transStatus()) {
            $db->transRollback();

            return redirect()->back()
                ->with('error', 'Failed to delete the selected albums.');
        }

        $db->transCommit();

        $message = "$deleted album(s) deleted successfully.";
        if ($skipped > 0) {
            $message .= " $skipped skipped (have an associated review or could not be deleted).";
        }

        return redirect()->to('/admin/albums')
            ->with('success', $message);
    }

    /**
     * Backfill Spotify album ID and tracks for a single existing album.
     */
    public function backfill($id)
    {
        $db = \Config\Database::connect();

        $album = $db->table('albums')
            ->select('albums.*, artists.name AS artist_name')
            ->join('artists', 'artists.id = albums.artist_id')
            ->where('albums.id', $id)
            ->get()
            ->getFirstRow('array');

        if (!$album) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Album not found.',
                ]);
            }

            return redirect()->to('/admin/albums')
                ->with('error', 'Album not found.');
        }

        if (!empty($album['spotify_album_id'])) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This album already has a Spotify album ID.',
                ]);
            }

            return redirect()->to('/admin/albums')
                ->with('info', 'This album already has a Spotify album ID.');
        }

        $spotify = new SpotifyClient();
        $query = trim($album['title'] . ' ' . $album['artist_name']);

        try {
            $results = $spotify->searchAlbums($query, 5);

            if (empty($results)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => "No Spotify match found for '{$album['title']}'.",
                    ]);
                }

                return redirect()->to('/admin/albums')
                    ->with('error', "No Spotify match found for '{$album['title']}'.");
            }

            $spotifyAlbumId = $results[0]['id'] ?? null;

            if (!$spotifyAlbumId) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => "No Spotify match found for '{$album['title']}'.",
                    ]);
                }

                return redirect()->to('/admin/albums')
                    ->with('error', "No Spotify match found for '{$album['title']}'.");
            }

            $db->table('albums')
                ->where('id', $id)
                ->update(['spotify_album_id' => $spotifyAlbumId]);

            $tracks = $spotify->getAlbumTracks($spotifyAlbumId);

            $db->table('tracks')->where('album_id', $id)->delete();

            $trackCount = 0;

            if (!empty($tracks)) {
                $trackRows = [];

                foreach ($tracks as $track) {
                    $trackRows[] = [
                        'album_id' => $id,
                        'spotify_track_id' => $track['spotify_track_id'],
                        'track_number' => $track['track_number'],
                        'name' => $track['name'],
                        'duration_ms' => $track['duration_ms'],
                        'is_playable' => $track['is_playable'],
                    ];
                    $trackCount++;
                }

                $db->table('tracks')->insertBatch($trackRows);
            }

            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => "Backfilled '{$album['title']}' with {$spotifyAlbumId} and {$trackCount} track(s).",
                ]);
            }

            return redirect()->to('/admin/albums')
                ->with('success', "Backfilled '{$album['title']}' with {$spotifyAlbumId} and " . count($tracks) . " track(s).");
        } catch (\Throwable $e) {
            log_message(
                'error',
                'Backfill failed for album ' . $id . ': ' . $e->getMessage()
            );

            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Backfill failed: ' . $e->getMessage(),
                ]);
            }

            return redirect()->to('/admin/albums')
                ->with('error', 'Backfill failed: ' . $e->getMessage());
        }
    }

    /**
     * Replace all tracks for an album.
     */
    private function _persistTracks(int $albumId, array $tracks): void
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        $db->table('tracks')->where('album_id', $albumId)->delete();

        if (!empty($tracks)) {
            $trackRows = [];

            foreach ($tracks as $track) {
                $trackRows[] = [
                    'album_id' => $albumId,
                    'spotify_track_id' => $track['spotify_track_id'],
                    'track_number' => $track['track_number'],
                    'name' => $track['name'],
                    'duration_ms' => $track['duration_ms'],
                    'is_playable' => $track['is_playable'],
                ];
            }

            $db->table('tracks')->insertBatch($trackRows);
        }
        if (!$db->transStatus()) {
            $db->transRollback();
        } else {
            $db->transCommit();
        }
    }
}
