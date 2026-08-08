<?php

namespace App\Controllers;
use App\Models\Reservation;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportCrewController extends BaseController
{
    public function index(): string
    {
        session()->set(['title'=>'Rekap Laporan Crew']);
        return view('report/crew/index');
    }
    public function viewReport(){
        $selected_month = $this->request->getVar('date');
        $viewData = [
            "report_period" =>$selected_month,
            "report_data" => $this->GenerateReportData($selected_month),
        ];
        return view('report/crew/report_view',$viewData);
    }

    public function ExcelReport()
    {
        $selected_month = $this->request->getVar('date');
        $report_data = $this->GenerateReportData($selected_month);
        $spreadsheet = new Spreadsheet();

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Tanggal')
            ->setCellValue('B1', 'Nama')
            ->setCellValue('C1', 'Tujuan')
            ->setCellValue('D1', 'Keterangan')
            ->setCellValue('E1', 'Unit')
            ->setCellValue('F1', 'Harga')
            ->setCellValue('G1', 'BBM')
            ->setCellValue('H1', 'Toll')
            ->setCellValue('I1', 'Driver')
            ->setCellValue('J1', 'Kernet')
            ->setCellValue('K1', 'Total');


        $currentRow = 2;

        foreach ($report_data as $value) {
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $currentRow,date('d',strtotime($value['start_date']))."-".date('d',strtotime($value['end_date'])))
                ->setCellValue('B' . $currentRow, $value['reservation_name'])
                ->setCellValue('C' . $currentRow, $value['destination'])
                ->setCellValue('D' . $currentRow, $value['information'])
                ->setCellValue('E' . $currentRow, $value['fleet_name'].' '.$value['fleet_type_name'])
                ->setCellValue('F' . $currentRow, $value['rental_price'])
                ->setCellValue('G' . $currentRow, $value['tr_fuel_costs'])
                ->setCellValue('H' . $currentRow, $value['tr_toll_fees'])
                ->setCellValue('I' . $currentRow, $value['tr_driver_fees'])
                ->setCellValue('J' . $currentRow, $value['tr_conductor_fees'])
                ->setCellValue('K' . $currentRow, $value['total_margin']);

            $currentRow++;
        }

        $spreadsheet->getProperties()
        ->setCreator("Rentalbis") // Sets the 'Author'
        ->setLastModifiedBy("Rentalbis") // Sets the 'Last Modified By'
        ->setTitle('Export Laporan Crew-'.$selected_month)
        ->setSubject("Report")
        ->setDescription("Document generated using PhpSpreadsheet");

        $writer = new Xlsx($spreadsheet);
        $filename = date('Y-m-d-His'). '-Export Laporan Crew-'.$selected_month;

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $filename . '.xlsx');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit();
    }
    public function PdfReport(){
        $selected_month = $this->request->getVar('date');
        $report_data = $this->GenerateReportData($selected_month);
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE); // Allows access to remote stylesheets, images, etc.
        $dompdf = new Dompdf($options);
        $viewData = [
            "report_period" =>$selected_month,
            "report_data" => $report_data,
        ];
        return view('report/crew/report_pdf',$viewData);
        /*
        $html = view('report/crew/report_pdf',$viewData);
        $dompdf->loadHtml($html);

        // (Optional) Setup the paper size and orientation
        $dompdf->setPaper('A4', 'landscape');
        // Render the HTML as PDF
        $dompdf->render();

        // Output the generated PDF to the browser for download/viewing
        $dompdf->stream("download_document.pdf", array("Attachment" => 1)); // 1 for download, 0 for inline display
        exit();

        */
    }
    public function GenerateReportData($selected_month){
        $timestamp = strtotime($selected_month . '-01'); // Ensure a valid date format
        $year = date('Y', $timestamp); 
        $month = date('m', $timestamp); 

        $reservation_model = new Reservation();
        $reported_reservation = $reservation_model->select('*')->getReported()->where('year(start_date)',$year)->where('month(start_date)',$month)->getTotal()->joinFleet()->orderBy('fleet_id')->findAll();
        return $reported_reservation;
        
        /*echo "<br>";
        
        if($reported_reservation){
            $fleet_id_temp = array();
            foreach ($reported_reservation as $key => $value) {
                if(!in_array($value['fleet_id'], $fleet_id_temp)){
                    array_push($fleet_id_temp, $value['fleet_id']);
                    echo "-----".$value['fleet_name']."-----";
                }
                echo "Tanggal :".date('d',strtotime($value['start_date']))."-".date('d',strtotime($value['end_date']))."</br>";
                echo "Unit :".$value['fleet_name']."</br>";
                echo "Nama :".$value['reservation_name']."</br>";
                echo "Tujuan :".$value['destination']."</br>";
                echo "Keterangan :".$value['information']."</br>";
                echo "Harga :".$value['rental_price']."</br>";
                echo "BBM :".$value['tr_fuel_costs']."</br>";
                echo "Toll :".$value['tr_toll_fees']."</br>";
                echo "Driver :".$value['tr_driver_fees']."</br>";
                echo "Kernet :".$value['tr_conductor_fees']."</br>";
                echo "Total :".$value['total_margin']."</br>";
                echo "<br>-----<br>";
            }

        }
        //return view('lte_sample_layout/default');*/
    }
}
