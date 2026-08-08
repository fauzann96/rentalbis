<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class vVehicleType extends BaseController
{
    public function __construct(){
        session()->set(['page_title'=>'Vehicle Types']);
    }
    public function index(): string
    {
        return view('vehicle_type/index');
    }

    public function create(): string
    {
        return view('vehicle_type/create');
    }

    public function view($id)
    {
        return view('vehicle_type/view', [
            'id' => $id
        ]);
    }

    public function edit($id)
    {
        return view('vehicle_type/edit', [
            'id' => $id
        ]);
    }
}
