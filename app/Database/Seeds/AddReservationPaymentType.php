<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AddReservationPaymentType extends Seeder
{
    public function run()
    {
        $data = [
            [
                'reservation_payment_type_name' => 'DP/Tanda Jadi',
            ],
            [
                'reservation_payment_type_name' => 'Pelunasan',
            ]
        ];

        $this->db->table('reservation_payment_type')->insertBatch($data);
    }
}
