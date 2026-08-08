<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangeCondectorToConductor extends Migration
{
    public function up()
            {
                $fields = [
                    'condector_fees' => [
                        'name' => 'conductor_fees',
                        'type' => 'INT',
                        'null'       => false,
                        'default'    => 0,
                    ],
                ];
                $this->forge->modifyColumn('fleet_type_reserved', $fields);
            }

            public function down()
            {
                $fields = [
                    'conductor_fees' => [
                        'name' => 'condector_fees',
                        'type' => 'INT',
                        'null'       => false,
                        'default'    => 0,
                    ],
                ];
                $this->forge->modifyColumn('fleet_type_reserved', $fields);
            }
}
