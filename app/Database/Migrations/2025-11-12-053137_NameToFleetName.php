<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class NameToFleetName extends Migration
{
    public function up()
        {
            $fields = [
                'name' => [
                    'name' => 'fleet_name',
                    'type' => 'VARCHAR',
                    'constraint' => '50',
                    'null'       => false,
                    'unique' => true,
                ],
            ];
            $this->forge->modifyColumn('fleet', $fields);
        }

    public function down()
    {
        $fields = [
            'fleet_name' => [
                'name' => 'name',
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
                'unique' => true,
            ],
        ];
        $this->forge->modifyColumn('fleet', $fields);
    }
}

