<?php

namespace App\Controllers;

use Config\Database;
use CodeIgniter\Exceptions\PageNotFoundException;

class ArtistController extends BaseController
{
    public function index()
    {
        $db = Database::connect();

        // Retrieve all artists and count their albums.
        $artists = $db
            ->table('artists')
            ->select('artists.*, COUNT(albums.id) AS album_count')
            ->join('albums', 'albums.artist_id = artists.id', 'left')
            ->groupBy('artists.id')
            ->orderBy('artists.name', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'Artists | TuneLog',
            'artists' => $artists,
        ];

        return view('artists/index', $data);
    }

    public function show($slug)
    {
        $db = Database::connect();

        // Retrieve the artist.
        $artist = $db
            ->table('artists')
            ->where('slug', $slug)
            ->get()
            ->getRowArray();

        if (!$artist) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Retrieve all albums belonging to this artist.
        $albums = $db
            ->table('albums')
            ->where('artist_id', $artist['id'])
            ->orderBy('release_date', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'title' => $artist['name'] . ' | TuneLog',
            'artist' => $artist,
            'albums' => $albums,
        ];

        return view('artists/show', $data);
    }
}
