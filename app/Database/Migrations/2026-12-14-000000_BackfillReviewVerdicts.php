<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BackfillReviewVerdicts extends Migration
{
    public function up()
    {
        helper('rating');

        $db = \Config\Database::connect();

        $reviews = $db->table('reviews')
            ->select('id, rating')
            ->get()
            ->getResultArray();

        foreach ($reviews as $review) {
            $db->table('reviews')
                ->where('id', $review['id'])
                ->update([
                    'verdict' => verdict_for_rating($review['rating']),
                ]);
        }
    }

    public function down()
    {
        // The original verdict values are intentionally discarded and cannot be restored.
    }
}
