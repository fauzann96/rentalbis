<?php namespace App\Views\transaction_category;

use CodeIgniter\View\Cells\Cell;

class vCell
{
	public function CreditOptions()
    {
        $ViewData = [
            "id" => "transaction_category_id",
            "name" => "transaction_category_id",
            "endpoint" => "/api/transaction-category/options-by-type/Credit",
        ];
        return view("transaction_category/option",$ViewData);
    }
    public function CreditOptionsWithNotSelect()
    {
        $ViewData = [
            "id" => "transaction_category_id",
            "name" => "transaction_category_id",
            "endpoint" => "/api/transaction-category/options-by-type/Credit",
        ];
        return view("transaction_category/option_with_not_select",$ViewData);
    }
}