<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class vTripReport extends BaseController
{
    public function __construct(){
        session()->set(['page_title'=>'Trip Report']);
    }
    public function index(): string
    {
        $reportStatus =$this->request->getGet('report_status');
        if(!empty($reportStatus)){
            if($reportStatus == 'sudah laporan'){
                session()->set(['page_title'=>'Sudah Laporan']);
            }else{
                session()->set(['page_title'=>'Belum Laporan']);
            }
        }else{
            session()->set(['page_title'=>'Semua Status']);
        }
        $viewData = [
            "report_status" => $reportStatus,
        ];
        return view('trip_report/index',$viewData);
    }

    public function create(): string
    {
        return view('trip_report/create');
    }

    public function view($id)
    {
        return view('trip_report/view', [
            'id' => $id
        ]);
    }

    public function edit($id)
    {
        return view('trip_report/edit', [
            'id' => $id
        ]);
    }
}
