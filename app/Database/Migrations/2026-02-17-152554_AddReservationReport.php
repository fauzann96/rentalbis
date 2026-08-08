<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddReservationReport extends Migration
{
    public function up()
        {
            $fields = [
                'tr_fuel_costs' => [
                    'type'       => 'INT',
                    'after'      => 'price_exclude_text',
                    'null'       => true,
                ],
                'tr_toll_fees' => [
                    'type'       => 'INT',
                    'after'      => 'tr_fuel_costs',
                    'null'       => true,
                ],
                'tr_driver_fees' => [
                    'type'       => 'INT',
                    'after'      => 'tr_toll_fees',
                    'null'       => true,
                ],
                'tr_conductor_fees' => [
                    'type'       => 'INT',
                    'after'      => 'tr_driver_fees',
                    'null'       => true,
                ],
                'tr_additional_information' => [
                    'type'       => 'VARCHAR',
                    'after'      => 'tr_conductor_fees',
                    'constraint' => '255',
                    'null'       => true,
                    'default' => null,
                ],
                'is_reported' => [
                    'type'       => 'boolean',
                    'after'      => 'tr_additional_information',
                    'default' => false,
                ],

            ];
            $this->forge->addColumn('reservation', $fields);
        }

    public function down()
        {
            $this->forge->dropColumn('reservation', 'tr_fuel_costs');
            $this->forge->dropColumn('reservation', 'tr_toll_fees');
            $this->forge->dropColumn('reservation', 'tr_driver_fees');
            $this->forge->dropColumn('reservation', 'tr_conductor_fees');
            $this->forge->dropColumn('reservation', 'tr_additional_information');

            $this->forge->dropColumn('reservation', 'is_reported');
        }
}
