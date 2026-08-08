<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDestinationColumnToReservationTable extends Migration
{
    public function up()
        {
            $fields = [
                'destination' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '50',
                    'after'      => 'phone_number',
                    'null'       => false, 
                ],
            ];
            $this->forge->addColumn('reservation', $fields);
        }

    public function down()
        {
            // We will define this in the next step
            $this->forge->dropColumn('reservation', 'destination');
        }

    //kalau di rollback, waktu input reservasi, destinasi akan error, yg sudah diinput bakal kosong juga destinasinya
}
