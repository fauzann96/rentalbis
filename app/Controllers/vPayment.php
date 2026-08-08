<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class VPayment extends BaseController
{
    public function __construct(){
        session()->set(['page_title'=>'Payment']);
    }
    public function index(): string
    {   
        $paymentStatus =$this->request->getGet('payment_status');
        if(!empty($paymentStatus)){
            if($paymentStatus == 'lunas'){
                session()->set(['page_title'=>'Payment Sudah Lunas']);
            }else{
                session()->set(['page_title'=>'Payment Belum Lunas']);
            }
        }else{
            session()->set(['page_title'=>'Payment Booking']);
        }
        $viewData = [
            "payment_status" => $payment_status = $this->request->getGet('payment_status'),
        ];
        return view('payment/index', $viewData);
    }

    public function create(): string
    {   
        $viewData=[
            'booking_id' => $this->request->getGet('booking_id'),
        ];
        return view('payment/create',$viewData);
    }

    public function view($id)
    {
        return view('payment/view', [
            'id' => $id
        ]);
    }

    public function edit($id)
    {
        return view('payment/edit', [
            'id' => $id
        ]);
    }

    public function receiptPrint($id)
    {   
        $paymentModel = model('Payment');
        $payment = $paymentModel
                    ->select('payments.*,bookings.price_include,bookings.customer_name,bookings.customer_phone,bookings.start_date,bookings.end_date,bookings.destination,count(booking_vehicles.id) as total_vehicles')
                    ->join('bookings','bookings.id=payments.booking_id','left')
                    ->join('booking_vehicles','booking_vehicles.booking_id=bookings.id','left')
                    ->find($id);

        $viewData = [
            'payment' => $payment,
        ];
        return view('payment/receipt_print', $viewData);
    }
}
