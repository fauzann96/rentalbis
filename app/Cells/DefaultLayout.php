<?php

namespace App\Cells;

class DefaultLayout
{
    public function showSidebar(array $params): string
    {
        $sidebar_items = [
            0 => ['text' => 'Dashboard','link'=> '#','nav-icon' => 'bi bi-speedometer','child' => [
                    0 => ['text' => 'Dashboard V3234','link'=> '123'],
                    1 => ['text' => 'Dashboard 1231','link'=> '123'],
                ]
            ],
            1 => ['text' => 'Reservasi Rental','link'=> base_url('reservation'),'nav-icon' => 'bi bi-bus-front','child' => []
            ],

            2 => ['text' => 'Pengeluaran','link'=> '#','nav-icon' => 'fas fa-database','child' => [
                    0 => ['text' => 'Perawatan Unit','link'=> base_url('fleet_maintenance')],
                    1 => ['text' => 'Lain-lain','link'=> base_url('spending')],
                ],
            ],

            3 => ['text' => 'Rekap Data','link'=> '#','nav-icon' => 'fas fa-database','child' => [
                    0 => ['text' => 'Laporan Crew','link'=> base_url('report/crew')],
                    1 => ['text' => 'Perawatan Armada','link'=> base_url('fleet_maintenance_report')],
                    2 => ['text' => 'Pengeluaran Bulanan','link'=> base_url('spending_report')],
                ]
            ],

            4 => ['text' => 'Rekap Administrasi','link'=> '#','nav-icon' => 'fas fa-database','child' => [
                    0 => ['text' => 'Reservasi By Periode','link'=> base_url('trip_report')],
                    1 => ['text' => 'Operasional Armada By Periode','link'=> base_url('fleet_maintenance')],
                    2 => ['text' => 'Pengeluaran By Periode','link'=> base_url('fleet_maintenance')],
                ]
            ],

            5 => ['text' => 'Data Unit','link'=> base_url('fleet'),'nav-icon' => 'fas fa-database','child' => []
            ],

            7 => ['text' => 'Laporan','link'=> base_url('report'),'nav-icon' => 'fas fa-database','child' => []
            ],

            8 => ['text' => 'Master Data','link'=> '#','nav-icon' => 'fas fa-database','child' => [
                0 => ['text' => 'Jenis Unit','link'=> base_url('master/fleet_type')],
                1 => ['text' => 'Merk','link'=> base_url('master/fleet_type')],
                2 => ['text' => 'User ','link'=> base_url('user')],
                ],

            ],
        ];

        $data['sidebar_items'] = $sidebar_items;

        return view('default_layout/default_sidebar',$data);
    }
    public function showContentHeader(array $params): string
    {
        return view('default_layout/default_content_header');
    }

    public function showFooter(array $params): string
    {
        return view('default_layout/default_footer');
    }

    public function showNavbar(array $params): string
    {
        $leftLinks = array();
        array_push($leftLinks, array('text' => 'Home', 'link' => base_url('#')));
        array_push($leftLinks, array('text' => 'Contacts', 'link' => base_url('#')));

        $data = ['left_links' => $leftLinks];

        return view('default_layout/default_navbar',$data);
    }

    public function modalDelete(array $params): string
    {
        $viewData = [
            'url'=>$params['url']
        ];
        return view('default_layout/modals/modal_delete',$viewData);
    }
}