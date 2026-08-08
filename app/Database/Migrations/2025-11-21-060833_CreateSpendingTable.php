<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSpendingTable extends Migration
{
        public function up()
    {
        //
        $this->forge->addField([
            'spending_id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
                'null'       => false,
                //'unique' => true,
            ],
            'spending_date' => [
                'type'           => 'DATE',
                'null'       => false,
            ],
            'spending_amount' => [
                'type' => 'INT',
                'unsigned' => true,
                'null'       => false,
            ],
            'spending_information' => [
                'type' => 'VARCHAR',
                'constraint'       => 255,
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
        $this->forge->addKey('spending_id', true);
        $this->forge->createTable('spending');
    }

    public function down()
    {
        //
        $this->forge->dropTable('spending');
    }
}
