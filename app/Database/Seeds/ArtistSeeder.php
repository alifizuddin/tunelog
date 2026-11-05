<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ArtistSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Radiohead',
                'slug' => 'radiohead',
                'bio' => 'English rock band known for experimental and alternative music.',
            ],
            [
                'name' => 'Kendrick Lamar',
                'slug' => 'kendrick-lamar',
                'bio' => 'American rapper and songwriter.',
            ],
            [
                'name' => 'Daft Punk',
                'slug' => 'daft-punk',
                'bio' => 'French electronic music duo.',
            ],
            [
                'name' => 'Björk',
                'slug' => 'bjork',
                'bio' => 'Icelandic singer, songwriter and producer.',
            ],
        ];

        $this->db->table('artists')->insertBatch($data);
    }
}