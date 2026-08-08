<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ApiUser extends BaseController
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
        
        $model = model('User');
        $builder = $model
            ->select('users.*');

        if (!empty($search)) {

            $builder->groupStart()
                ->like('users.name', $search)
                ->orLike('users.email', $search)
                ->groupEnd();
        }

        $recordsFiltered = clone $builder;

        $totalFiltered = $builder->countAllResults(false);

        if (!empty($orderColumnName) && $orderColumnName !== 'no') {
            $builder->orderBy($orderColumnName, $orderDir);
        }
        $records = $builder          
            ->findAll($length, $start);

        $totalRecords = model('User')->countAll();

        $data = [];

        foreach ($records as $row){

            $data[] = [

                "id" => $row['id'],
                "name" => $row['name'],
                "email" => $row['email'],
                "role" => $row['role'] ?: 'not implemented',
                "status" => $row['status'] ?: 'ACTIVE',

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

        $user = model('User')->find($this->request->getPost('id'));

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

        model('User')->update($this->request->getPost('id'), [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email')?: null,
            'role' => $this->request->getPost('role') ?: 'ADMIN',
            'status' => $this->request->getPost('status') ?: 'ACTIVE',
            'password' => $this->request->getPost('password') ?: '123456',
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'User updated successfully',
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

        model('User')->insert([

            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email')?: null,
            'role' => $this->request->getPost('role') ?: 'ADMIN',
            'status' => $this->request->getPost('status') ?: 'ACTIVE',
            'password' => $this->request->getPost('password') ?: '123456',

        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'User created successfully.',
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

        model('User')->delete($this->request->getPost('id'));

        echo json_encode([
            'status' => true,
            'token' => csrf_hash()
        ]);
    }
    public function show($id)
    {
        $data = model('User')->find($id);

        if (!$data) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'message' => 'Customer not found.',
                    'token' => csrf_hash(),
                ]);
        }

        return $this->response->setJSON([
                'data' => $data,
                'token' => csrf_hash(),
            ]);;
    }
}
