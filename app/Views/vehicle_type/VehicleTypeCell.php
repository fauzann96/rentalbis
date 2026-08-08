<?php namespace App\Views\vehicle_type;

use CodeIgniter\View\Cells\Cell;

class VehicleTypeCell
{

    public function form()
    {
        $ViewData = [
            "form_id" => "vehicle_type_form",
            "form_name" => "vehicle_type_form",
        ];
        return view("vehicle_type/form",$ViewData);
    }

    public function ModalDelete()
    {
        $ViewData = [
            "item_name" => "Vehicle Type",
            "datatable_id" => "vehicleTypeTable",
            "endpoint" => "/api/vehicle-type/delete",
            "review_table" => [
                "Id Vehicle Type" => "id",
                "Nama Tipe" => "name",
                "Kapasitas" => "seat_capacity",
                "Konfigurasi" => "seat_configuration",
                ]
        ];
        return view("lte_layout/modal/delete",$ViewData);
    }
    public function Options()
    {
        $ViewData = [
            "id" => "vehicle_type_id",
            "name" => "vehicle_type_id",
            "endpoint" => "/api/vehicle-type/options",
        ];
        return view("vehicle_type/option",$ViewData);
    }
}