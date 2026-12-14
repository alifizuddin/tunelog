<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\ReviewModel;

class Home extends BaseController
{
    protected $reviewModel;
    protected $articleModel;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
        $this->articleModel = new ArticleModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Home | TuneLog',
        ];

        // Fetch the latest featured review (1 record, newest first)
        $featuredReview = $this->reviewModel
            ->select([
                'reviews.id',
                'reviews.rating',
                'reviews.verdict',
                'reviews.published_at',
                'albums.title AS album_title',
                'albums.slug AS album_slug',
                'albums.release_date',
                'albums.cover_image',
                'albums.label',
                'artists.name AS artist_name',
            ])
            ->join('albums', 'albums.id = reviews.album_id')
            ->join('artists', 'artists.id = albums.artist_id')
            ->where('reviews.status', 'published')
            ->orderBy('reviews.published_at', 'DESC')
            ->limit(1)
            ->first();

        $data['featuredReview'] = $featuredReview;

        // Fetch the latest reviews for the grid (3 records, newest first),
        // excluding the featured review so it doesn't appear twice.
        $latestReviewsQuery = $this->reviewModel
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
            ->orderBy('reviews.published_at', 'DESC');

        if ($featuredReview) {
            $latestReviewsQuery->where('reviews.id !=', $featuredReview['id']);
        }

        $data['latestReviews'] = $latestReviewsQuery
            ->limit(3)
            ->findAll();

        $data['latestArticles'] = $this->articleModel
            ->select([
                'id',
                'title',
                'slug',
                'category',
                'excerpt',
                'cover_image',
                'content',
                'published_at',
            ])
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->limit(2)
            ->findAll();

        return view('home/index', $data);
    }
}