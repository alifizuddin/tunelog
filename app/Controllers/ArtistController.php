<?php

namespace App\Controllers;

use App\Models\ArtistModel;
use Config\Database;
use CodeIgniter\Exceptions\PageNotFoundException;

class ArtistController extends BaseController
{
    protected $artistModel;

    public function __construct()
    {
        $this->artistModel = new ArtistModel();
    }

    public function index()
    {
        $search = trim($this->request->getGet('search') ?? '');

        $builder = $this->artistModel
            ->select('artists.*, (SELECT COUNT(*) FROM albums WHERE albums.artist_id = artists.id) AS album_count');

        if ($search !== '') {
            $builder->like('artists.name', $search);
        }

        service('pager')->only(['search']);

        $artists = $builder
            ->orderBy('artists.name', 'ASC')
            ->paginate(12, 'artists');

        $data = [
            'title'   => 'Artists | TuneLog',
            'artists' => $artists,
            'pager'   => $this->artistModel->pager,
            'search'  => $search,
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

        $albumIds = array_column($albums, 'id');

        // Retrieve the genres represented across the artist's catalogue.
        $genres = [];
        $reviewCount = 0;

        if ($albumIds !== []) {
            $genres = $db
                ->table('genres')
                ->select('genres.name, genres.slug')
                ->join('album_genres', 'album_genres.genre_id = genres.id')
                ->whereIn('album_genres.album_id', $albumIds)
                ->groupBy('genres.id')
                ->orderBy('genres.name', 'ASC')
                ->get()
                ->getResultArray();

            $reviewCount = $db
                ->table('reviews')
                ->whereIn('album_id', $albumIds)
                ->where('status', 'published')
                ->countAllResults();
        }

        // Determine the most recent release year from the catalogue.
        $latestReleaseYear = null;

        foreach ($albums as $album) {
            if (empty($album['release_date'])) {
                continue;
            }

            $year = (int) date('Y', strtotime($album['release_date']));

            if ($latestReleaseYear === null || $year > $latestReleaseYear) {
                $latestReleaseYear = $year;
            }
        }

        $data = [
            'title'             => $artist['name'] . ' | TuneLog',
            'artist'            => $artist,
            'albums'            => $albums,
            'genres'            => $genres,
            'reviewCount'       => $reviewCount,
            'latestReleaseYear' => $latestReleaseYear,
        ];

        return view('artists/show', $data);
    }
}
