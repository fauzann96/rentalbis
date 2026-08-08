<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class vGeneralExpense extends BaseController
{
    public function __construct(){
        session()->set(['page_title'=>'Pengeluaran Umum']);
    }
    public function index(): string
    {
        return view('general_expense/index');
    }

    public function create(): string
    {
        return view('general_expense/create');
    }

    public function view($id)
    {
        return view('general_expense/view', [
            'id' => $id
        ]);
    }

    public function edit($id)
    {
        return view('general_expense/edit', [
            'id' => $id
        ]);
    }
}
