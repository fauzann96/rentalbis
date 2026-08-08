<?php

namespace App\Cells;
use App\Models\FleetType;
use App\Models\OwnershipStatus;

class FormOptions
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
    public function fleetType(array $params =[]): string
    {
        // code...
        $model = new FleetType();
        $data = $model->select('*')->findAll();
        if(isset($params['select_all'])){
            $html_string = '<option value=0 selected>Semua</option>'; 
        }else{
            $html_string = '<option disabled selected>Pilih jenis unit</option>'; 
        }
        foreach ($data as $key => $value) {
            $html_string = $html_string.'<option value="'.$value[$model->primaryKey].'"';
            if(isset($params['selected'])){
                if($params['selected'] == $value[$model->primaryKey]){
                    $html_string=$html_string.' selected ';
                }
            }
            
            $html_string=$html_string.'>'.$value['fleet_type_name'].' kapasitas '.$value['seat_capacity'].' kursi '.$value['seat_configuration'].'</option>';
        }
        return $html_string;
    }

    public function ownershipStatus(array $params =[])
    {
        // code...
        $model = new OwnershipStatus();
        $data = $model->select('*')->findAll();
        $html_string = '';
        
        foreach ($data as $key => $value) {
            $html_string = $html_string.'<option value="'.$value[$model->primaryKey].'"';
            if(isset($params['selected'])){
                if($params['selected'] == $value[$model->primaryKey]){
                    $html_string=$html_string.' selected ';
                }
            }
            $html_string=$html_string.'>'.$value['ownership_status_name'].'</option>';
        }
        return $html_string;
    }
}