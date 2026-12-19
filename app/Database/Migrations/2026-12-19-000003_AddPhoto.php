<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPhoto extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'photo'   => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => ''],
            'photo_x' => ['type' => 'INT', 'default' => 50],
            'place'   => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => ''],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['photo', 'photo_x', 'place']);
    }
}
