<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFleetTypeTable extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'fleet_type_id' => [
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
            'seat_capacity' => [
                'type'       => 'INT',
                'unsigned'       => true,
                'null'       => false,
            ],
            'seat_configuration' => [
                'type' => 'VARCHAR',
                'constraint' => '25',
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
        $this->forge->addKey('fleet_type_id', true);
        $this->forge->createTable('fleet_type');
    }

    public function down()
    {
        //
        $this->forge->dropTable('fleet_type');
    }
}
