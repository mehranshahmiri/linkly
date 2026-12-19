<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTables extends Migration
{
    public function up()
    {
        $int = ['type' => 'INT', 'unsigned' => true, 'default' => 0];
        $str = static fn (int $n) => ['type' => 'VARCHAR', 'constraint' => $n, 'default' => ''];

        $this->forge->addField(['id' => ['type' => 'INTEGER', 'auto_increment' => true], 'handle' => $str(30), 'email' => $str(190),
            'password' => $str(255), 'name' => $str(60), 'bio' => $str(200), 'theme' => $str(10), 'views' => $int,
            'created_at' => ['type' => 'DATETIME', 'null' => true]]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('handle');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users', true);

        $this->forge->addField(['id' => ['type' => 'INTEGER', 'auto_increment' => true], 'user_id' => $int, 'title' => $str(80),
            'url' => $str(500), 'position' => $int, 'clicks' => $int]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['user_id', 'position']);
        $this->forge->createTable('links', true);
    }

    public function down()
    {
        $this->forge->dropTable('links', true);
        $this->forge->dropTable('users', true);
    }
}
