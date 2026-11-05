<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AlbumGenreSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // In Rainbows
            ['album_id' => 1, 'genre_id' => 2],
            ['album_id' => 1, 'genre_id' => 6],

            // OK Computer
            ['album_id' => 2, 'genre_id' => 2],
            ['album_id' => 2, 'genre_id' => 6],

            // To Pimp a Butterfly
            ['album_id' => 3, 'genre_id' => 1],
            ['album_id' => 3, 'genre_id' => 5],
            ['album_id' => 3, 'genre_id' => 6],

            // good kid, m.A.A.d city
            ['album_id' => 4, 'genre_id' => 1],

            // Discovery
            ['album_id' => 5, 'genre_id' => 3],
            ['album_id' => 5, 'genre_id' => 7],

            // Homogenic
            ['album_id' => 6, 'genre_id' => 3],
            ['album_id' => 6, 'genre_id' => 6],
        ];

        $this->db->table('album_genres')->insertBatch($data);
    }
}