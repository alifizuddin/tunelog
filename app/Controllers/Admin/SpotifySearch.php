<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\SpotifyApiException;
use App\Libraries\SpotifyClient;
use Throwable;

class SpotifySearch extends BaseController
{
    public function search()
    {
        $query = trim($this->request->getGet('q') ?? '');

        // Validate the search query.
        if ($query === '') {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'success' => false,
                    'message' => 'Please enter an album or artist name.',
                ]);
        }

        try {
            $spotify = new SpotifyClient();

            $results = $spotify->searchAlbums($query, 10);

            // Return only the information needed by TuneLog.
            $albums = array_map(function ($album) {
                return [
                    'id' => $album['id'] ?? null,
                    'name' => $album['name'] ?? 'Unknown album',

                    'artists' => array_map(
                        fn($artist) => $artist['name'] ?? 'Unknown artist',
                        $album['artists'] ?? []
                    ),

                    'release_date' => $album['release_date'] ?? null,
                    'release_date_precision' => $album['release_date_precision'] ?? null,

                    'image' => $album['images'][0]['url'] ?? null,

                    'spotify_url' =>
                        $album['external_urls']['spotify'] ?? null,
                ];
            }, $results);

            return $this->response->setJSON([
                'success' => true,
                'albums' => $albums,
            ]);
        
            }    catch (SpotifyApiException $e) {
    log_message(
        'error',
        'Spotify API error: ' . $e->getMessage()
    );

    return $this->response
        ->setStatusCode($e->getHttpStatus())
        ->setJSON([
            'success' => false,
            'message' => $e->getMessage(),
            'retry_after' => $e->getRetryAfter(),
        ]);


        } catch (Throwable $e) {

            log_message(
                'error',
                'Spotify album search failed: ' . $e->getMessage()
            );

            return $this->response
                ->setStatusCode(502)
                ->setJSON([
                    'success' => false,
                    'message' => 'Unable to retrieve albums from Spotify.',
                ]);
        }
    }
}
