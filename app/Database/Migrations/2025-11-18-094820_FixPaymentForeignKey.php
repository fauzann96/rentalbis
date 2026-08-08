<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixPaymentForeignKey extends Migration
{
    public function up()
    {
        $this->db->disableForeignKeyChecks();

        $this->forge->dropForeignKey('reservation_payment', 'reservation_payment_reservation_seq_foreign');
        $this->forge->processIndexes('reservation_payment'); // Apply changes to the table

        $this->forge->addForeignKey('reservation_seq', 'reservation', 'reservation_id', 'CASCADE', 'CASCADE');
        $this->forge->processIndexes('reservation_payment');

    
        $this->db->enableForeignKeyChecks();
    }

    public function down()
    {
        // Revert changes in the down method (e.g., drop new FK, add old FK back)
    }
}


