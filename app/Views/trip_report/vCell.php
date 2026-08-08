<?php namespace App\Views\trip_report;

use CodeIgniter\View\Cells\Cell;

class vCell
{

    public function form()
    {
        $ViewData = [
            "form_id" => "trip_report_form",
            "form_name" => "trip_report_form",
        ];
        return view("trip_report/form",$ViewData);
    }

    public function vehicleOptionsTable($value='')
    {
        $ViewData = [
        ];
        return view("trip_report/vehicle_options_table",$ViewData);
    }

    public function ModalDelete()
    {
        $ViewData = [
            "item_name" => "Trip Report",
            "datatable_id" => "trip_reportTable",
            "endpoint" => "api/trip-report/delete",
            "review_table" => [
                "Kendaraan" => "vehicle_name",
                "Nama Customer" => "customer_name",
                "Tujuan" => "destination",
                "Harga" => "rental_price",
                ]
        ];
        return view("lte_layout/modal/delete",$ViewData);
    }

    public function ModalCreate()
    {
        $ViewData = [
            "modal_id" => "createModal",
            "item_name" => "Trip Report",
            "datatable_id" => "trip_reportTable",
            "endpoint" => "api/trip-report/store",
            "endpoint_method" => "POST",
        ];
        return view("trip_report/modal/create",$ViewData);
    }

    public function ModalExport()
    {
        $ViewData = [
            "modal_id" => "exportModal",
            "item_name" => "Trip Report",
            "datatable_id" => "trip_reportTable",
            "endpoint" => "api/trip-report/store",
            "endpoint_method" => "POST",
        ];
        return view("trip_report/modal/export",$ViewData);
    }


    public function Options()
    {
        $ViewData = [
            "id" => "trip_report_id",
            "name" => "trip_report_id",
            "endpoint" => "/api/trip_report/options",
        ];
        return view("trip_report/option",$ViewData);
    }
}