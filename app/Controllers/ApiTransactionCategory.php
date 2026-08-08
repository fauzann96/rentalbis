<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ApiTransactionCategory extends BaseController
{
    public function optionsByType($type)
    {
        $data = model('TransactionCategory')
            ->select('id,name')
            ->orderBy('name', 'ASC')
            ->where('type',$type)
            ->findAll();

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
            'token' => csrf_hash(),
        ]);
    }
}
