<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReservationPayment extends Migration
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
            'payment_amount' => [
                'type'       => 'INT',
                'unsigned'       => true,
                'null'       => false,
            ],
            'amount_text' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null'       => false,
            ],
            'payment_information' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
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
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('reservation_seq', 'reservation', 'reservation_id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('reservation_payment');
    }

    public function down()
    {
        //
        $this->forge->dropTable('reservation_payment');
    }
}
