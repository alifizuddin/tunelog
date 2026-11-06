<?php

namespace App\Libraries;
use App\Libraries\SpotifyApiException;
use RuntimeException;

class SpotifyClient
{
    private ?string $cachedAccessToken = null;
    private ?int $tokenExpiry = null;

    /**
     * Request an application access token from Spotify.
     */
    public function getAccessToken(): string
    {
        // Return cached token if still valid (with a 60-second safety buffer).
        if ($this->cachedAccessToken !== null && $this->tokenExpiry !== null && time() < $this->tokenExpiry - 60) {
            return $this->cachedAccessToken;
        }

        $clientId = env('SPOTIFY_CLIENT_ID');
        $clientSecret = env('SPOTIFY_CLIENT_SECRET');

        // Make sure credentials are configured.
        if (empty($clientId) || empty($clientSecret)) {
            throw new RuntimeException(
                'Spotify API credentials are missing.'
            );
        }

        // Create an HTTP client.
        $client = service('curlrequest');

        // Request an access token.
        $response = $client->post(
            'https://accounts.spotify.com/api/token',
            [
                'auth' => [$clientId, $clientSecret],
                'form_params' => [
                    'grant_type' => 'client_credentials',
                ],
                'http_errors' => false,
                'timeout' => 10,
            ]
        );

        $result = json_decode(
            $response->getBody(),
            true
        );

        // Check whether Spotify returned an error.
        if ($response->getStatusCode() !== 200) {
            throw new RuntimeException(
                'Spotify authentication failed. HTTP status: '
                . $response->getStatusCode()
            );
        }

        if (empty($result['access_token'])) {
            throw new RuntimeException(
                'Spotify did not return an access token.'
            );
        }

        // Cache the token and its expiry (Spotify returns expires_in seconds).
        $this->cachedAccessToken = $result['access_token'];
        $expiresIn = (int) ($result['expires_in'] ?? 3600);
        $this->tokenExpiry = time() + max($expiresIn, 60);

        return $this->cachedAccessToken;
    }
    
/**
 * Search for albums using Spotify's Web API.
 */
public function searchAlbums(string $query, int $limit = 10): array
{
    $query = trim($query);

    if ($query === '') {
        throw new RuntimeException('Search query cannot be empty.');
    }

    // Keep the result limit within Spotify's supported range.
    $limit = max(1, min($limit, 50));

    // Obtain an access token.
    $accessToken = $this->getAccessToken();

    // Create an HTTP client.
    $client = service('curlrequest');

    // Send the album search request.
    $response = $client->get(
        'https://api.spotify.com/v1/search',
        [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
            ],
            'query' => [
                'q' => $query,
                'type' => 'album',
                'limit' => $limit,
            ],
            'http_errors' => false,
            'timeout' => 10,
        ]
    );

    $result = json_decode($response->getBody(), true);

    
$statusCode = $response->getStatusCode();

if ($statusCode === 429) {
    $reason = $result['error']['reason']
        ?? $result['reason']
        ?? null;

    $retryAfter = $response->getHeaderLine('Retry-After');

    if ($reason === 'QUOTA_EXCEEDED') {
        throw new SpotifyApiException(
            'Spotify Development Mode quota has been exceeded. '
            . 'Check your Spotify Developer Dashboard.',
            429,
            $retryAfter !== '' ? $retryAfter : null
        );
    }

    $message = is_numeric($retryAfter)
        ? "Spotify rate limit reached. Please try again in {$retryAfter} seconds."
        : 'Spotify rate limit reached. Please try again later.';

    throw new SpotifyApiException(
        $message,
        429,
        $retryAfter !== '' ? $retryAfter : null
    );
}

if ($statusCode !== 200) {
    throw new RuntimeException(
        'Spotify album search failed. HTTP status: ' . $statusCode
    );
}


    // Return the matching album results.
    return $result['albums']['items'] ?? [];
    }

    /**
     * Fetch tracks for a Spotify album.
     */
    public function getAlbumTracks(string $spotifyAlbumId, int $limit = 50): array
    {
        $spotifyAlbumId = trim($spotifyAlbumId);

        if ($spotifyAlbumId === '') {
            throw new RuntimeException('Spotify album ID cannot be empty.');
        }

        $limit = max(1, min($limit, 50));

        $accessToken = $this->getAccessToken();

        $client = service('curlrequest');

        $response = $client->get(
            'https://api.spotify.com/v1/albums/' . $spotifyAlbumId . '/tracks',
            [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                ],
                'query' => [
                    'limit' => $limit,
                ],
                'http_errors' => false,
                'timeout' => 10,
            ]
        );

        $result = json_decode($response->getBody(), true);

        $statusCode = $response->getStatusCode();

        if ($statusCode === 429) {
            $reason = $result['error']['reason']
                ?? $result['reason']
                ?? null;

            $retryAfter = $response->getHeaderLine('Retry-After');

            if ($reason === 'QUOTA_EXCEEDED') {
                throw new SpotifyApiException(
                    'Spotify Development Mode quota has been exceeded. '
                    . 'Check your Spotify Developer Dashboard.',
                    429,
                    $retryAfter !== '' ? $retryAfter : null
                );
            }

            $message = is_numeric($retryAfter)
                ? "Spotify rate limit reached. Please try again in {$retryAfter} seconds."
                : 'Spotify rate limit reached. Please try again later.';

            throw new SpotifyApiException(
                $message,
                429,
                $retryAfter !== '' ? $retryAfter : null
            );
        }

        if ($statusCode !== 200) {
            throw new RuntimeException(
                'Spotify track fetch failed. HTTP status: ' . $statusCode
            );
        }

        $tracks = [];

        foreach ($result['items'] ?? [] as $item) {
            $tracks[] = [
                'spotify_track_id' => $item['id'] ?? null,
                'track_number' => $item['track_number'] ?? null,
                'name' => $item['name'] ?? 'Unknown track',
                'duration_ms' => $item['duration_ms'] ?? null,
                'is_playable' => $item['is_playable'] ?? 1,
            ];
        }

        return $tracks;
    }
}
