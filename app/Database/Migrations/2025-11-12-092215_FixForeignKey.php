<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixForeignKey extends Migration
{
    public function up()
    {
        $this->db->disableForeignKeyChecks();

        $this->forge->addForeignKey('reservation_seq', 'reservation', 'reservation_id', 'CASCADE', 'CASCADE');
        $this->forge->processIndexes('fleet_type_reserved'); // Apply changes to the table

        $this->db->enableForeignKeyChecks();
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();


        $this->forge->dropForeignKey('fleet_type_reserved', '  fleet_type_reserved_reservation_seq_foreign'); 

        $this->db->enableForeignKeyChecks();
        // Revert changes in the down method (e.g., drop new FK, add old FK back)
    }
}
