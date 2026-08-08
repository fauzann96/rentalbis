<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddReservationPaymentDate extends Migration
{
    public function up()
        {
            $fields = [
                'reservation_payment_date' => [
                    'type'       => 'DATE',
                    'after'      => 'reservation_payment_id',
                    'null'       => false,
                    'default' => '2025-11-16',
                ],
            ];
            $this->forge->addColumn('reservation_payment', $fields);
        }

    public function down()
        {
            $this->forge->dropColumn('reservation_payment', 'reservation_payment_date');
        }
}
