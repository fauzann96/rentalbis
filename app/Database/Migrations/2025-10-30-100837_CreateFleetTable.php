<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFleetTable extends Migration
{
     public function up()
    {
        //
        $this->forge->addField([
            'fleet_id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
                'null'       => false,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
                'unique' => true,
            ],
            'type_seq' => [
                'type'       => 'INT',
                'unsigned'       => true,
                'null'       => false,
            ],
            'ownership_seq' => [
                'type'       => 'INT',
                'unsigned'       => true,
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
        $this->forge->addKey('fleet_id', true);
        $this->forge->addForeignKey('type_seq', 'fleet_type', 'fleet_type_id', 'CASCADE', 'RESTRICT'); // Add foreign key
        $this->forge->addForeignKey('ownership_seq', 'ownership_status', 'ownership_status_id', 'CASCADE', 'RESTRICT'); // Add foreign key
        $this->forge->createTable('fleet');
    }

    public function down()
    {
        //
        $this->forge->dropTable('fleet');
    }
}
