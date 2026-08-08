<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ApiTripReport extends BaseController
{
    public function datatables()
    {
        $request = service('request');

        $draw   = $request->getPost('draw');
        $start  = $request->getPost('start');
        $length = $request->getPost('length');
        $search = $request->getPost('search')['value'];
        $orderColumnIndex = $this->request->getPost('order')[0]['column']; 
        $orderDir = $this->request->getPost('order')[0]['dir']; 
        $orderColumnName = $this->request->getPost('columns')[$orderColumnIndex]['name'];
        
        $model = model('BookingVehicle');
        $builder = $model->select('booking_vehicles.id,booking_vehicles.rental_price,bookings.destination,bookings.customer_name,bookings.start_date,bookings.end_date,vehicles.name as vehicle_name,trip_reports.id as trip_report_id')
        ->join('bookings','booking_vehicles.booking_id = bookings.id','left')
        ->join('vehicles','booking_vehicles.vehicle_id = vehicles.id','left')
        ->join('trip_reports','booking_vehicles.id=trip_reports.booking_vehicle_id','left');

        $reportStatus = $this->request->getGet('report_status');
        $check = '';
        if(!empty($reportStatus)){
            
            if($reportStatus == 'sudah laporan'){
                $check = 12;
                $builder->where('trip_reports.id !=',null);
            }else if($reportStatus == "belum laporan"){
                $check = 13;
                $builder->where('trip_reports.id',null);
            }
        }

        if (!empty($search)) {

            $builder->groupStart()
                //->like('vehicles.name', $search)
                //->orLike('bookings.destination', $search)
                ->groupEnd();
        }

        $recordsFiltered = clone $builder;

        $totalFiltered = $builder->countAllResults(false);

        if (!empty($orderColumnName) && $orderColumnName !== 'no') {
            $builder->orderBy($orderColumnName, $orderDir);
        }
        $records = $builder     
            ->findAll($length, $start);


        $totalRecords = model('BookingVehicle')->countAll();

        $data = [];

        foreach ($records as $row){

            //get each expenses detail
            $expenses = model('TripExpense')->select('expense_category,amount')->where('trip_report_id',$row['trip_report_id'])->findAll();
            $totalExpenses = array_sum(array_column($expenses, 'amount'));
            $data[] = [
                'id' => $row['id'],
                'start_date' => $row['start_date'],
                'end_date'=>$row['end_date'],
                'vehicle_name' => $row['vehicle_name'],
                'customer_name'=>$row['customer_name'],
                'destination'=>$row['destination'],
                'rental_price'=>$row['rental_price'],
                'total_expenses'=> $totalExpenses,
                'margin' => $row['rental_price']-$totalExpenses,
                'trip_report_id' => $row['trip_report_id'] ?: "Belum Laporan",
                'expenses' => $expenses,
            ];
        }

        return $this->response->setJSON([
            "check" =>$check,
            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalFiltered,
            "data" => $data,
            'token' => csrf_hash()
        ]);
    }

    public function update()//unused
    {

        if (!$this->request->isAJAX()) {
            return redirect()->back();
        }

        $user = model('Vehicle')->find($this->request->getPost('id'));

        if (!$user) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status' => false,
                    'message' => 'Vehicle not found',
                    'token' => csrf_hash()
                ]);
        }

        $rules = [
            'name' => 'required',
            'vehicle_type_id' => 'required',
        ];

        if (!$this->validate($rules)) {

            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status' => false,
                    'errors' => $this->validator->getErrors(),
                    'token' => csrf_hash()
                ]);
        }

        model('Vehicle')->update($this->request->getPost('id'), [
            'name' => $this->request->getPost('name'),
            'vehicle_type_id' => $this->request->getPost('vehicle_type_id'),
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Vehicle updated successfully',
            'token' => csrf_hash()
        ]);
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'booking_vehicle_id' => 'required',
            'expenses'=>'required'
        ];

        if (!$this->validate($rules)) {

            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status' => false,
                    'errors' => $validation->getErrors(),
                    'token' => csrf_hash()
                ]);
        }

  

       // $db = \Config\Database::connect();
        //$db->transStart();
        $expenses = json_decode($this->request->getPost('expenses'), true);
        $totalExpenses = array_sum(array_column($expenses, 'amount'));
        $tripReportModel = model('TripReport');
        $tripReportModel->insert([
            'booking_vehicle_id' => $this->request->getPost('booking_vehicle_id'),
            'vehicle_type_id' => $this->request->getPost('vehicle_type_id'),
            'total_expenses' =>$totalExpenses,
        ]);
        // Ambil ID dari trip report yang baru saja dibuat
        $tripReportId = $tripReportModel->getInsertID();


        // B. LOOPING UNTUK INSERT DETAIL BIAYA KE DUA TABEL (trip_expenses & cash_flows)
        foreach ($expenses as $item) {
            $tripExpenseModel = model('TripExpense');
            // --- Langkah 1: Simpan ke Detail Trip Expenses ---
            $tripExpenseModel->insert([
                'trip_report_id'   => $tripReportId,
                'expense_category' => $item['category'],
                'amount'           => $item['amount'] ?: 0,
                'note'      => null,
            ]);
            /* nanti
            // Map kategori text ke ID Kategori Transaksi di Cash Flow
            // Misal: Kategori 'Biaya Operasional Trip' di tabel transaction_categories memiliki ID = 3
            $cashFlowCategoryId = 3; 

            // --- Langkah 2: Simpan Otomatis ke Jurnal Arus Kas (Cash Flows) ---
            $db->table('cash_flows')->insert([
                'transaction_date' => date('Y-m-d'),
                'category_id'      => $cashFlowCategoryId,
                'booking_id'       => $bookingId,  // Dikaitkan ke Booking agar bisa dihitung net profitnya
                'vehicle_id'       => $vehicleId,  // Dikaitkan ke Bis agar tahu pengeluaran per armada
                'debit'            => 0.00,        // Karena biaya, uang masuk kosong
                'credit'           => $item['amount'], // Uang keluar diisi sesuai nominal biaya
                'description'      => "Biaya Trip (" . $item['category'] . "): " . $item['notes'],
                'created_at'       => date('Y-m-d H:i:s')
            ]);*/
        }

            // 3. Selesaikan Transaksi
           /* $db->transComplete();

            if ($db->transStatus() === FALSE) {
                return $this->response->setJSON(['status' => false, 'message' => 'Gagal menyimpan arus kas']);
            }*/

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Trip Report Created successfully.',
            'token' => csrf_hash()
        ]);
    }

    public function delete()
    {
        // Prevent deletion if already given
      /*  if (model('Trip')->isInvoiced($id)) {

            echo json_encode([
                'status' => false,
                'message' => 'This trip has already been included in an invoice and cannot be deleted.'
            ]);

            return;
        }*/

        model('TripReport')->delete($this->request->getPost('id'));

        echo json_encode([
            'status' => true,
            'token' => csrf_hash()
        ]);
    }
    public function show($id) //unused
    {
        $data = model('Vehicle')->find($id);

        if (!$data) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'message' => 'Vehicle not found.',
                    'token' => csrf_hash(),
                ]);
        }

        return $this->response->setJSON([
                'data' => $data,
                'token' => csrf_hash(),
            ]);;
    }

}
