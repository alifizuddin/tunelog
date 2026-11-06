<?php

namespace App\Models;

use CodeIgniter\Model;

class TrackModel extends Model
{
    protected $table            = 'tracks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType = 'array';

    protected $allowedFields = [
        'album_id',
        'spotify_track_id',
        'track_number',
        'name',
        'duration_ms',
        'is_playable',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getByAlbum(int $albumId): array
    {
        return $this->where('album_id', $albumId)
            ->orderBy('track_number', 'ASC')
            ->findAll();
    }
}
