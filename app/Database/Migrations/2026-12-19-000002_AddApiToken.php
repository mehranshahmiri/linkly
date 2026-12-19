<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddApiToken extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', ['api_hash' => ['type' => 'VARCHAR', 'constraint' => 64, 'default' => '']]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'api_hash');
    }
}
