<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReservationPaymentType extends Migration
{
     public function up()
    {
        //
        $this->forge->addField([
            'reservation_payment_type_id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
                'null'       => false,
            ],
            'reservation_payment_type_name' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
                'unique' => true,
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
        $this->forge->addKey('reservation_payment_type_id', true);
        $this->forge->createTable('reservation_payment_type');
    }

    public function down()
    {
        //
        $this->forge->dropTable('reservation_payment_type');
    }
}
