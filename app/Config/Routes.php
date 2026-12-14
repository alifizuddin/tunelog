<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/reviews', 'ReviewController::index');
$routes->get('/reviews/(:segment)', 'ReviewController::show/$1');
$routes->get('/articles', 'ArticleController::index');
$routes->get('/articles/(:segment)', 'ArticleController::show/$1');
$routes->get('/albums', 'AlbumController::index');
$routes->get('/albums/(:segment)', 'AlbumController::show/$1');
$routes->get('/artists', 'ArtistController::index');
$routes->get('/artists/(:segment)', 'ArtistController::show/$1');
$routes->get('/about', 'AboutController::index');


// Admin authentication

$routes->group('admin', function ($routes) {

    // Public admin authentication routes
    $routes->get('login', 'Admin\Auth::login');
    $routes->post('authenticate', 'Admin\Auth::authenticate');

    // Protected admin routes
    $routes->group('', ['filter' => 'adminAuth'], function ($routes) {

        $routes->get('/', 'Admin\Dashboard::index');
        $routes->post('logout', 'Admin\Auth::logout');
        $routes->get('albums', 'Admin\AlbumManagement::index');
        $routes->get('albums/create', 'Admin\AlbumManagement::create');
        $routes->post('albums/store', 'Admin\AlbumManagement::store');
        $routes->get('albums/edit/(:num)', 'Admin\AlbumManagement::edit/$1');
        $routes->post('albums/update/(:num)', 'Admin\AlbumManagement::update/$1');
        $routes->post('albums/delete/(:num)', 'Admin\AlbumManagement::delete/$1');
        $routes->post('albums/backfill/(:num)', 'Admin\AlbumManagement::backfill/$1');
        $routes->get('reviews', 'Admin\ReviewManagement::index');
        $routes->get('reviews/create', 'Admin\ReviewManagement::create');
        $routes->post('reviews/store', 'Admin\ReviewManagement::store');
        $routes->get('reviews/edit/(:num)', 'Admin\ReviewManagement::edit/$1');
        $routes->post('reviews/update/(:num)', 'Admin\ReviewManagement::update/$1');
        $routes->post('reviews/delete/(:num)', 'Admin\ReviewManagement::delete/$1');
        $routes->get('articles', 'Admin\ArticleManagement::index');
        $routes->get('articles/create', 'Admin\ArticleManagement::create');
        $routes->post('articles/store', 'Admin\ArticleManagement::store');
        $routes->get('articles/edit/(:num)', 'Admin\ArticleManagement::edit/$1');
        $routes->post('articles/update/(:num)', 'Admin\ArticleManagement::update/$1');
        $routes->post('articles/delete/(:num)', 'Admin\ArticleManagement::delete/$1');
        $routes->get('artists', 'Admin\ArtistManagement::index');
        $routes->get('artists/create', 'Admin\ArtistManagement::create');
        $routes->post('artists/store', 'Admin\ArtistManagement::store');
        $routes->get('artists/options', 'Admin\ArtistManagement::options');
        $routes->get('artists/edit/(:num)', 'Admin\ArtistManagement::edit/$1');
        $routes->post('artists/update/(:num)', 'Admin\ArtistManagement::update/$1');
        $routes->post('artists/delete/(:num)', 'Admin\ArtistManagement::delete/$1');
        $routes->get('genres', 'Admin\GenreManagement::index');
        $routes->get('genres/create', 'Admin\GenreManagement::create');
        $routes->post('genres/store', 'Admin\GenreManagement::store');
        $routes->get('genres/edit/(:num)', 'Admin\GenreManagement::edit/$1');
        $routes->post('genres/update/(:num)', 'Admin\GenreManagement::update/$1');
        $routes->post('genres/delete/(:num)', 'Admin\GenreManagement::delete/$1');
        $routes->post('genres/bulk-action', 'Admin\GenreManagement::bulkAction');
        $routes->post('reviews/bulk-action', 'Admin\ReviewManagement::bulkAction');
        $routes->post('articles/bulk-action', 'Admin\ArticleManagement::bulkAction');
        $routes->post('albums/bulk-action', 'Admin\AlbumManagement::bulkAction');
        $routes->post('artists/bulk-action', 'Admin\ArtistManagement::bulkAction');
        $routes->get('spotify-test', 'Admin\SpotifyTest::index');
        $routes->get('spotify/search', 'Admin\SpotifySearch::search');
    });
});


