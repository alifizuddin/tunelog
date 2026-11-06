<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSpotifyAlbumIdToAlbumsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('albums', [
            'spotify_album_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'label',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('albums', 'spotify_album_id');
    }
}
