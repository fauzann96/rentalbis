<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class IdToReservationPaymentId extends Migration
{
    public function up()
        {
            $fields = [
                'id' => [
                    'name' => 'reservation_payment_id',
                    'type'           => 'INT',
                    'unsigned'       => true,
                    'auto_increment' => true,
                    'null'       => false,
                    //'unique' => true,
                ],
            ];
            
            $this->forge->modifyColumn('reservation_payment', $fields);
        }

    public function down()
    {
        $fields = [
            'reservation_payment_id' => [
                'name' => 'id',
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
                'null'       => false,
            ],
        ];
        $this->forge->modifyColumn('reservation_payment', $fields);
    }
}
