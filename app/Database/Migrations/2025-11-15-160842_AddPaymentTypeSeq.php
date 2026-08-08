<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentTypeSeq extends Migration
{
    public function up()
        {
            $this->db->disableForeignKeyChecks();
            $fields = [
                'reservation_payment_type_seq' => [
                    'type'       => 'INT',
                    'unsigned' => true,
                    'after'      => 'amount_text',
                    'null'       => false,
                    'default' => 1,
                ],
            ];
            $this->forge->addColumn('reservation_payment', $fields);
            $this->forge->addForeignKey('reservation_payment_type_seq', 'reservation_payment_type', 'reservation_payment_type_id', 'CASCADE', 'RESTRICT');
            $this->forge->processIndexes('reservation_payment'); // Apply changes to the table
            $this->db->enableForeignKeyChecks();
        }

    public function down()
        {
            $this->db->disableForeignKeyChecks();
            // We will define this in the next step
            $this->forge->dropColumn('reservation_payment', 'reservation_payment_type_seq');
            $this->db->enableForeignKeyChecks();
        }
}
