<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run()
    {
        // Prevent duplicate articles when the seeder is run again.
        $existingArticle = $this->db
            ->table('articles')
            ->where('slug', 'why-albums-still-matter')
            ->countAllResults();

        if ($existingArticle > 0) {
            return;
        }

        $this->db->table('articles')->insert([
            'admin_id' => 1,
            'title' => 'Why Albums Still Matter in the Age of Streaming',
            'slug' => 'why-albums-still-matter',
            'category' => 'MUSIC ESSAY',
            'excerpt' => 'In an era where playlists and individual tracks dominate how we listen, the album remains an important artistic experience.',
            'cover_image' => null,
            'content' => "Music streaming has completely changed the way we discover and consume music. With millions of songs available at our fingertips, listeners can jump between artists, genres and moods without much thought. Playlists have become a convenient way to soundtrack almost every part of our lives.\n\nHowever, I still believe that albums matter.\n\nAn album is more than a collection of songs. At its best, it is a carefully constructed listening experience where every track contributes to a larger artistic vision. The sequencing, transitions, recurring themes and production choices can create something that individual singles simply cannot replicate.\n\nTake Radiohead's In Rainbows, for example. Its emotional atmosphere and cohesive production make the album feel like a complete journey. Listening to individual tracks is enjoyable, but experiencing the record from beginning to end reveals a different level of appreciation.\n\nStreaming has made music more accessible, but accessibility should not come at the expense of intentional listening. Sometimes, the best way to appreciate an artist's work is to put on an album, press play and let it unfold.\n\nPerhaps albums are no longer the default way everyone listens to music. But that does not make them any less meaningful.",
            'status' => 'published',
            'published_at' => date('Y-m-d H:i:s'),
        ]);
    }
}