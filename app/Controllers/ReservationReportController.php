<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Reservation;

class ReservationReportController extends BaseController
{
    public function index()
    {
        $fleet_type_reserved_model = new FleetTypeReserved();
        $fleet_reserved = $fleet_type_reserved_model->select('*')->select('((DATEDIFF(end_date, start_date)+1)*rental_price+fuel_costs+driver_fees+toll_fees+conductor_fees) as total_price')->getAllHasAssignedFleet();
        //unsigned bigint workaround for total margin, allowing negative result
        if(!empty($fleet_reserved)){
           foreach ($fleet_reserved as $fr_key => $fr_value) {
                $total_costs = $fr_value['tr_fuel_costs']+$fr_value['tr_toll_fees']+$fr_value['tr_driver_fees']+$fr_value['tr_conductor_fees'];
                $total_margin = $fr_value['total_price']-$total_costs;
                $fleet_reserved[$fr_key]['total_margin'] = $total_margin;
           }
        }
        $pager = service('pager');

        // Define items per page
        $perPage = 8; 

        // Get the current page from the URL query string (e.g., ?page=2)
        $currentPage = $this->request->getVar('page') ?: 1;

        // Manually paginate the array
        $paginatedData = array_slice($fleet_reserved, ($currentPage - 1) * $perPage, $perPage);

        // Configure the Pager
        $pager = $pager->makeLinks($currentPage, $perPage, count($fleet_reserved),'custom');

        $viewData = [
            'items' => $paginatedData,
            'pager' => $pager,
        ];

        session()->set(['title'=> 'Laporan Perjalanan']);
        return view('trip_report/trip_report_index',$viewData);
    }

    public function create($reservation_id)
    {
        session()->set(['title'=>'Isi Laporan']);
        if (! $this->request->is('post')) {
            $reservation_model = new Reservation();
            $reservation = $reservation_model->getDuration()->joinFleet()->find($reservation_id);
            $viewData = [
                'reservation' => $reservation,
            ];
            return view('reservation_report/reservation_report_create',$viewData);
        }else{
            $this->db->transStart();
            $data = [
                'tr_fuel_costs'=>$this->request->getPost('tr_fuel_costs') ?: 0,
                'tr_toll_fees'=>$this->request->getPost('tr_toll_fees') ?: 0,
                'tr_driver_fees'=>$this->request->getPost('tr_driver_fees') ?: 0,
                'tr_conductor_fees'=>$this->request->getPost('tr_conductor_fees') ?: 0,
                'tr_additional_information'=>$this->request->getPost('tr_additional_information') ?: '-',
                'is_reported' => true,
            ];
            
            $reservation_model = new Reservation();
            $errors = [];
            $errors = array_merge($errors, $reservation_model->errors());

            if (! $reservation_model->update($this->request->getPost('reservation_id'),$data)) {
                // Validation failed, handle errors
                //print_r($fleet_type_reserved_model->errors());
                //return redirect()->back()->withInput()->with('errors', $reservation_model->errors());
                $errors = array_merge($errors, $reservation_model->errors());
            }
            // Validation failed, return errors as JSON
            if(!empty($errors)){
                $this->db->transRollback();
                $reply['status'] = 'Pengisian form tidak sesuai';
                $reply['errors'] = $errors; 
                return $this->response->setJSON($reply)->setStatusCode(400);
            }else{
                $this->db->transCommit();
                return $this->response->setJSON([
                    'status' => 'Success',
                    'redirect_to' => 'reservation/'.$reservation_id,
                ])->setStatusCode(200);
            }            
        }
    }
    public function clearReport()
    {
        $this->db->transStart();
        $data = [
            'tr_fuel_costs'=>null,
            'tr_toll_fees'=>null,
            'tr_driver_fees'=>null,
            'tr_conductor_fees'=>null,
            'tr_additional_information'=>null,
            'is_reported' => false,
        ];
        $reservation_model = new Reservation();
        if (! $reservation_model->update($this->request->getPost('reservation_id'),$data)) 
        {
            $errors = array_merge($errors, $reservation_model->errors());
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
                'Info' => 'Laporan Crew Berhasil Dihapus',
                'redirect_to' => 'reservation/'.$this->request->getPost('reservation_id'),
            ])->setStatusCode(200);
        } 
    }
}