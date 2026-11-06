<?php

namespace App\Controllers;

use App\Models\ReviewModel;

class ReviewController extends BaseController
{
    protected $reviewModel;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
    }

    public function index()
    {
        $reviews = $this->reviewModel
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
            ->where('reviews.status', 'published')
            ->orderBy('reviews.published_at', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Album Reviews | TuneLog',
            'reviews' => $reviews,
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
                'reviews.content',
                'reviews.published_at',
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

        $allReviews = $this->reviewModel
            ->select([
                'reviews.id',
                'reviews.rating',
                'reviews.verdict',
                'albums.title AS album_title',
                'albums.slug AS album_slug',
                'artists.name AS artist_name',
            ])
            ->join('albums', 'albums.id = reviews.album_id')
            ->join('artists', 'artists.id = albums.artist_id')
            ->where('reviews.status', 'published')
            ->where('reviews.id !=', $review['id'])
            ->findAll();

        shuffle($allReviews);
        $randomReviews = array_slice($allReviews, 0, 6);

        $data = [
            'title' => esc($review['album_title']) . ' Review | TuneLog',
            'review' => $review,
            'randomReviews' => $randomReviews,
        ];

        return view('reviews/show', $data);
    }
}