<?php

namespace App\Cells;
use App\Models\Fleet;

class FleetOptions
{
    public function getOptions(): string
    {
                // code...
        $model = new Fleet();
        $data = $model->select('*')->joinFleetType()->findAll();
        $html_string = '<option disabled selected>Pilih unit</option>';
        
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
}