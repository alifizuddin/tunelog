<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Align the tracks.album_id foreign key with the rest of the schema:
 * deleting an album should cascade-delete its tracks (ON DELETE CASCADE),
 * matching album_genres, instead of RESTRICTing the deletion.
 */
class UpdateTracksAlbumForeignKeyOnDelete extends Migration
{
    public function up()
    {
        $this->db->query(
            "ALTER TABLE `tracks` DROP FOREIGN KEY `tracks_album_id_foreign`"
        );

        $this->db->query(
            "ALTER TABLE `tracks`
             ADD CONSTRAINT `tracks_album_id_foreign`
             FOREIGN KEY (`album_id`) REFERENCES `albums` (`id`)
             ON DELETE CASCADE ON UPDATE CASCADE"
        );
    }

    public function down()
    {
        $this->db->query(
            "ALTER TABLE `tracks` DROP FOREIGN KEY `tracks_album_id_foreign`"
        );

        $this->db->query(
            "ALTER TABLE `tracks`
             ADD CONSTRAINT `tracks_album_id_foreign`
             FOREIGN KEY (`album_id`) REFERENCES `albums` (`id`)
             ON DELETE RESTRICT ON UPDATE CASCADE"
        );
    }
}
