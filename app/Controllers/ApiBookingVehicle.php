<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ApiBookingVehicle extends BaseController
{
    public function optionsByBooking($booking_id)
    {
        $data = model('BookingVehicle')
            ->select('booking_vehicles.*,vehicles.name as vehicle_name')
            ->orderBy('vehicles.name', 'ASC')
            ->where('booking_vehicles.booking_id',$booking_id)
            ->join('vehicles','vehicles.id=booking_vehicles.vehicle_id','left')
            ->findAll();

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
            'token' => csrf_hash(),
        ]);
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $rules = [

            'booking_id' => 'required',
            'vehicle_type_id' => 'required',
            'vehicle_id' => 'required',
            'rental_price' => 'required',

        ];

        if (!$this->validate($rules)) {

            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status' => false,
                    'errors' => $validation->getErrors(),
                    'token' => csrf_hash()
                ]);
        }

        model('BookingVehicle')->insert([

            'booking_id' => $this->request->getPost('booking_id'),
            'vehicle_id' => $this->request->getPost('vehicle_id'),
            'rental_price' => $this->request->getPost('rental_price'),

        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Vehicle added successfully.',
            'token' => csrf_hash()
        ]);
    }

    public function update()
    {

        if (!$this->request->isAJAX()) {
            return redirect()->back();
        }

        $bookingVehicle = model('BookingVehicle')->find($this->request->getPost('id'));

        if (!$bookingVehicle) {

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status' => false,
                    'message' => 'Vehicle not found',
                    'token' => csrf_hash()
                ]);
        }

        $validation = \Config\Services::validation();

        $rules = [
            'id' => 'required', //id dari booking_vehicles
            'booking_id' => 'required',
            'vehicle_type_id' => 'required',
            'vehicle_id' => 'required',
            'rental_price' => 'required',

        ];

        if (!$this->validate($rules)) {

            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status' => false,
                    'errors' => $validation->getErrors(),
                    'token' => csrf_hash()
                ]);
        }

        model('BookingVehicle')->update($this->request->getPost('id'),
            [
            'booking_id' => $this->request->getPost('booking_id'),
            'vehicle_id' => $this->request->getPost('vehicle_id'),
            'rental_price' => $this->request->getPost('rental_price'),

        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Vehicle updated successfully.',
            'token' => csrf_hash()
        ]);
    }




    public function delete()
    {
        // Prevent deletion if already given
      /*  if (model('Trip')->isInvoiced($id)) {

            echo json_encode([
                'status' => false,
                'message' => 'This trip has already been included in an invoice and cannot be deleted.'
            ]);

            return;
        }*/

        model('BookingVehicle')->delete($this->request->getPost('id'));

        echo json_encode([
            'status' => true,
            'token' => csrf_hash()
        ]);
    }

}
