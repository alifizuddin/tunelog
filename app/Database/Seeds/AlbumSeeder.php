<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AlbumSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'artist_id' => 1,
                'title' => 'In Rainbows',
                'slug' => 'in-rainbows',
                'release_date' => '2007-10-10',
                'label' => 'XL Recordings',
            ],
            [
                'artist_id' => 1,
                'title' => 'OK Computer',
                'slug' => 'ok-computer',
                'release_date' => '1997-05-21',
                'label' => 'Parlophone',
            ],
            [
                'artist_id' => 2,
                'title' => 'To Pimp a Butterfly',
                'slug' => 'to-pimp-a-butterfly',
                'release_date' => '2015-03-15',
                'label' => 'Top Dawg Entertainment',
            ],
            [
                'artist_id' => 2,
                'title' => 'good kid, m.A.A.d city',
                'slug' => 'good-kid-maad-city',
                'release_date' => '2012-10-22',
                'label' => 'Top Dawg Entertainment',
            ],
            [
                'artist_id' => 3,
                'title' => 'Discovery',
                'slug' => 'discovery',
                'release_date' => '2001-03-12',
                'label' => 'Virgin Records',
            ],
            [
                'artist_id' => 4,
                'title' => 'Homogenic',
                'slug' => 'homogenic',
                'release_date' => '1997-09-22',
                'label' => 'One Little Independent Records',
            ],
        ];

        $this->db->table('albums')->insertBatch($data);
    }
}