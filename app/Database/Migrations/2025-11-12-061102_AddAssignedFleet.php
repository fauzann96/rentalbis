<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAssignedFleet extends Migration
{
     public function up()
        {
            $fields = [
                'assigned_fleet_id' => [
                    'type'       => 'INT',
                    'unsigned' => true,
                    'after'      => 'conductor_fees',
                    'null'       => true,
                    'default' => null,
                ],
            ];
            $this->forge->addForeignKey('assigned_fleet_id', 'fleet', 'fleet_id', 'CASCADE', 'RESTRICT');
            $this->forge->addColumn('fleet_type_reserved', $fields);
        }

    public function down()
        {
            // We will define this in the next step
            $this->forge->dropColumn('fleet_type_reserved', 'assigned_fleet_id');
        }
}
