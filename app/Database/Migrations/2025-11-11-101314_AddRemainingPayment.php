<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRemainingPayment extends Migration
{
    public function up()
        {
            $fields = [
                'remaining_payment' => [
                    'type'       => 'INT',
                    'unsigned' => true,
                    'after'      => 'payment_information',
                    'null'       => false,
                    'default' => 0,
                ],
            ];
            $this->forge->addColumn('reservation_payment', $fields);
        }

    public function down()
        {
            // We will define this in the next step
            $this->forge->dropColumn('reservation_payment', 'remaining_payment');
        }
}
