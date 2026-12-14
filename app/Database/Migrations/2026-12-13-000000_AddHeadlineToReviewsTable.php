<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHeadlineToReviewsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('reviews', [
            'headline' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'verdict',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('reviews', 'headline');
    }
}
