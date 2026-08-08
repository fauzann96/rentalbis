<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Reservation;
use App\Models\Fleet;
use App\Models\FleetTypeReserved;
use App\Models\ReservationPayment;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReservationInvoiceController extends BaseController
{
    public function invoice($reservation_id = null,$num=null){
        session()->set(['title'=>'Kwitansi Rental']);
        return view('reservation/reservation_invoice',$this->getInvoiceData($reservation_id,$num));
    }
    public function printInvoice($reservation_id = null,$num=null){
        session()->set(['title'=>'Kwitansi Rental']);
        return view('reservation/reservation_invoice_print',$this->getInvoiceData($reservation_id,$num));
    }
    public function exportPdf($reservation_id = null,$num=null)
    {
        session()->set(['title'=>'Kwitansi Rental']);
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE); // Allows access to remote stylesheets, images, etc.
        $dompdf = new Dompdf($options);
        $viewData = $this->getInvoiceData($reservation_id,$num);

        
        $html = view('reservation/reservation_invoice_pdf',$viewData);
        //return $html;
        $dompdf->loadHtml($html);

        // (Optional) Setup the paper size and orientation
        $dompdf->setPaper('A4', 'landscape');
        // Render the HTML as PDF
        $dompdf->render();

        // Output the generated PDF to the browser for download/viewing
        $dompdf->stream(date('Y-m-d-His')."-invoice".$viewData['reservation']['reservation_name'].'.pdf', array("Attachment" => 1)); // 1 for download, 0 for inline display
        exit();
        
    }

    private function getInvoiceData($reservation_id = null,$num=null)
    {
        $reservation_model = new Reservation();
        $reservation = $reservation_model->getDuration()->getAmountPaid()->getUnitInfo()->find($reservation_id);
        $payment_model = new ReservationPayment();
        $reserved_fleet_model = new FleetTypeReserved();
        $viewData = [
            'reservation' => $reservation,
            'payment' => $payment_model->select('reservation_payment.*')->joinReservationPaymentType()->find($num),
            'payment_due'=>$reservation['rental_price']-$reservation['amount_paid'],
            'fleet_reserved' => $reserved_fleet_model->getTotalPrice($reservation['duration'])->select('count(*) as total_fleet_type')->groupBy('type_seq')->FleetTypeReserved($reservation_id),
        ];

        return $viewData;
    }
}

