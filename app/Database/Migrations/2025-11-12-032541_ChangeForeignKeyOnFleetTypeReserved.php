<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangeForeignKeyOnFleetTypeReserved extends Migration
{
    public function up()
    {
        $this->db->disableForeignKeyChecks();

        // Drop the old foreign key (replace 'my_table_old_fk' with actual name)
        $this->forge->dropForeignKey('fleet_type_reserved','fleet_type_reserved_reservation_seq_foreign'); 

        // Add the new foreign key
        $this->forge->addForeignKey('reservation_seq','reservation', 'reservation_id', 'CASCADE', 'CASCADE');

        $this->db->enableForeignKeyChecks();
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();


        $this->forge->dropForeignKey('fleet_type_reserved', '  fleet_type_reserved_reservation_seq_foreign'); 

        // Add the new foreign key
        $this->forge->addForeignKey('reservation_seq', 'reservation', 'reservation_id', 'CASCADE', 'RESTRICT');

        $this->db->enableForeignKeyChecks();
        // Revert changes in the down method (e.g., drop new FK, add old FK back)
    }
}
