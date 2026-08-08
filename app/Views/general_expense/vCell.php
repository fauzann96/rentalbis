<?php namespace App\Views\general_expense;

use CodeIgniter\View\Cells\Cell;

class vCell
{

    public function form()
    {
        $ViewData = [
            "form_id" => "general_expense_form",
            "form_name" => "general_expense_form",
        ];
        return view("general_expense/form",$ViewData);
    }

    public function vehicleOptionsTable($value='')
    {
        $ViewData = [
        ];
        return view("general_expense/vehicle_options_table",$ViewData);
    }

    public function ModalDelete()
    {
        $ViewData = [
            "item_name" => "general_expense",
            "datatable_id" => "general_expenseTable",
            "endpoint" => "/api/general-expense/delete",
            "review_table" => [
                "Id general_expense" => "id",
                "Nama Customer" => "customer_name",
                "Tujuan" => "destination",
                "Harga" => "total_price",
                ]
        ];
        return view("lte_layout/modal/delete",$ViewData);
    }
    public function Options()
    {
        $ViewData = [
            "id" => "general_expense_id",
            "name" => "general_expense_id",
            "endpoint" => "/api/general_expense/options",
        ];
        return view("general_expense/option",$ViewData);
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
        return view("general_expense/modal/export",$ViewData);
    }

}