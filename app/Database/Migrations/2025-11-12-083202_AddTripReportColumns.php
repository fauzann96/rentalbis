<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTripReportColumns extends Migration
{
    public function up()
        {
            $fields = [
                'tr_fuel_costs' => [
                    'type'       => 'INT',
                    'unsigned' => true,
                    'after'      => 'assigned_fleet_id',
                    'null'       => true,
                    'default' => null,
                ],
                'tr_toll_fees' => [
                    'type'       => 'INT',
                    'unsigned' => true,
                    'after'      => 'tr_fuel_costs',
                    'null'       => true,
                    'default' => null,
                ],
                'tr_driver_fees' => [
                    'type'       => 'INT',
                    'unsigned' => true,
                    'after'      => 'tr_toll_fees',
                    'null'       => true,
                    'default' => null,
                ],
                'tr_conductor_fees' => [
                    'type'       => 'INT',
                    'unsigned' => true,
                    'after'      => 'tr_driver_fees',
                    'null'       => true,
                    'default' => null,
                ],
                'tr_additional_information' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                    'after'      => 'tr_conductor_fees',
                    'null'       => true,
                    'default' => null,
                ],
            ];
            $this->forge->addColumn('fleet_type_reserved', $fields);
        }

    public function down()
        {
            // We will define this in the next step
            $this->forge->dropColumn('fleet_type_reserved', 'tr_fuel_costs');
            $this->forge->dropColumn('fleet_type_reserved', 'tr_toll_fees');
            $this->forge->dropColumn('fleet_type_reserved', 'tr_driver_fees');
            $this->forge->dropColumn('fleet_type_reserved', 'tr_conductor_fees');
            $this->forge->dropColumn('fleet_type_reserved', 'tr_additional_information');
        }
}

