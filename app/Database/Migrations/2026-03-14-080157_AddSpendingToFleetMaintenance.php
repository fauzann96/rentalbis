<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSpendingToFleetMaintenance extends Migration
{
    public function up()
        {
            $this->db->disableForeignKeyChecks();
            $fields = [
                'spending_seq' => [
                    'type'       => 'INT',
                    'unsigned' => true,
                    'after'      => 'maintenance_information',
                    'null'       => false,
                ],
            ];
            $this->forge->addColumn('fleet_maintenance', $fields);
            $this->forge->addKey('spending_seq', false,true);
            $this->forge->addForeignKey('spending_seq', 'spending', 'spending_id', 'CASCADE', 'CASCADE');
            $this->forge->processIndexes('fleet_maintenance'); // Apply changes to the table
            $this->db->enableForeignKeyChecks();
            $this->forge->dropColumn('fleet_maintenance', 'maintenance_costs');
        }

    public function down()
        {
            $this->db->disableForeignKeyChecks();
            // We will define this in the next step
            $this->forge->dropForeignKey('fleet_maintenance','fleet_maintenance_spending_seq_foreign');
            $this->forge->dropKey('fleet_maintenance','spending_seq');
            $this->forge->dropColumn('fleet_maintenance', 'spending_seq');
            $this->db->enableForeignKeyChecks();
            $fields = [
                'maintenance_costs' => [
                    'type' => 'INT',
                    'unsigned'       => true,
                    'null'       => false,
                ],
            ];
            $this->forge->addColumn('fleet_maintenance', $fields);
        }
}
