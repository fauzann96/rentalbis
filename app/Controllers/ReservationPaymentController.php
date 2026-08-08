<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Reservation;
use App\Models\ReservationPayment;

class ReservationPaymentController extends BaseController
{
    public function create($reservation_id)
    {
        $reservation_model = new Reservation();
        
        if (! $this->request->is('post')) {
            $reservation = $reservation_model->select('reservation.*')->getAmountPaid()->find($reservation_id);
            $total_price = $reservation['rental_price'];
            $total_paid = $reservation_model->getAmountPaid()->find($reservation_id)['amount_paid'];
            $viewData = [
                'reservation' => $reservation,
                'remaining_payment' =>$total_price-$total_paid,
            ];
            //print_r($viewData);
            return view('reservation_payment/reservation_payment_form',$viewData);
        }else{
            $db = \Config\Database::connect('default');
            $db->transStart();
            $errors = [];
            $payment_data = [
                'reservation_seq' =>$this->request->getPost('reservation_seq'),
                'reservation_payment_date' => $this->request->getPost('reservation_payment_date'),
                'reservation_payment_type_seq' =>$this->request->getPost('reservation_payment_type_seq'),
                'payment_amount' => $this->request->getPost('payment_amount'),
                'remaining_payment' => $this->request->getPost('remaining_payment'),
                'amount_text'=> $this->request->getPost('amount_text'),
                'payment_information' => $this->request->getPost('payment_information'),
            ];

            $payment_model = new ReservationPayment();

            if (! $payment_model->validate($payment_data)) {
                // Validation failed, return errors as JSON
                $errors = array_merge($errors, $payment_model->errors());
            }else{
                $payment_model->save($payment_data);
                $payment_id = $payment_model->id;
            }

            if(!empty($errors)){
                $db->transRollback();
                $reply['status'] = 'Pengisian form tidak sesuai';
                $reply['errors'] = $errors; 
                return $this->response->setJSON($reply)->setStatusCode(400);
            }else{
                $db->transCommit();
                return $this->response->setJSON([
                    'status' => 'Success',
                    'redirect_to' => $payment_data['reservation_seq'],
                ])->setStatusCode(200);
            }

        }
    }
    public function delete($reservation_seq,$reservation_payment_id)
    {
        $payment_model = new ReservationPayment();
        //$reservation_seq = $payment_model->select('*')->find(19); 
        //echo $reservation_payment_id;
        print_r($reservation_seq);
        if ($payment_model->delete($reservation_payment_id) === false) {
            // ❌ Validation failed
            $errors = $payment_model->errors();
            return redirect()->back()->withInput()->with('errors', $errors);
            //return view('fleet_type/fleet_type_create', ['errors' => $errors]);
        }else{
            return redirect()->to('/reservation/'.$reservation_seq);
        }
    }
    public function update($reservation_seq,$reservation_payment_id)
    {
        $this->db->transStart();
        $reservation_model = new Reservation();
        $payment_model = new ReservationPayment();
        if (! $this->request->is('post')) {
            $reservation = $reservation_model->find($reservation_seq);
            $reservation_payment = $payment_model->find($reservation_payment_id);
                $viewData = [
                    'reservation' => $reservation,
                    'payment' => $reservation_payment,
                ];
            return view('reservation_payment/reservation_payment_form',$viewData);
        }else{
            $errors = [];
            $payment_data = [
                'reservation_seq' =>$this->request->getPost('reservation_seq'),
                'reservation_payment_date' => $this->request->getPost('reservation_payment_date'),
                'reservation_payment_type_seq' =>$this->request->getPost('reservation_payment_type_seq'),
                'payment_amount' => $this->request->getPost('payment_amount'),
                'amount_text'=> $this->request->getPost('amount_text'),
                'payment_information' => $this->request->getPost('payment_information'),
            ];
            $errors = [];
            $payment_model = new ReservationPayment();
            if ($payment_model->update($this->request->getPost('reservation_payment_id'),$payment_data) === false) {
                // ❌ Validation failed
                array_push($errors, $payment_model->errors());
            }

            if(!empty($errors)){
                $this->db->transRollback();
                $reply['status'] = 'Pengisian form tidak sesuai';
                $reply['errors'] = $errors; 
                return $this->response->setJSON($reply)->setStatusCode(400);
            }else{
                $this->db->transCommit();
                return $this->response->setJSON([
                    'status' => 'Success',
                    'redirect_to' => $reservation_seq,
                ])->setStatusCode(200);
            }
        }
    }
}
