<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ExpenseModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ExportBooking extends BaseController
{
    public function exportExcel()
    {
        // 1. Tangkap Parameter Filter
        $startDate     = $this->request->getGet('start_date');
        $endDate       = $this->request->getGet('end_date');

        // 2. Query Data dengan Filter
        $builder = model('Booking')
            ->select('bookings.id, bookings.code,bookings.customer_name,bookings.start_date,bookings.end_date,bookings.destination, count(booking_vehicles.id) as total_vehicles,COALESCE(sum(booking_vehicles.rental_price),0) as total_price')
            ->join('booking_vehicles','booking_vehicles.booking_id = bookings.id','inner')
            ->groupBy('bookings.id');

        if (!empty($startDate)) {
            $builder->where('bookings.start_date >=', $startDate);
        }
        if (!empty($endDate)) {
            $builder->where('bookings.start_date <=', $endDate);
        }
        if (!empty($vehicleId) && $vehicleId != 'all') {
            $builder->where('booking_vehicles.vehicle_id', $vehicleId);
        }

        $bookings = $builder->orderBy('bookings.start_date', 'ASC')->get()->getResultArray();

        //get payments
        foreach ($bookings as $key => $value) {
            $downPayment = model('Payment')->select('COALESCE(sum(payment_amount),0) as total_down_payment')->where('booking_id',$value['id'])->where('payment_type','Down Payment')->groupBy('payments.booking_id')->first();

            $settlement = model('Payment')->select('COALESCE(sum(payment_amount),0) as total_settlement')->where('booking_id',$value['id'])->where('payment_type','Settlement')->groupBy('payments.booking_id')->first();
            // code...
            $bookings[$key]['total_down_payment'] = $downPayment['total_down_payment'] ??0;
            $bookings[$key]['total_settlement'] = $settlement['total_settlement']??0;
            $bookings[$key]['total_paid'] = $bookings[$key]['total_down_payment'] + $bookings[$key]['total_settlement'];
        }

        //print_r($bookings);
        

        // 3. Generate File Excel (PhpSpreadsheet)
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Booking Sewa');
        $sheet->setShowGridLines(true);

        // Header Judul
        $sheet->setCellValue('A1', 'LAPORAN BOOKING SEWA');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1F4E5B'));
        
        $periodeText = "Periode: " . ($startDate ?: '-') . " s/d " . ($endDate ?: '-');
        $sheet->setCellValue('A2', $periodeText);
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('555555'));

        // Table Header
        $headers = ['No', 'Kode','Tanggal Awal','Tanggal Akhir', 'Customer','Tujuan','Total Kendaraan', 'Total Harga', 'DP','Pelunasan','Total Dibayar'];
        $headerRow = 4;

        foreach ($headers as $colIdx => $headerText) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->setCellValue($colLetter . $headerRow, $headerText);
        }

        // Style Header
        $styleHeader = [
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => '1F4E5B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ];
        $sheet->getStyle('A4:K4')->applyFromArray($styleHeader);
        $sheet->getRowDimension(4)->setRowHeight(26);

        // Populate Data
        $row = 5;
        $no = 1;
        $thinBorder = [
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'D3D3D3']]
            ]
        ];

        foreach ($bookings as $b) {
            //$namaKendaraan = $e['nama_kendaraan'] ?: 'Tidak terkait kendaraan';

            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $b['code']);
            $sheet->setCellValue('C' . $row, $b['start_date']);
            $sheet->setCellValue('D' . $row, $b['end_date']);
            $sheet->setCellValue('E' . $row, $b['customer_name']);
            $sheet->setCellValue('F' . $row, $b['destination']);
            $sheet->setCellValue('G' . $row, $b['total_vehicles']);
            $sheet->setCellValue('H' . $row, $b['total_price']);
            $sheet->setCellValue('I' . $row, $b['total_down_payment']);
            $sheet->setCellValue('J' . $row, $b['total_settlement']);
            $sheet->setCellValue('K' . $row, $b['total_paid']);

            // Alignment & Formatting
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('F' . $row)->getNumberFormat()->setFormatCode('#,##0');

            // Apply Borders
            $sheet->getStyle("A{$row}:K{$row}")->applyFromArray($thinBorder);

            // Zebra Striping
            if ($no % 2 == 1) {
                $sheet->getStyle("A{$row}:K{$row}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('F9FBFB');
            }

            $row++;
        }

        // Summary Row (TOTAL)
        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", "TOTAL BOOKING");
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("A{$row}")->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1F4E5B'));

      /* $sheet->setCellValue("G{$row}", "=SUM(G5:G" . ($row - 1) . ")");
        $sheet->getStyle("G{$row}")->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1F4E5B'));
        $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode('#,##0');
*/
        foreach (range('G', 'K') as $col) {
            $sheet->setCellValue($col."{$row}", "=SUM(".$col."5:".$col . ($row - 1) . ")");
            $sheet->getStyle($col."{$row}")->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1F4E5B'));
            $sheet->getStyle($col."{$row}")->getNumberFormat()->setFormatCode('#,##0');
        }

        // Style Total Row
        $sheet->getStyle("A{$row}:K{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('E8F1F2');
        $sheet->getStyle("A{$row}:K{$row}")->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle("A{$row}:K{$row}")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_DOUBLE);

        // Auto-fit Column Widths
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // 4. Download File
        $fileName = 'Laporan_Booking_Sewa_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}