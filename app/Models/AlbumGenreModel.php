<?php

namespace App\Models;

use CodeIgniter\Model;

class AlbumGenreModel extends Model
{
    protected $table = 'album_genres';

    protected $primaryKey = ['album_id', 'genre_id'];

    protected $useAutoIncrement = false;

    protected $returnType = 'array';

    protected $allowedFields = [
        'album_id',
        'genre_id',
    ];

    protected $useTimestamps = false;
}