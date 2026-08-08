<?php

namespace App\Controllers;

use App\Controllers\BaseController;
// Panggil class library PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ExportTripReport extends BaseController
{
    public function exportExcel()
    {
        // 1. Ambil data dari database (Simulasi data berdasarkan gambar kamu)
        // Di aplikasi asli, silakan ganti dengan: $trips = $this->tripModel->findAll();
        $trips = [
            ["start_date" => "2026-01-02", "end_date" => "2026-01-02", "kendaraan" => "Nabilah", "customer" => "Rudi W", "tujuan" => "Bdi-Sby", "harga" => 2000000, "supir" => 0, "kernet" => 0, "bbm" => 0, "tol" => 0, "status" => "Sudah Laporan"],
            ["start_date" => "2026-01-04", "end_date" => "2026-01-04", "kendaraan" => "Nabilah", "customer" => "Fiki", "tujuan" => "Pandaan", "harga" => 2000000, "supir" => 55, "kernet" => 555, "bbm" => 555, "tol" => 555, "status" => "Sudah Laporan"],
            ["start_date" => "2026-01-05", "end_date" => "2026-01-07", "kendaraan" => "Nabilah", "customer" => "Veloute", "tujuan" => "Jogja", "harga" => 9000000, "supir" => 6000000, "kernet" => 4500000, "bbm" => 1000000, "tol" => 2000000, "status" => "Sudah Laporan"],
            ["start_date" => "2026-01-09", "end_date" => "2026-01-09", "kendaraan" => "Nabilah", "customer" => "Pipit", "tujuan" => "Tuban", "harga" => 2900000, "supir" => 1231, "kernet" => 123, "bbm" => 1231, "tol" => 1231, "status" => "Sudah Laporan"],
            ["start_date" => "2026-01-17", "end_date" => "2026-01-17", "kendaraan" => "Nabilah", "customer" => "Emi", "tujuan" => "Batu", "harga" => 2500000, "supir" => 0, "kernet" => 0, "bbm" => 0, "tol" => 0, "status" => "Belum Laporan"],
            ["start_date" => "2026-01-18", "end_date" => "2026-01-18", "kendaraan" => "Nabilah", "customer" => "Eko", "tujuan" => "City Usage", "harga" => 1800000, "supir" => 0, "kernet" => 0, "bbm" => 0, "tol" => 0, "status" => "Belum Laporan"],
            ["start_date" => "2026-01-26", "end_date" => "2026-01-26", "kendaraan" => "Nabilah", "customer" => "Mujonoh", "tujuan" => "Sumber Maron", "harga" => 2800000, "supir" => 0, "kernet" => 0, "bbm" => 0, "tol" => 0, "status" => "Belum Laporan"],
        ];

        // 1. Ambil parameter filter secara fleksibel (Mendukung GET maupun POST/AJAX JSON)
        $startDate    = $this->request->getVar('start_date');
        $endDate      = $this->request->getVar('end_date');
        $kendaraan    = $this->request->getVar('vehicle_id');
        $statusLapor  = $this->request->getVar('report_status');

        // (Opsional) Berikan nilai default jika parameter kosong
        $startDate   = !empty($startDate) ? $startDate : date('Y-m-01'); // Awal bulan ini
        $endDate     = !empty($endDate) ? $endDate : date('Y-m-t');     // Akhir bulan ini
        $kendaraan   = (!empty($kendaraan) && $kendaraan !== 'all') ? $kendaraan : null;
        $statusLapor = (!empty($statusLapor) && $statusLapor !== 'all') ? $statusLapor : null;

        // 2. Terapkan filter ke query Database (Contoh menggunakan Query Builder CI4)
        $db = \Config\Database::connect();
        $builder = model('BookingVehicle'); // Ganti dengan nama tabelmu
        $builder->select('bookings.id as booking_id,bookings.start_date,bookings.end_date,bookings.customer_name as customer,bookings.destination as tujuan,booking_vehicles.rental_price as harga,vehicles.name as kendaraan,trip_reports.id as trip_report_id');
        $builder->join('bookings','booking_vehicles.booking_id = bookings.id','left')
        ->join('vehicles','booking_vehicles.vehicle_id = vehicles.id','left')
        ->join('trip_reports','booking_vehicles.id = trip_reports.booking_vehicle_id','left');
        // Filter berdasarkan Rentang Tanggal Pelaksanaan
        $builder->where('bookings.start_date >=', $startDate);
        $builder->where('bookings.end_date <=', $endDate);

        // Filter dinamis Kendaraan jika bukan 'all'
        if ($kendaraan) {
            $builder->where('vehicle_id', $kendaraan);
        }

        // Filter dinamis Status Laporan jika bukan 'all'
        if ($statusLapor) {
            if($statusLapor == "Sudah Laporan"){
                $builder->where('trip_reports.id !=', null);
            }else{
                $builder->where('trip_reports.id', null);
            }
        }

        $trips = $builder->get()->getResultArray();
        foreach ($trips as $key => $value) {
            $expenses = model('TripExpense')->select('expense_category,amount')->where('trip_report_id',$value['trip_report_id'])->findAll();
            if($expenses){

                foreach ($expenses as $xkey => $xvalue) {
                    switch ($xvalue['expense_category']) {
                        case 'Uang Jalan Supir':
                            $trips[$key]['supir'] = $xvalue['amount'] ?? 0;
                            break;
                        case 'Uang Jalan Kernet':
                            $trips[$key]['kernet'] = $xvalue['amount'] ?? 0;
                            break;
                        case 'BBM':
                            $trips[$key]['bbm'] = $xvalue['amount'] ?? 0;
                            break;
                        case 'Tol':
                            $trips[$key]['tol'] = $xvalue['amount'] ?? 0;
                            break;
                        default:
                            // code...do nothing
                            break;
                    }
                }
                $trips[$key]['status'] = "Sudah Laporan";
            }else{
                $trips[$key]['supir'] = 0;
                $trips[$key]['kernet'] = 0;
                $trips[$key]['bbm'] = 0;
                $trips[$key]['tol'] = 0;
                $trips[$key]['status'] = "Belum Laporan";
            }

            $payment = model('Payment')->select('COALESCE(sum(payment_amount),0) as total_paid')->where('payments.booking_id',$value['booking_id'])->groupBy('payments.booking_id')->first();

            $trips[$key]['total_paid'] = $payment['total_paid'] ?? 0;
            
        }


        // 3. Jika data kosong, kembalikan notifikasi atau batalkan ekspor
        if (empty($trips)) {
            return "<script>alert('Tidak ada data laporan ditemukan untuk filter tersebut.'); window.history.back();</script>";
        }
        
        // 2. Inisialisasi Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setShowGridlines(true);

        // 3. Styling Judul & Sub-judul
        $sheet->setCellValue('A1', 'MANAGE TRIP REPORT');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1F4E5B'));
        $sheet->setCellValue('A2', 'Exported Date: ' . date('Y-m-d H:i:s'));
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10);

        // 4. Struktur Header Tabel
        $headers = [
            'No', 'Start Date', 'End Date', 'Kendaraan', 'Customer', 'Tujuan', 
            'Harga', 'Uang Jalan Supir', 'Uang Jalan Kernet', 'BBM', 'Tol', 
            'Total Pengeluaran', 'Total Sisa/Untung','Total Dibayar', 'Status Laporan',
        ];

        $headerRow = 4;
        foreach ($headers as $colIdx => $headerText) {
            $cellCoordinate = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1) . $headerRow;
            $sheet->setCellValue($cellCoordinate, $headerText);
        }

        // Style untuk Header (Background Teal Tua, Teks Putih Tengah)
        $styleHeader = [
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFF'], 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => '1F4E5B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => false]
        ];
        $sheet->getStyle('A4:O4')->applyFromArray($styleHeader);
        $sheet->getRowDimension($headerRow)->setRowHeight(28);

        // 5. Looping data ke baris Excel
        $startDataRow = 5;
        $currentRow = $startDataRow;
        $no = 1;

        $thinBorder = ['borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'D3D3D3']]]];

        foreach ($trips as $trip) {
            $sheet->setCellValue('A' . $currentRow, $no++);
            $sheet->setCellValue('B' . $currentRow, $trip['start_date']);
            $sheet->setCellValue('C' . $currentRow, $trip['end_date']);
            $sheet->setCellValue('D' . $currentRow, $trip['kendaraan']);
            $sheet->setCellValue('E' . $currentRow, $trip['customer']);
            $sheet->setCellValue('F' . $currentRow, $trip['tujuan']);
            
            // Kolom Keuangan (Angka Murni)
            $sheet->setCellValue('G' . $currentRow, $trip['harga']);
            $sheet->setCellValue('H' . $currentRow, $trip['supir']);
            $sheet->setCellValue('I' . $currentRow, $trip['kernet']);
            $sheet->setCellValue('J' . $currentRow, $trip['bbm']);
            $sheet->setCellValue('K' . $currentRow, $trip['tol']);
            
            // Kolom Formula Otomatis
            $sheet->setCellValue('L' . $currentRow, "=SUM(H{$currentRow}:K{$currentRow})"); // Total Pengeluaran
            $sheet->setCellValue('M' . $currentRow, "=G{$currentRow}-L{$currentRow}");     // Harga - Pengeluaran
            
            $sheet->setCellValue('N' . $currentRow, $trip['total_paid']);
            // Status Laporan
            $sheet->setCellValue('O' . $currentRow, $trip['status']);

            // Formatting Alignment & Numbering (Ribuan / Rupiah)
            $sheet->getStyle('A'.$currentRow.':C'.$currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('G'.$currentRow.':N'.$currentRow)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('G'.$currentRow.':N'.$currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('L'.$currentRow.':N'.$currentRow)->getFont()->setBold(true);
            
            // Styling Status Laporan (Merah jika belum laporan, hijau jika sudah)
            if ($trip['status'] == 'Belum Laporan') {
                $sheet->getStyle('O' . $currentRow)->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FCE8E6']],
                    'font' => ['color' => ['argb' => 'A71D2A'], 'bold' => true]
                ]);
            } else {
                $sheet->getStyle('O' . $currentRow)->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'E6F4EA']],
                    'font' => ['color' => ['argb' => '1E602B'], 'bold' => true]
                ]);
            }
            $sheet->getStyle('N' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Efek Zebra Striping (Baris selang-seling abu-abu tipis)
            if ($no % 2 == 0) {
                $sheet->getStyle('A'.$currentRow.':N'.$currentRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('EAF2F4');
            }

            $sheet->getStyle('A'.$currentRow.':N'.$currentRow)->applyFromArray($thinBorder);
            $sheet->getRowDimension($currentRow)->setRowHeight(20);
            $currentRow++;
        }

        // 6. Membuat Baris Total Paling Bawah
        $sheet->setCellValue('A' . $currentRow, 'GRAND TOTAL');
        $sheet->mergeCells("A{$currentRow}:F{$currentRow}");
        $sheet->getStyle('A' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Terapkan Formula SUM ke semua kolom finansial
        foreach (['G', 'H', 'I', 'J', 'K', 'L', 'M','N'] as $colLetter) {
            $sheet->setCellValue($colLetter . $currentRow, "=SUM({$colLetter}{$startDataRow}:{$colLetter}" . ($currentRow - 1) . ")");
            $sheet->getStyle($colLetter . $currentRow)->getNumberFormat()->setFormatCode('#,##0');
        }

        // Border Akuntansi (Garis tipis di atas, garis ganda di bawah)
        $styleTotal = [
            'font' => ['bold' => true],
            'borders' => [
                'top' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => '000000']],
                'bottom' => ['borderStyle' => Border::BORDER_DOUBLE, 'color' => ['argb' => '000000']]
            ]
        ];
        $sheet->getStyle('A'.$currentRow.':O'.$currentRow)->applyFromArray($styleTotal);
        $sheet->getRowDimension($currentRow)->setRowHeight(22);

        // 7. Auto-fit ukuran kolom agar teks tidak terpotong (###)
        foreach (range(1, 15) as $colIdx) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        // 8. Stream/Download File langsung dari browser
        $writer = new Xlsx($spreadsheet);
        $filename = 'Trip_Report_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}