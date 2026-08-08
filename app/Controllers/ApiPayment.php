<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ApiPayment extends BaseController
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
            ->select('bookings.*,COALESCE(SUM(payments.payment_amount),0) as total_paid')
            ->join('payments','bookings.id = payments.booking_id','left')
            ->groupBy('bookings.id');


        if (!empty($search)) {

            $builder->groupStart()
                ->like('bookings.customer_name', $search)
                ->orLike('bookings.code', $search)
                ->groupEnd();
        }

        $this->request->getGet('category');

        $recordsFiltered = clone $builder;

        $totalFiltered = $builder->countAllResults(false);

        if (!empty($orderColumnName) && $orderColumnName !== 'no') {
            $builder->orderBy($orderColumnName, $orderDir);
        }
        $records = $builder     
            ->findAll($length, $start);

        $totalRecords = model('Payment')->countAll();

        $data = [];

            foreach ($records as $row){
            //kalkulasi ongkos rental
            $rental_price = model('BookingVehicle')
                ->select('COALESCE(SUM(booking_vehicles.rental_price),0) as total_price')
                ->where('booking_id',$row['id'])
                ->groupBy('booking_id')->first();

            //tambahan filter lunas blm lunas
            $payment_status = $this->request->getGet('payment_status');
            $status_pembayaran = "Belum Bayar";
            if(!empty($payment_status)){
                if($payment_status == "lunas"){
                    if($row['total_paid'] == $rental_price['total_price']){
                        $status_pembayaran = 'Lunas';
                        $data[] = [
                            "id" => $row['id'],
                            "code" => $row['code'],
                            "customer_name" => $row['customer_name'],
                            "total_paid" => $row['total_paid'],
                            "total_price" => $rental_price['total_price'],
                            "outstanding" => $row['total_paid']-$rental_price['total_price'],
                            "status_pembayaran" => $status_pembayaran,
                        ];
                    }
                }else if($payment_status == "belum lunas"){
                    if($row['total_paid'] < $rental_price['total_price']){
                        $status_pembayaran = 'Belum Lunas';
                        $data[] = [
                            "id" => $row['id'],
                            "code" => $row['code'],
                            "customer_name" => $row['customer_name'],
                            "total_paid" => $row['total_paid'],
                            "total_price" => $rental_price['total_price'],
                            "outstanding" => $row['total_paid']-$rental_price['total_price'],
                            "status_pembayaran" => $status_pembayaran,
                        ];
                    }
                }
            }else{
                if($row['total_paid'] == $rental_price['total_price']){
                    $status_pembayaran = 'Lunas';
                }else if($row['total_paid'] < $rental_price['total_price']){
                    $status_pembayaran = 'Belum Lunas';
                }else{
                    $status_pembayaran = 'Lebih Bayar';
                }
                $data[] = [
                    "id" => $row['id'],
                    "code" => $row['code'],
                    "customer_name" => $row['customer_name'],
                    "total_paid" => $row['total_paid'],
                    "total_price" => $rental_price['total_price'],
                    "outstanding" => $row['total_paid']-$rental_price['total_price'],
                    "status_pembayaran" => $status_pembayaran,
                ];
            }
             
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

        $payment = model('Payment')->find($this->request->getPost('id'));

        if (!$payment) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status' => false,
                    'message' => 'Payment not found',
                    'token' => csrf_hash()
                ]);
        }

        //get total paid
        $totalPayment = model('Payment')->select('sum(payments.payment_amount) as paid')->where('payments.booking_id',$payment['booking_id'])->groupBy('payments.booking_id')->first();

        $rules = [
            'id' =>'required',
            'payment_type' => 'required',
            'method' => 'required',
            'date' => 'required',
            'payment_amount' => 'required',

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

        model('Payment')->update($this->request->getPost('id'), [
            'payment_type' => $this->request->getPost('payment_type'),
            'method' => $this->request->getPost('method'),
            'date' => $this->request->getPost('date'),
            'payment_amount' => $this->request->getPost('payment_amount'),

        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Payment updated successfully',
            'token' => csrf_hash()
        ]);
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $rules = [

            'booking_id' => 'required',
            'payment_type' => 'required',
            'method' => 'required',
            'date' => 'required',
            'payment_amount' => 'required',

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

        $newId = model('Payment')->insert([

            'booking_id' => $this->request->getPost('booking_id'),
            'payment_type' => $this->request->getPost('payment_type'),
            'method' => $this->request->getPost('method'),
            'date' => $this->request->getPost('date'),
            'payment_amount' => $this->request->getPost('payment_amount'),

        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Payment created successfully.',
            'data' => [
                'payment_id' => $newId,
            ],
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

        model('Payment')->delete($this->request->getPost('id'));

        echo json_encode([
            'status' => true,
            'message' => 'Payment deleted',
            'token' => csrf_hash()
        ]);
    }
    public function show($id)
    {
        $data = model('Payment')->find($id);

        if (!$data) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'message' => 'Payment not found.',
                    'token' => csrf_hash(),
                ]);
        }

        $bookingData = model('Booking')->select('customer_name,destination,start_date,end_date,sum(booking_vehicles.rental_price) as total_price')->where('bookings.id',$data['booking_id'])->join('booking_vehicles','booking_vehicles.booking_id = bookings.id','left')->groupBy('bookings.id')->first();

        $data['booking'] = $bookingData;

        return $this->response->setJSON([
                'data' => $data,
                'token' => csrf_hash(),
            ]);;
    }

    public function paymentSummary()
    {
        $id = $this->request->getGet('booking_id');
        $data = model('Booking')->select('bookings.id,bookings.code,bookings.customer_name')->find($id);

        if (!$data) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'message' => 'Payment not found.',
                    'token' => csrf_hash(),
                ]);
        }

        $total_price = model('BookingVehicle')->select('COALESCE(SUM(booking_vehicles.rental_price),0) as total_price')->where('booking_id',$id)->groupBy('booking_id')->first();
        $total_paid = model('Payment')->select('COALESCE(sum(payments.payment_amount),0) as total_paid')->where('booking_id',$id)->groupBy('booking_id')->first();

        if(!empty($total_price)){
            $data['total_price'] = $total_price['total_price'];
        }else{
             $data['total_price']= 0;
        }

        if(!empty($total_paid)){
            $data['total_paid'] = $total_paid['total_paid'];
        }else{
             $data['total_paid']= 0;
        }

        $data['outstanding'] = abs($data['total_paid']-$data['total_price']);
        

        return $this->response->setJSON([
            'status'=> true,
            'data' => $data,
            'token' => csrf_hash(),
        ]);;
    }

    public function bookingPayments()
    {
        // code...
        $booking_id = $this->request->getGet('booking_id');
        if(!empty($booking_id)){
            $data = model('Payment')->select('payments.id,payment_type,payment_amount,method,date,customer_name,code')->where('booking_id',$booking_id)->join('bookings','payments.booking_id=bookings.id','left')->findAll();
            return $this->response->setJSON([
                'status'=> true,
                'data' => $data,
                'token' => csrf_hash(),
            ]);;
        }else{
            return $this->response->setJSON([
                'status'=> false,
                'message' => "Invalid parameter",
                'token' => csrf_hash(),
            ]);;
        }

    }
}
