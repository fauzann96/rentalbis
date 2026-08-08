<?php

namespace App\Cells;
use App\Models\ReservationPaymentType;

class FormCheck
{

    public function reservationPaymentType(array $params =[]): string
    {
        // code...
        $model = new ReservationPaymentType();
        $data = $model->select('*')->findAll();
        $html_string = '<div class="row">';
        
        foreach ($data as $key => $value) {
            $checked_string = "";
            if(isset($params['checked'])){
                if($value['reservation_payment_type_id'] == $params['checked']){
                    $checked_string = 'checked';
                }
            }
            $html_string = $html_string.'<div class="col-xs-6 col-sm-6 col-md-2">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" id="'.$params['form_id'].'" name="'.$params['form_id'].'" value="'.$value["reservation_payment_type_id"].'" '.$checked_string.'>
                        <label class="form-check-label">'.$value["reservation_payment_type_name"].'</label>
                    </div>
                </div>';
        }
        return $html_string.'</div>';
    }

}