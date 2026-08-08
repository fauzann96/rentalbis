<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ApiVehicleType extends BaseController
{
    public function datatables()
    {
        $request = service('request');

        $draw   = $request->getPost('draw');
        $start  = $request->getPost('start');
        $length = $request->getPost('length');
        $search = $request->getPost('search')['value'];
        // Ambil indeks kolom yang sedang di-sort (contoh hasilnya: 1)
        $orderColumnIndex = $this->request->getPost('order')[0]['column']; 

        // Ambil arah sorting (asc / desc)
        $orderDir = $this->request->getPost('order')[0]['dir']; 

        // Ambil nama kolom database asli berdasarkan indeks yang dikirim
        $orderColumnName = $this->request->getPost('columns')[$orderColumnIndex]['name'];
        $model = model('VehicleType');
        $builder = $model
            ->select('vehicle_types.*,count(vehicles.id) as total_vehicles')
            ->join('vehicles','vehicle_types.id = vehicles.vehicle_type_id','left')
            ->groupBy('vehicle_types.id');

        if (!empty($search)) {

            $builder->groupStart()
                ->like('vehicle_types.name', $search)
                ->orLike('vehicle_types.seat_capacity', $search)
                ->groupEnd();
        }

        $recordsFiltered = clone $builder;

        $totalFiltered = $builder->countAllResults(false);

        if (!empty($orderColumnName) && $orderColumnName !== 'no') {
            $builder->orderBy($orderColumnName, $orderDir);
        }
        $records = $builder->findAll($length, $start);

        $totalRecords = model('VehicleType')->countAll();

        $data = [];

        foreach ($records as $row){

            $data[] = [

                "id" => $row['id'],
                "name" => $row['name'],
                "seat_capacity" => $row['seat_capacity'],
                "seat_configuration" => $row['seat_configuration'],
                "total_vehicles" => $row['total_vehicles']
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

        $user = model('VehicleType')->find($this->request->getPost('id'));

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
            'name' => 'required',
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

        model('VehicleType')->update($this->request->getPost('id'), [
            'name' => $this->request->getPost('name'),
            'seat_capacity' => $this->request->getPost('seat_capacity')?: null,
            'seat_configuration' => $this->request->getPost('seat_configuration') ?: null,
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Vehicle Type updated successfully',
            'token' => csrf_hash()
        ]);
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $rules = [

            'name' => 'required',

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

        model('VehicleType')->insert([

            'name' => $this->request->getPost('name'),
            'seat_capacity' => $this->request->getPost('seat_capacity')?: null,
            'seat_configuration' => $this->request->getPost('seat_configuration') ?: null,

        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Vehicle Type created successfully.',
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

        model('VehicleType')->delete($this->request->getPost('id'));

        echo json_encode([
            'status' => true,
            'token' => csrf_hash()
        ]);
    }
    public function show($id)
    {
        $data = model('vehicleType')->find($id);

        if (!$data) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'message' => 'Vehicle Type not found.',
                    'token' => csrf_hash(),
                ]);
        }

        return $this->response->setJSON([
                'data' => $data,
                'token' => csrf_hash(),
            ]);;
    }

    public function options()
    {
        $data = model('VehicleType')
            ->select('vehicle_types.*')
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
            'token' => csrf_hash(),
        ]);
    }
}
