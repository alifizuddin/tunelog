<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReviewModel;
use App\Models\ArticleModel;
use App\Models\AlbumModel;
use App\Models\ArtistModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Count published reviews
        $reviewCount = (new ReviewModel())
            ->where('status', 'published')
            ->countAllResults();

        // Count published articles
        $articleCount = (new ArticleModel())
            ->where('status', 'published')
            ->countAllResults();

        // Count all albums
        $albumCount = (new AlbumModel())
            ->countAllResults();

        // Count all artists
        $artistCount = (new ArtistModel())
            ->countAllResults();

        $data = [
            'title' => 'Dashboard | TuneLog',
            'pageHeading' => 'ADMIN DASHBOARD.',
            'reviewCount' => $reviewCount,
            'articleCount' => $articleCount,
            'albumCount' => $albumCount,
            'artistCount' => $artistCount,
        ];

        return view('admin/dashboard/index', $data);
    }
}
