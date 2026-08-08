<?php

namespace App\Cells;
use CodeIgniter\View\Cells\Cell;

class FormGeneral
{
    public function dbDriver(): string
    {
        $dataModel = model('App\Models\DbDriverModel');
        $data = $dataModel->select('*')->findAll();
        $html_string = '';
        foreach ($data as $key => $value) {
            $html_string = $html_string.'<option value="'.$value['id'].'">'.$value['name'].'</option>';
        }
        return $html_string;
    }
    public function dateFilter(array $params =[])
    {
        return view('default_layout/input/input_month');
    }
}