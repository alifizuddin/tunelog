<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table            = 'reviews';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType = 'array';

    protected $allowedFields = [
        'album_id',
        'admin_id',
        'rating',
        'verdict',
        'headline',
        'content',
        'status',
        'published_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $beforeInsert = ['assignVerdictFromRating'];
    protected $beforeUpdate = ['assignVerdictFromRating'];

    /**
     * Keep the verdict in sync with the rating on every insert/update.
     */
    protected function assignVerdictFromRating(array $data): array
    {
        if (! array_key_exists('rating', $data['data'] ?? [])) {
            return $data;
        }

        helper('rating');

        $data['data']['verdict'] = verdict_for_rating($data['data']['rating']);

        return $data;
    }
}