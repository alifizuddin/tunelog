<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('reviews')->insert([
            'album_id' => 1,
            'admin_id' => 1,
            'rating' => 9.5,
            'verdict' => 'A MASTERPIECE',
            'content' => "In Rainbows is one of those records that feels timeless.\n\nRadiohead manages to balance experimentation with warmth, creating an album that feels both intimate and expansive.\n\nFrom the hypnotic opening of 15 Step to the emotional weight of Videotape, every track contributes to an incredibly cohesive listening experience.\n\nIt is an album that rewards repeated listens, revealing new details with every play.",
            'status' => 'published',
            'published_at' => date('Y-m-d H:i:s'),
        ]);
    }
}