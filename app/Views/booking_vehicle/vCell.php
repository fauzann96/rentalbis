<?php namespace App\Views\booking_vehicle;

use CodeIgniter\View\Cells\Cell;

class vCell
{
	public function OptionsByBooking()
    {
        $ViewData = [
            "id" => "booking_vehicle_id",
            "name" => "booking_vehicle_id",
            "endpoint" => "/api/booking-vehicle/get-options-by-booking",
        ];
        return view("booking_vehicle/option_by_booking",$ViewData);
    }

    public function ModalDelete()
    {
        $ViewData = [
            "item_name" => "Unit yang Disewa",
            "datatable_id" => "bookingTable",
            "endpoint" => "/api/booking-vehicle/delete",
            "review_table" => [
                "Nama Unit" => "vehicle_name",
                "Tipe" => "vehicle_type_name",
                "Harga Sewa" => "rental_price",
            ],
            "warning" => "Trip Report yang telah dibuat akan ikut terhapus",
            "on_success" => 'loadBooking();'
        ];
        return view("lte_layout/modal/delete",$ViewData);
    }

    public function ModalForm()
    {
        $ViewData = [
            "modal_title" => "Tambahkan Unit",
            "form_id" => "booking_vehicleForm",
            "form_name" => "booking_vehicleForm",
            "item_name" => "Unit",
            "endpoint" => "/api/booking-vehicle/create",
            "datatable_id" => "bookingTable",
            "on_success" => 'loadBooking();'
        ];
        return view("booking_vehicle/modal/form",$ViewData);
    }

    public function FormItems($form_id)
    {
        $ViewData = [
            "form_id" => $form_id,
        ];
        return view("booking_vehicle/form_item",$ViewData);
    }
}