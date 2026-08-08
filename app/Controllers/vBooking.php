<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class vBooking extends BaseController
{
    public function __construct(){
        session()->set(['page_title'=>'Booking Rental']);
    }
    public function index(): string
    {
        return view('booking/index');
    }

    public function create(): string
    {
        return view('booking/create');
    }

    public function view($id)
    {
        return view('booking/view', [
            'id' => $id
        ]);
    }

    public function edit($id)
    {
        return view('booking/edit', [
            'id' => $id
        ]);
    }
}
