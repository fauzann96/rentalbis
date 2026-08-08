<?php namespace App\Views\booking;

use CodeIgniter\View\Cells\Cell;

class vCell
{

    public function form()
    {
        $ViewData = [
            "form_id" => "booking_form",
            "form_name" => "booking_form",
        ];
        return view("booking/form",$ViewData);
    }

    public function vehicleOptionsTable($value='')
    {
        $ViewData = [
        ];
        return view("booking/vehicle_options_table",$ViewData);
    }

    public function ModalDelete()
    {
        $ViewData = [
            "item_name" => "Booking",
            "datatable_id" => "bookingTable",
            "endpoint" => "/api/booking/delete",
            "review_table" => [
                "Id Booking" => "id",
                "Nama Customer" => "customer_name",
                "Tujuan" => "destination",
                "Harga" => "total_price",
                ],
            "warning" => "Pembayaran, Trip Report yang telah dibuat akan ikut terhapus",
            
        ];
        return view("lte_layout/modal/delete",$ViewData);
    }
    public function Options()
    {
        $ViewData = [
            "id" => "booking_id",
            "name" => "booking_id",
            "endpoint" => "/api/booking/options/",
        ];
        return view("booking/option",$ViewData);
    }

    public function OptionsWithOutstanding()
    {
        $ViewData = [
            "id" => "booking_id",
            "name" => "booking_id",
            "endpoint" => "/api/booking/options/with-outstanding",
        ];
        return view("booking/option",$ViewData);
    }

    public function ModalForm()
    {
        $ViewData = [
            "form_id" => "bookingForm",
            "form_name" => "bookingForm",
            "item_name" => "Booking",
            "endpoint" => "/api/booking-vehicle/create",
        ];
        return view("booking/modal/form",$ViewData);
    }

    public function FormItems($form_id)
    {
        $ViewData = [
            "form_id" => $form_id,
        ];
        return view("booking/form_item",$ViewData);
    }

    public function ModalExport()
    {
        $ViewData = [
            "modal_id" => "bookingExportModal",
        ];
        return view("booking/modal/export",$ViewData);
    }

}