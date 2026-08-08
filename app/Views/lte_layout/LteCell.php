<?php namespace App\Views\lte_layout;

use CodeIgniter\View\Cells\Cell;
use App\Libraries\SidebarItem;

class LteCell
{
    public function LoadHead()
    {
        $ViewData = [

        ];
        return view("lte_layout/head",$ViewData);
    }

    public function LoadScript($value='')
    {
        $ViewData = [

        ];
        return view("lte_layout/script",$ViewData);
    }

    public function LayoutHeader($value='')
    {
        $ViewData = [

        ];
        return view("lte_layout/layout_header",$ViewData);
    }
    public function LayoutContentHeader($value='')
    {
        $ViewData = [

        ];
        return view("lte_layout/layout_app_content_header",$ViewData);
    }
    public function LayoutSidebar($value='')
    {
        $myLib = new SidebarItem();
        $ViewData = [
            "sidebar_items" => $myLib->getSidebarItems(),
        ];
        return view("lte_layout/layout_sidebar",$ViewData);
    }
    public function LayoutFooter($value='')
    {
        $ViewData = [

        ];
        return view("lte_layout/layout_footer",$ViewData);
    }
}