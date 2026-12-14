<?php

namespace App\Controllers;

use App\Models\AlbumModel;
use App\Models\TrackModel;
use Config\Database;
use CodeIgniter\Exceptions\PageNotFoundException;

class AlbumController extends BaseController
{
    protected $albumModel;

    public function __construct()
    {
        $this->albumModel = new AlbumModel();
    }

    public function index()
{
    // Get filter values from the URL.
    $db = Database::connect();
    $search = trim($this->request->getGet('search') ?? '');
    $genre = $this->request->getGet('genre') ?? '';
    $year = $this->request->getGet('year') ?? '';

    // Start building the album query.
    $builder = $this->albumModel
        ->select([
            'albums.id',
            'albums.title',
            'albums.slug',
            'albums.release_date',
            'albums.cover_image',
            'artists.name AS artist_name',
        ])
        ->join('artists', 'artists.id = albums.artist_id');

    // Search by album title or artist name.
    if ($search !== '') {
        $builder
            ->groupStart()
                ->like('albums.title', $search)
                ->orLike('artists.name', $search)
            ->groupEnd();
    }

    // Filter by genre.
    if ($genre !== '') {
        $builder
            ->join('album_genres', 'album_genres.album_id = albums.id')
            ->join('genres', 'genres.id = album_genres.genre_id')
            ->where('genres.slug', $genre);
    }

    // Filter by release year.
    if (preg_match('/^\d{4}$/', $year)) {
        $builder
            ->where('albums.release_date >=', $year . '-01-01')
            ->where('albums.release_date <=', $year . '-12-31');
    }

    service('pager')->only(['search', 'genre', 'year']);

    $albums = $builder
        ->distinct()
        ->orderBy('albums.title', 'ASC')
        ->paginate(9, 'albums');

    // Retrieve available genres for the dropdown.
    $genres = $db
        ->table('genres')
        ->orderBy('name', 'ASC')
        ->get()
        ->getResultArray();

    // Retrieve available release years.
    $years = $db
        ->table('albums')
        ->select('YEAR(release_date) AS release_year', false)
        ->where('release_date IS NOT NULL')
        ->groupBy('release_year')
        ->orderBy('release_year', 'DESC')
        ->get()
        ->getResultArray();

    $data = [
        'title' => 'Album Archive | TuneLog',
        'albums' => $albums,
        'pager' => $this->albumModel->pager,
        'genres' => $genres,
        'years' => $years,
        'search' => $search,
        'selectedGenre' => $genre,
        'selectedYear' => $year,
    ];

    return view('albums/index', $data);
}
public function show($slug)
{
    $db = Database::connect();

    // Retrieve the album and its artist.
    $album = $this->albumModel
        ->select([
            'albums.id',
            'albums.title',
            'albums.slug',
            'albums.release_date',
            'albums.cover_image',
            'albums.label',
            'artists.id AS artist_id',
            'artists.name AS artist_name',
            'artists.slug AS artist_slug',
            'artists.image AS artist_image',
            'artists.bio AS artist_bio',
        ])
        ->join('artists', 'artists.id = albums.artist_id')
        ->where('albums.slug', $slug)
        ->first();

    // Return a 404 page if the album does not exist.
    if (!$album) {
        throw PageNotFoundException::forPageNotFound();
    }

    // Retrieve the album's associated genres.
    $genres = $db
        ->table('genres')
        ->select('genres.name, genres.slug')
        ->join(
            'album_genres',
            'album_genres.genre_id = genres.id'
        )
        ->where('album_genres.album_id', $album['id'])
        ->orderBy('genres.name', 'ASC')
        ->get()
        ->getResultArray();

    // Retrieve the album's published review, if available.
    $review = $db
        ->table('reviews')
        ->select('id, rating, verdict, published_at')
        ->where('album_id', $album['id'])
        ->where('status', 'published')
        ->get()
        ->getRowArray();

    // Retrieve the album's tracklist.
    $trackModel = new TrackModel();
    $tracks     = $trackModel->getByAlbum((int) $album['id']);

    $totalDurationMs = 0;

    foreach ($tracks as $track) {
        $totalDurationMs += (int) ($track['duration_ms'] ?? 0);
    }

    // Count the artist's full catalogue for the artist preview card.
    $artistAlbumCount = $db
        ->table('albums')
        ->where('artist_id', $album['artist_id'])
        ->countAllResults();

    $data = [
        'title'            => $album['title'] . ' | TuneLog',
        'album'            => $album,
        'genres'           => $genres,
        'review'           => $review,
        'tracks'           => $tracks,
        'trackCount'       => count($tracks),
        'totalDurationMs'  => $totalDurationMs,
        'artistAlbumCount' => $artistAlbumCount,
    ];

    return view('albums/show', $data);
}
}