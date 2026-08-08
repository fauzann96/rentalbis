<?php

namespace App\Models;

use CodeIgniter\Model;

class Booking extends Model
{
    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['code','customer_name','customer_phone','start_date','end_date','destination','note','price_include'];

    public function generateCode()
    {
        $datePrefix = date('ym'); // Hasilnya tahun dan bulan saat ini, misal: 2601
        $searchPattern = "BK-" . $datePrefix . "-";

        // Cari kode terakhir yang dibuat pada bulan berjalan
        $lastBooking = $this->select('code')
                            ->like('code', $searchPattern, 'after')
                            ->orderBy('code', 'DESC')
                            ->first();

        if ($lastBooking) {
            // Jika sudah ada data bulan ini, ambil 4 angka terakhir lalu tambah 1
            $lastNumber = (int) substr($lastBooking['code'], -4);
            $nextNumber = $lastNumber + 1;
        } else {
            // Jika data pertama pada bulan ini
            $nextNumber = 1;
        }

        // Susun string final dengan pad angka 4 digit (0001, 0002, dst)
        $newBookingCode = $searchPattern . sprintf('%04d', $nextNumber);

        return $newBookingCode;
    }

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
