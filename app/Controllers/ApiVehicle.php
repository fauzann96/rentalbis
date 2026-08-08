<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ApiVehicle extends BaseController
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
        
        $model = model('Vehicle');
        $builder = $model
            ->select('vehicles.*,vehicle_types.name as vehicle_type_name, seat_configuration, seat_capacity')
            ->join('vehicle_types','vehicle_types.id = vehicle_type_id','left');

        if (!empty($search)) {

            $builder->groupStart()
                ->like('vehicles.name', $search)
                ->orLike('vehicle_types.name', $search)
                ->groupEnd();
        }

        $recordsFiltered = clone $builder;

        $totalFiltered = $builder->countAllResults(false);

        if (!empty($orderColumnName) && $orderColumnName !== 'no') {
            $builder->orderBy($orderColumnName, $orderDir);
        }
        $records = $builder          
            ->findAll($length, $start);

        $totalRecords = model('Vehicle')->countAll();

        $data = [];

        foreach ($records as $row){

            $data[] = [

                "id" => $row['id'],
                "name" => $row['name'],
                "vehicle_type_name" => $row['vehicle_type_name'],
                "seat_capacity" => $row['seat_capacity'],
                "seat_configuration" => $row['seat_configuration'],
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

            'name' => 'required',
            'vehicle_type_id' => 'required',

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

        model('Vehicle')->insert([

            'name' => $this->request->getPost('name'),
            'vehicle_type_id' => $this->request->getPost('vehicle_type_id'),
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Vehicle created successfully.',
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

        model('Vehicle')->delete($this->request->getPost('id'));

        echo json_encode([
            'status' => true,
            'token' => csrf_hash()
        ]);
    }
    public function show($id)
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
    public function optionsByType($vehicle_type_id)
    {
        $data = model('Vehicle')
            ->select('vehicles.*')
            ->orderBy('name', 'ASC')
            ->where('vehicles.vehicle_type_id',$vehicle_type_id)
            ->findAll();

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
            'token' => csrf_hash(),
        ]);
    }
    public function options()
    {
        $data = model('Vehicle')
            ->select('vehicles.*')
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
            'token' => csrf_hash(),
        ]);
    }
}

