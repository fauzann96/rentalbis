<?php namespace App\Views\vehicle;

use CodeIgniter\View\Cells\Cell;

class VehicleCell
{

    public function form()
    {
        $ViewData = [
            "form_id" => "vehicle_form",
            "form_name" => "vehicle_form",
        ];
        return view("vehicle/form",$ViewData);
    }

    public function ModalDelete()
    {
        $ViewData = [
            "item_name" => "Vehicle",
            "datatable_id" => "vehicleTable",
            "endpoint" => "/api/vehicle/delete",
            "review_table" => [
                "Id Vehicle Type" => "id",
                "Nama Kendaraan" => "name",
                "Tipe" => "vehicle_type_name",
                ]
        ];
        return view("lte_layout/modal/delete",$ViewData);
    }

    public function OptionsByType()
    {
        $ViewData = [
            "id" => "vehicle_id",
            "name" => "vehicle_id",
            "endpoint" => "/api/vehicle/get-options-by-type",
        ];
        return view("vehicle/option_by_type",$ViewData);
    }

    public function OptionsWithNotSelect()
    {
        $ViewData = [
            "id" => "vehicle_id",
            "name" => "vehicle_id",
            "endpoint" => "/api/vehicle/options",
        ];
        return view("vehicle/option_with_not_select",$ViewData);
    }
    public function OptionsWithAll()
    {
        $ViewData = [
            "id" => "vehicle_id",
            "name" => "vehicle_id",
            "endpoint" => "/api/vehicle/options",
        ];
        return view("vehicle/option_with_all",$ViewData);
    }
    public function OptionsAllWithNotSelect()
    {
        $ViewData = [
            "id" => "vehicle_id",
            "name" => "vehicle_id",
            "endpoint" => "/api/vehicle/options",
        ];
        return view("vehicle/option_all_with_not_select",$ViewData);
    }
}