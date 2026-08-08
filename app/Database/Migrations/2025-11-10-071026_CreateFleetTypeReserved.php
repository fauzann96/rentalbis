<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFleetTypeReserved extends Migration
{
     public function up()
    {
        //
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
                'null'       => false,
                //'unique' => true,
            ],
            'reservation_seq' => [
                'type'           => 'INT',
                'unsigned'       => true,
                //'null'       => false,
            ],
            'type_seq' => [
                'type'       => 'INT',
                'unsigned'       => true,
                'null'       => false,
            ],
            'rental_price' => [
                'type'       => 'INT',
                'unsigned'       => true,
                'null'       => false,
            ],
            'fuel_costs' => [
                'type' => 'INT',
                'null'       => false,
                'default'    => 0,
            ],
            'toll_fees' => [
                'type' => 'INT',
                'null'       => false,
                'default'    => 0,
            ],
            'driver_fees' => [
                'type' => 'INT',
                'null'       => false,
                'default'    => 0,
            ],
            'condector_fees' => [
                'type' => 'INT',
                'null'       => false,
                'default'    => 0,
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
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('type_seq', 'fleet_type', 'fleet_type_id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('reservation_seq', 'reservation', 'reservation_id', 'CASCADE', 'RESTRICT');

        $this->forge->createTable('fleet_type_reserved');
    }

    public function down()
    {
        //
        $this->forge->dropTable('fleet_type_reserved');
    }
}

