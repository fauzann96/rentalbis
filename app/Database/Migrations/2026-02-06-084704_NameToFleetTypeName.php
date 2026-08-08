<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class NameToFleetTypeName extends Migration{
    public function up()
    {
        $fields = [
            'name' => [
                'name' => 'fleet_type_name',
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
                'unique' => true,
            ],
        ];
        
        $this->forge->modifyColumn('fleet_type', $fields);
    }

    public function down()
    {
        $fields = [
            'fleet_type_name' => [
                    'name' => 'name',
                    'type' => 'VARCHAR',
                    'constraint' => '50',
                    'null'       => false,
                    'unique' => true,
                ],
        ];
        $this->forge->modifyColumn('fleet_type', $fields);
    }
}