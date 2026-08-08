<?php namespace App\Views\payment;

use CodeIgniter\View\Cells\Cell;

class vCell
{

    public function form()
    {
        $ViewData = [
            "form_id" => "payment_form",
            "form_name" => "payment_form",
        ];
        return view("payment/form",$ViewData);
    }

    public function PaymentType()
    {
        $ViewData = [
            "form_id" => "payment_type",
            "form_name" => "payment_type",
            "options" => [
                "Down Payment" => "Down Payment",
                "Settlement" => "Pelunasan",
                ],
        ];
        return view("payment/fixed_option",$ViewData);
    }

    public function ModalDelete()
    {
        $ViewData = [
            "item_name" => "Payment",
            "datatable_id" => "paymentTable",
            "endpoint" => "/api/payment/delete",
            "review_table" => [
                "Kode Booking" => "code",
                "Nama Customer" => "customer_name",
                "Nominal " => "payment_amount",
                ]
        ];
        return view("lte_layout/modal/delete",$ViewData);
    }
    public function ModalPrint(){
        return view("payment/modal/print_payment");
    }

}