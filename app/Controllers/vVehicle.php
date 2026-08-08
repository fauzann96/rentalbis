<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class VVehicle extends BaseController
{
    public function __construct(){
        session()->set(['page_title'=>'Vehicles']);
    }
    public function index(): string
    {
        return view('vehicle/index');
    }

    public function create(): string
    {
        return view('vehicle/create');
    }

    public function view($id)
    {
        return view('vehicle/view', [
            'id' => $id
        ]);
    }

    public function edit($id)
    {
        return view('vehicle/edit', [
            'id' => $id
        ]);
    }
}
