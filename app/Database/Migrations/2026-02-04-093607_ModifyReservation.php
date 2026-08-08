<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ModifyReservation extends Migration
{
    public function up()
        {
            $fields = [
                'fleet_seq' => [
                    'type'       => 'INT',
                    'unsigned' => true,
                    'after'      => 'destination',
                    'null'       => false,
                ],
                'rental_price' => [
                    'type'       => 'INT',
                    'unsigned' => true,
                    'after'      => 'fleet_seq',
                    'null'       => false,
                ],
                'price_include_text' => [
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'after'      => 'rental_price',
                    'null'       => true,
                    'default'    => null,
                ],
                'price_exclude_text' => [
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'after'      => 'price_include_text',
                    'null'       => true,
                    'default'    => null,
                ],
            ];
            $this->forge->addColumn('reservation', $fields);
            $this->db->disableForeignKeyChecks();
            $this->forge->addForeignKey('fleet_seq','fleet','fleet_id','CASCADE','');
            $this->forge->processIndexes('reservation');
            $this->db->enableForeignKeyChecks();
        }

    public function down()
        {
            // We will define this in the next step
            $this->db->disableForeignKeyChecks();
            $this->forge->dropForeignKey('reservation','reservation_fleet_seq_foreign');
            $this->forge->processIndexes('reservation');
            $this->db->enableForeignKeyChecks();
            $this->forge->dropColumn('reservation', 'rental_price');
            $this->forge->dropColumn('reservation', 'fleet_seq');
            $this->forge->dropColumn('reservation', 'price_include_text');
            $this->forge->dropColumn('reservation', 'price_exclude_text');
        }
}
