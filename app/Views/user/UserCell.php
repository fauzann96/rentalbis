<?php namespace App\Views\user;

use CodeIgniter\View\Cells\Cell;

class UserCell
{

    public function form()
    {
        $ViewData = [
            "form_id" => "user_form",
            "form_name" => "user_form",
        ];
        return view("user/form",$ViewData);
    }

    public function RoleOptions()
    {
        $ViewData = [
            "select_id" => "role",
            "select_name" => "role",
            "options" => ["SYS_ADMIN","ADMIN"],
        ];
        return view("user/role_options",$ViewData);
    }

    public function StatusOptions()
    {
        $ViewData = [
            "select_id" => "status",
            "select_name" => "status",
            "options" => ["ACTIVE","INACTIVE"],
        ];
        return view("user/role_options",$ViewData);
    }

    public function ModalDelete()
    {
        $ViewData = [
            "item_name" => "User",
            "datatable_id" => "userTable",
            "endpoint" => "/api/user/delete",
            "review_table" => [
                "Id Kasbon" => "id",
                "Nama" => "name",
                ]
        ];
        return view("lte_layout/modal/delete",$ViewData);
    }

}