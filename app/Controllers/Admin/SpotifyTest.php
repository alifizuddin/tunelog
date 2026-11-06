<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\SpotifyClient;
use Throwable;

class SpotifyTest extends BaseController
{
    public function index()
    {
        try {
            $spotify = new SpotifyClient();

            // Search for five matching albums.
            $albums = $spotify->searchAlbums('In Rainbows', 5);

            if (empty($albums)) {
                return $this->response
                    ->setContentType('text/plain')
                    ->setBody('No albums found.');
            }

            $output = "SPOTIFY ALBUM SEARCH SUCCESSFUL!\n\n";

            foreach ($albums as $index => $album) {
                $title = $album['name'] ?? 'Unknown album';
                $artist = $album['artists'][0]['name'] ?? 'Unknown artist';
                $releaseDate = $album['release_date'] ?? 'Unknown date';

                $output .= ($index + 1) . ". {$title}\n";
                $output .= "   Artist: {$artist}\n";
                $output .= "   Release Date: {$releaseDate}\n\n";
            }

            return $this->response
                ->setContentType('text/plain')
                ->setBody($output);

        } catch (Throwable $e) {

            log_message('error', 'Spotify search test failed: ' . $e->getMessage());

            return $this->response
                ->setStatusCode(500)
                ->setContentType('text/plain')
                ->setBody('FAILED: Spotify album search could not be completed. Check your logs.');
        }
    }
}
