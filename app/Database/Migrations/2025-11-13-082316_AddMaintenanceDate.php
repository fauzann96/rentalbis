<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class AddMaintenanceDate extends Migration
{
    public function up()
        {
            $fields = [
                'fleet_maintenance_date' => [
                    'type'       => 'DATE',
                    'after'      => 'fleet_maintenance_id',
                    'null'       => false,
                    'default' => new RawSql('CURRENT_TIMESTAMP'),
                ],
            ];
            $this->forge->addColumn('fleet_maintenance', $fields);
        }

    public function down()
        {
            // We will define this in the next step
            $this->forge->dropColumn('fleet_maintenance', 'maintenance_date');
        }
}
