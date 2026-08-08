<?php

namespace App\Libraries;

class SidebarItem
{
	public array $sidebar_items = [];

    public function __construct(){
    	$this->sidebar_items = [
            1 => ['text' => 'Booking Rental','link'=> base_url('booking'),'nav-icon' => 'bi bi-bus-front','child' => []
            ],

            2 => ['text' => 'Pembayaran','link'=> '#','nav-icon' => 'fas fa-money-check-alt','child' => [
                    0 => ['text' => 'Belum Lunas','link'=> base_url('payment?payment_status=belum lunas')],
                    1 => ['text' => 'Sudah Lunas','link'=> base_url('payment?payment_status=lunas')],
                    2 => ['text' => 'Semua Status','link'=> base_url('payment?payment_status=')],
                ]
            ],

            3 => ['text' => 'Laporan Trip','link'=> '#','nav-icon' => 'bi bi-list-check','child' => [
                    0 => ['text' => 'Belum Laporan','link'=> base_url('trip-report?report_status=belum laporan')],
                    1 => ['text' => 'Sudah Laporan','link'=> base_url('trip-report?report_status=sudah laporan')],
                    2 => ['text' => 'Semua Status','link'=> base_url('trip-report?report_status=')],
                ]
            ],

            4 => ['text' => 'Pengeluaran','link'=> base_url('general-expense'),'nav-icon' => 'bi bi-wallet2','child' => []
            ],

            5 => ['text' => 'Kendaraan','link'=> '#','nav-icon' => 'bi bi-truck-front','child' => [
                0 => ['text' => 'Kendaraan','link'=> base_url('vehicle')],
                1=> ['text' => 'Jenis Kendaraan','link'=> base_url('vehicle-type')],
                ],

            ],

        ];

        if(session()->get('user_role') == 'SYS_ADMIN'){
            $master_user_menu = ['text' => 'Master Data','link'=> '#','nav-icon' => 'fas fa-database','child' => [
                1 => ['text' => 'User ','link'=> base_url('user')],
                ],

            ];
            array_push($this->sidebar_items, $master_user_menu);
            
        }
    }
    public function GetSidebarItems()
    {
    	return $this->sidebar_items;
    }

}