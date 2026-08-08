<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class NameToOwnershipStatusName extends Migration
{
    public function up()
        {
            $fields = [
                'name' => [
                    'name' => 'ownership_status_name',
                    'type' => 'VARCHAR',
                    'constraint' => '50',
                    'null'       => false,
                    'unique' => true,
                ],
            ];
            $this->forge->modifyColumn('ownership_status', $fields);
        }

    public function down()
    {
        $fields = [
            'ownership_status_name' => [
                'name' => 'name',
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
                'unique' => true,
            ],
        ];
        $this->forge->modifyColumn('ownership_status', $fields);
    }
}
