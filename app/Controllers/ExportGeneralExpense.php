<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ExpenseModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ExportGeneralExpense extends BaseController
{
    public function exportExcel()
    {
        // 1. Tangkap Parameter Filter
        $startDate     = $this->request->getGet('start_date');
        $endDate       = $this->request->getGet('end_date');
        $categoryId    = $this->request->getGet('transaction_category_id');
        $vehicleFilter = $this->request->getGet('vehicle_id');

        // 2. Query Data dengan Filter
        $builder = model('GeneralExpense')
            ->select('general_expenses.*, transaction_categories.name as category_name, vehicles.name as nama_kendaraan')
            ->join('transaction_categories', 'transaction_categories.id = general_expenses.transaction_category_id', 'left')
            ->join('vehicles', 'vehicles.id = general_expenses.vehicle_id', 'left');

        if (!empty($startDate)) {
            $builder->where('general_expenses.date >=', $startDate);
        }
        if (!empty($endDate)) {
            $builder->where('general_expenses.date <=', $endDate);
        }
        if (!empty($categoryId)) {
            $builder->where('general_expenses.category_id', $categoryId);
        }

        // Filter Logika Kendaraan
        if ($vehicleFilter === '') {
            //no filtering bahkan yg tidak terkait ikut
        } else if ($vehicleFilter === 'all') {
            $builder->where('general_expenses.vehicle_id !=',null);
        } else if (!empty($vehicleFilter)) {
            $builder->where('general_expenses.vehicle_id', $vehicleFilter);
        }

        $expenses = $builder->orderBy('general_expenses.date', 'ASC')->get()->getResultArray();

        // 3. Generate File Excel (PhpSpreadsheet)
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pengeluaran Umum');
        $sheet->setShowGridLines(true);

        // Header Judul
        $sheet->setCellValue('A1', 'LAPORAN PENGELUARAN UMUM');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1F4E5B'));
        
        $periodeText = "Periode: " . ($startDate ?: '-') . " s/d " . ($endDate ?: '-');
        $sheet->setCellValue('A2', $periodeText);
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('555555'));

        // Table Header
        $headers = ['No', 'Tanggal', 'Kategori', 'Kendaraan', 'Deskripsi', 'Nominal (Rp)'];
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
        $sheet->getStyle('A4:F4')->applyFromArray($styleHeader);
        $sheet->getRowDimension(4)->setRowHeight(26);

        // Populate Data
        $row = 5;
        $no = 1;
        $thinBorder = [
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'D3D3D3']]
            ]
        ];

        foreach ($expenses as $e) {
            $namaKendaraan = $e['nama_kendaraan'] ?: 'Tidak terkait kendaraan';

            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $e['date']);
            $sheet->setCellValue('C' . $row, $e['category_name']);
            $sheet->setCellValue('D' . $row, $namaKendaraan);
            $sheet->setCellValue('E' . $row, $e['description']);
            $sheet->setCellValue('F' . $row, $e['amount']);

            // Alignment & Formatting
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('F' . $row)->getNumberFormat()->setFormatCode('#,##0');

            // Apply Borders
            $sheet->getStyle("A{$row}:F{$row}")->applyFromArray($thinBorder);

            // Zebra Striping
            if ($no % 2 == 1) {
                $sheet->getStyle("A{$row}:F{$row}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('F9FBFB');
            }

            $row++;
        }

        // Summary Row (TOTAL)
        $sheet->mergeCells("A{$row}:E{$row}");
        $sheet->setCellValue("A{$row}", "TOTAL PENGELUARAN");
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("A{$row}")->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1F4E5B'));

        $sheet->setCellValue("F{$row}", "=SUM(F5:F" . ($row - 1) . ")");
        $sheet->getStyle("F{$row}")->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1F4E5B'));
        $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('#,##0');

        // Style Total Row
        $sheet->getStyle("A{$row}:F{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('E8F1F2');
        $sheet->getStyle("A{$row}:F{$row}")->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle("A{$row}:F{$row}")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_DOUBLE);

        // Auto-fit Column Widths
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // 4. Download File
        $fileName = 'Laporan_Pengeluaran_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}