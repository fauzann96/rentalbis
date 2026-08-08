<?php

namespace App\Controllers;

class vUser extends BaseController
{
    public function __construct(){
        session()->set(['page_title'=>'Users']);
    }
    public function index(): string
    {
        return view('user/index');
    }

    public function create(): string
    {
        return view('user/create');
    }

    public function view($id)
    {
        return view('user/view', [
            'id' => $id
        ]);
    }

    public function edit($id)
    {
        return view('user/edit', [
            'id' => $id
        ]);
    }
}
