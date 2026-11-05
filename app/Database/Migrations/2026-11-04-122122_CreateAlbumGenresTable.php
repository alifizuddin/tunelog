<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAlbumGenresTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'album_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'genre_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
        ]);

        // Composite primary key
        $this->forge->addPrimaryKey([
            'album_id',
            'genre_id'
        ]);

        // Foreign key to albums table
        $this->forge->addForeignKey(
            'album_id',
            'albums',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Foreign key to genres table
        $this->forge->addForeignKey(
            'genre_id',
            'genres',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('album_genres', true);
    }

    public function down()
    {
        $this->forge->dropTable('album_genres', true);
    }
}
