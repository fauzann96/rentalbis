<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOwnershipStatusTable extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'ownership_status_id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
                'null'       => false,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
                'extra'   => 'CURRENT_TIMESTAMP'
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'extra'   => 'DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('ownership_status_id', true);
        $this->forge->createTable('ownership_status');
    }

    public function down()
    {
        //
        $this->forge->dropTable('ownership_status');
    }
}
