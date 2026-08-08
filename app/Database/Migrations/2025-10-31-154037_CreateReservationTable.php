<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReservationTable extends Migration
{
     public function up()
    {
        //
        $this->forge->addField([
            'reservation_id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
                'null'       => false,
            ],
            'reservation_name' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
                'unique' => false,
            ],
            'phone_number' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
                'unique' => false,
            ],
            'start_date' => [
                'type'       => 'DATE',
                'null'       => false,
            ],
            'end_date' => [
                'type'       => 'DATE',
                'null'       => false,
            ],
            'information' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'null'       => true,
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
        $this->forge->addKey('reservation_id', true);
        $this->forge->createTable('reservation');
    }

    public function down()
    {
        //
        $this->forge->dropTable('reservation');
    }
}
