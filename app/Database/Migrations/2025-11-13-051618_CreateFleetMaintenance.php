<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFleetMaintenance extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'fleet_maintenance_id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
                'null'       => false,
                //'unique' => true,
            ],
            'fleet_seq' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'null'       => false,
            ],
            'maintenance_information' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null'       => false,
            ],
            'maintenance_costs' => [
                'type' => 'INT',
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
        $this->forge->addKey('fleet_maintenance_id', true);
        $this->forge->addForeignKey('fleet_seq', 'fleet', 'fleet_id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('fleet_maintenance');
    }

    public function down()
    {
        //
        $this->forge->dropTable('fleet_maintenance');
    }
}
