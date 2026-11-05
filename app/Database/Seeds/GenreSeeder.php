<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Hip-hop',
                'slug' => 'hip-hop',
                'description' => 'A genre centred around rhythmic vocals, beats and sampling.',
            ],
            [
                'name' => 'Alternative Rock',
                'slug' => 'alternative-rock',
                'description' => 'Rock music that explores unconventional sounds and styles.',
            ],
            [
                'name' => 'Electronic',
                'slug' => 'electronic',
                'description' => 'Music produced primarily using electronic instruments and technology.',
            ],
            [
                'name' => 'R&B',
                'slug' => 'r-and-b',
                'description' => 'Rhythm and blues, incorporating soul, funk and contemporary influences.',
            ],
            [
                'name' => 'Jazz',
                'slug' => 'jazz',
                'description' => 'A genre known for improvisation, swing and expressive instrumentation.',
            ],
            [
                'name' => 'Experimental',
                'slug' => 'experimental',
                'description' => 'Music that explores unconventional structures, sounds and techniques.',
            ],
            [
                'name' => 'Pop',
                'slug' => 'pop',
                'description' => 'Popular music encompassing a wide range of accessible styles.',
            ],
        ];

        $this->db->table('genres')->insertBatch($data);
    }
}