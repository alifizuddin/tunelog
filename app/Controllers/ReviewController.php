<?php

namespace App\Controllers;

use App\Models\ReviewModel;
use App\Models\TrackModel;
use Config\Database;

class ReviewController extends BaseController
{
    protected $reviewModel;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
    }

    public function index()
    {
        // Get filter values from the URL.
        $search = trim($this->request->getGet('search') ?? '');

        // Start building the review query.
        $builder = $this->reviewModel
            ->select([
                'reviews.id',
                'reviews.rating',
                'reviews.verdict',
                'reviews.published_at',
                'albums.title AS album_title',
                'albums.slug AS album_slug',
                'albums.release_date',
                'albums.cover_image',
                'artists.name AS artist_name',
            ])
            ->join('albums', 'albums.id = reviews.album_id')
            ->join('artists', 'artists.id = albums.artist_id')
            ->where('reviews.status', 'published');

        // Search by album title or artist name.
        if ($search !== '') {
            $builder
                ->groupStart()
                ->like('albums.title', $search)
                ->orLike('artists.name', $search)
                ->groupEnd();
        }

        service('pager')->only(['search']);

        $reviews = $builder
            ->orderBy('reviews.published_at', 'DESC')
            ->paginate(9, 'reviews');

        $data = [
            'title' => 'Album Reviews | TuneLog',
            'reviews' => $reviews,
            'pager' => $this->reviewModel->pager,
            'search' => $search,
        ];

        return view('reviews/index', $data);
    }
    public function show ($slug)
    {
        $review = $this->reviewModel
            ->select([
                'reviews.id',
                'reviews.rating',
                'reviews.verdict',
                'reviews.headline',
                'reviews.content',
                'reviews.published_at',
                'albums.id AS album_id',
                'albums.title AS album_title',
                'albums.slug AS album_slug',
                'albums.release_date',
                'albums.label',
                'albums.cover_image',
                'artists.name AS artist_name',
            ])
            ->join('albums', 'albums.id = reviews.album_id')
            ->join('artists', 'artists.id = albums.artist_id')
            ->where('reviews.status', 'published')
            ->where('albums.slug', $slug)
            ->first();

        if (!$review) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Review for album with slug '$slug' not found.");
        }

        // Fetch tracks for this album, if any have been stored.
        $trackModel = new TrackModel();
        $tracks = $trackModel->getByAlbum((int) $review['album_id']);

        // Fetch the album's associated genres.
        $genresDb = Database::connect();
        $genres = $genresDb
            ->table('genres')
            ->select('genres.name, genres.slug')
            ->join('album_genres', 'album_genres.genre_id = genres.id')
            ->where('album_genres.album_id', $review['album_id'])
            ->orderBy('genres.name', 'ASC')
            ->get()
            ->getResultArray();

        $allReviews = $this->reviewModel
            ->select([
                'reviews.id',
                'reviews.rating',
                'reviews.verdict',
                'albums.title AS album_title',
                'albums.slug AS album_slug',
                'albums.release_date',
                'albums.cover_image',
                'artists.name AS artist_name',
            ])
            ->join('albums', 'albums.id = reviews.album_id')
            ->join('artists', 'artists.id = albums.artist_id')
            ->where('reviews.status', 'published')
            ->where('reviews.id !=', $review['id'])
            ->findAll();

        shuffle($allReviews);
        $randomReviews = array_slice($allReviews, 0, 3);

        $data = [
            'title' => esc($review['album_title']) . ' Review | TuneLog',
            'review' => $review,
            'tracks' => $tracks,
            'genres' => $genres,
            'randomReviews' => $randomReviews,
        ];

        return view('reviews/show', $data);
    }
}