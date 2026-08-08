<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ApiBooking extends BaseController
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

        $model = model('Booking');
        $builder = $model
            ->select('bookings.*,sum(booking_vehicles.rental_price) as total_price')
            ->join('booking_vehicles','booking_vehicles.booking_id = bookings.id','left')
            ->groupBy('bookings.id');

        if (!empty($search)) {

            $builder->groupStart()
                ->like('bookings.customer_name', $search)
                ->orLike('bookings.customer_phone', $search)
                ->orLike('bookings.destination', $search)
                ->groupEnd();
        }

        $recordsFiltered = clone $builder;

        $totalFiltered = $builder->countAllResults(false);

        if (!empty($orderColumnName) && $orderColumnName !== 'no') {
            $builder->orderBy($orderColumnName, $orderDir);
        }
        $records = $builder          
            ->findAll($length, $start);

        $totalRecords = model('Booking')->countAll();

        $data = [];

        foreach ($records as $row){
            //cek apakah sudah laporan
            $trip_report = model('BookingVehicle')
                        ->select('booking_vehicles.id as booking_vehicle_id,trip_reports.id as trip_report_id')
                        ->where('booking_id',$row['id'])
                        ->join('trip_reports','booking_vehicles.id = trip_reports.booking_vehicle_id','left')
                        ->findAll();
            $status_laporan = 'Belum Laporan'; // Default status jika data kosong

            if (!empty($trip_report)) {
                $total_vehicles = count($trip_report);
                $reported_count = 0;

                // Loop untuk menghitung berapa yang tidak null
                foreach ($trip_report as $report) {
                    if (!is_null($report['trip_report_id'])) {
                        $reported_count++;
                    }
                }

                // Tentukan status berdasarkan hasil hitungan
                if ($reported_count === 0) {
                    $status_laporan = 'Belum Laporan';
                } elseif ($reported_count === $total_vehicles) {
                    $status_laporan = 'Sudah Laporan';
                } else {
                    $status_laporan = 'Laporan Belum Lengkap';
                }
            }

            //cek pembayaran
            $payment = model('Payment')
                ->select('sum(payments.payment_amount) as paid')
                ->where('booking_id',$row['id'])
                ->groupBy('booking_id')->first();
            $status_pembayaran = "Belum Bayar";
            if (!empty($payment)) {

                if($payment['paid'] == $row['total_price']){
                    $status_pembayaran = 'Lunas';
                }else if($payment['paid'] <= $row['total_price']){
                    $status_pembayaran = 'Belum Lunas';
                }else if($payment['paid'] > $row['total_price']){
                    $status_pembayaran = 'Lebih Bayar';
                }
            }

            $data[] = [

                "id" => $row['id'],
                "code" => $row['code'],
                "start_date"=>$row["start_date"],
                "end_date"=>$row["end_date"],
                "customer_name" => $row['customer_name'],
                "customer_phone" => $row['customer_phone'],
                "destination" => $row['destination'],
                "total_price" => $row['total_price'],
                "status_laporan" => $status_laporan,
                "status_pembayaran" => $status_pembayaran,
            ];
        }

        return $this->response->setJSON([

            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalFiltered,
            "data" => $data,
            'token' => csrf_hash()
        ]);
    }

    public function update()
    {

        if (!$this->request->isAJAX()) {
            return redirect()->back();
        }

        $user = model('Booking')->find($this->request->getPost('id'));

        if (!$user) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status' => false,
                    'message' => 'User not found',
                    'token' => csrf_hash()
                ]);
        }

        $rules = [
            'customer_name' => 'required',
            'customer_phone' => 'required',
            'date' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'destination' => 'required',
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

        model('Booking')->update($this->request->getPost('id'), [
            'customer_name' => $this->request->getPost('customer_name'),
            'customer_phone' => $this->request->getPost('customer_phone'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'destination' => $this->request->getPost('destination'),
            'note'=>$this->request->getPost('note'),
            'price_include' => $this->request->getPost('price_include'),
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Booking info updated successfully',
            'token' => csrf_hash()
        ]);
    }

    public function store()
    {
        $validation = \Config\Services::validation();


        $rules = [

            'customer_name' => 'required',
            'date' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'destination' => 'required',
            'vehicles' =>'required',
            'payment_amount' =>'required',
            'method' => 'required',
        ];

        $errors = [];
        $total_price = 0;
        $vehicles = json_decode($this->request->getPost('vehicles'),true);
        if(empty($vehicles)){
            $errors = [
                'vehicles' => "No vehicles booked",
            ];
        }else{
            $dups = 0;
            $total_vehicles = count($vehicles);
            foreach ($vehicles as $vkey => $vvalue) {
                $temp = $vvalue['vehicle_id'];
                for ($vIndex=$vkey; $vIndex < $total_vehicles-1; $vIndex++) { 
                    if($temp == $vehicles[$vIndex]['vehicle_id']){
                        $dups ++;
                    }
                }
                $total_price =+ $vvalue['rental_price'];
            }
            if($dups > 0){
                $errors = [
                    'vehicles' => "Duplicates found",
                ];
            }
            if($this->request->getPost('payment_amount') > $total_price){
                $errors = [
                    'payment_amount' => "Overpaid",
                ];
            }
        }


        if (!$this->validate($rules) || !empty($error)) {
            $errors = array_merge($errors,$validation->getErrors());
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status' => false,
                    'errors' => $errors,
                    'token' => csrf_hash()
                ]);
        }


        
        $bookingId = model('Booking')->insert([
            'code'=>model('Booking')->generateCode(),
            'customer_name' => $this->request->getPost('customer_name'),
            'customer_phone' => $this->request->getPost('customer_phone'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'destination' => $this->request->getPost('destination'),
            'note'=>$this->request->getPost('note'),
            'price_include' => $this->request->getPost('price_include'),

        ]);

        $bookingVehicles = json_decode($this->request->getPost('vehicles'), true);
        $count = 0;

        foreach ($bookingVehicles as $key => $value) {
            $count++;
            model('BookingVehicle')->insert([
                'booking_id'=>$bookingId,
                'vehicle_id'=>$value['vehicle_id'],
                'rental_price'=>$value['rental_price']
            ]);
     
        }

        $payment_type = 'Down Payment';
        if($this->request->getPost('payment_amount') == $total_price ){
            $payment_type = 'Settlement';
        }
        $paymentId = model('Payment')->insert([
            'date' => date('Y-m-d'),
            'booking_id' => $bookingId,
            'payment_type'=>$payment_type,
            'payment_amount'=>$this->request->getPost('payment_amount'),
            'method'=>$this->request->getPost('method'),
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Booking created successfully.',
            'token' => csrf_hash(),
            'booking_id' => $bookingId,
            'payment_id' => $paymentId,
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

        model('Booking')->delete($this->request->getPost('id'));

        echo json_encode([
            'status' => true,
            'token' => csrf_hash()
        ]);
    }
    public function show($id)
    {
        $data = model('Booking')->select("bookings.*,sum(booking_vehicles.rental_price) as total_price")
        ->join('booking_vehicles','booking_vehicles.booking_id = bookings.id','left')
        ->groupBy('bookings.id')
        ->find($id);

        if (!$data) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'message' => 'Customer not found.',
                    'token' => csrf_hash(),
                ]);
        }
        $total_paid = model("Payment")->select('sum(payment_amount) as total_paid')->where('booking_id',$id)->groupBy('booking_id')->first();
        if($total_paid){
            $total_paid = $total_paid['total_paid'];
        }else{
            $total_paid = 0;
        }
        $data['total_paid'] = $total_paid;
        $data['outstanding'] = $data['total_price'] - $data['total_paid'];
        $bookingVehicles = model('BookingVehicle')
        ->select('booking_vehicles.*,vehicles.vehicle_type_id,vehicles.id as vehicle_id,vehicles.name as vehicle_name, vehicle_types.name as vehicle_type_name')
        ->where('booking_id',$id)
        ->join('vehicles','booking_vehicles.vehicle_id=vehicles.id','left')
        ->join('vehicle_types','vehicles.vehicle_type_id = vehicle_types.id','left')
        ->findAll();

        $data['vehicles'] = $bookingVehicles;

        $payments = model('Payment')->select('payment_amount,payment_type,method,date')
        ->where('booking_id',$id)->findAll();

        $data['payments'] = $payments;


        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
            'token' => csrf_hash(),
        ]);;
    }

    public function options($paymentStatus = "paid")
    {
        $bookings = model('Booking')
            ->select('bookings.id,destination,customer_name,start_date,end_date,sum(booking_vehicles.rental_price) as total_price')
            ->orderBy('start_date', 'ASC')
            ->join('booking_vehicles','booking_vehicles.booking_id = bookings.id','left')
            ->groupBy('bookings.id')
            ->findAll();

        $data=[];

        foreach ($bookings as $key => $value) {
            $payment = model('Payment')->select('sum(payments.payment_amount) as paid')->where('payments.booking_id',$value['id'])->groupBy('payments.booking_id')->first();
            if(empty($payment)){
                $payment = ['paid' => 0];
            }
            if( $paymentStatus == "with-outstanding"){
                if ($value['total_price'] != $payment['paid']) {
                    $data[] = [
                        'id' => $value['id'],
                        'customer_name' => $value['customer_name'],
                        'destination' => $value['destination'],
                        'start_date' => $value['start_date'],
                        'end_date' => $value['end_date'],
                        'total_price' => $value['total_price'],
                        'paid' => $payment['paid'],
                    ];
                }
            }else{
                $data[] = [
                    'id' => $value['id'],
                    'customer_name' => $value['customer_name'],
                    'destination' => $value['destination'],
                    'start_date' => $value['start_date'],
                    'end_date' => $value['end_date'],
                    'total_price' => $value['total_price'],
                    'paid' => $payment['paid'],
                    'ad'=>$paymentStatus,
                ];
            }

        }


        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
            'token' => csrf_hash(),
        ]);
    }
}
