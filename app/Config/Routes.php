<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/layout/default', 'Home::defaultLayout');

$routes->get('/login', 'vAuth::login');
$routes->post('api/login', 'apiAuth::loginProcess');
$routes->get('logout', 'apiAuth::logout');

$routes->group('', ['filter' => ['isLoggedIn']], function($routes) {
	$routes->get('user','vUser');
	$routes->get('user/create','vUser::create');
	$routes->get('user/edit/(:num)','vUser::edit/$1');
	$routes->post('api/user/datatables','apiUser::datatables');
	$routes->post('api/user/store','apiUser::store');
	$routes->get('api/user/show/(:num)','apiUser::show/$1');
	$routes->post('api/user/update','apiUser::update');
	$routes->post('api/user/delete','apiUser::delete');


	$routes->get('/vehicle-type','vVehicleType');
	$routes->get('/vehicle-type/view/(:num)', 'vVehicleType::view/$1');
	$routes->get('/vehicle-type/create', 'vVehicleType::create');
	$routes->get('/vehicle-type/edit/(:num)', 'vVehicleType::edit/$1');
	$routes->post('/api/vehicle-type/datatables',
	        'apiVehicleType::datatables');
	$routes->post('/api/vehicle-type/store',
	        'apiVehicleType::store');
	$routes->get('/api/vehicle-type/show/(:num)',
	        'apiVehicleType::show/$1');
	$routes->post(
	    '/api/vehicle-type/update','apiVehicleType::update');
	$routes->post('/api/vehicle-type/delete','apiVehicleType::delete');
	$routes->get('/api/vehicle-type/options','apiVehicleType::options');

	$routes->get('/vehicle', 'vVehicle');
	$routes->get('/vehicle/create', 'vVehicle::create');
	$routes->get('/vehicle/view/(:num)','vVehicle::view/$1');
	$routes->get('/vehicle/edit/(:num)','vVehicle::edit/$1');
	$routes->post('/api/vehicle/datatables','apiVehicle::datatables');
	$routes->post('/api/vehicle/store','apiVehicle::store');
	$routes->get('/api/vehicle/show/(:num)','apiVehicle::show/$1');
	$routes->post('/api/vehicle/update','apiVehicle::update');
	$routes->post('/api/vehicle/delete','apiVehicle::delete');
	$routes->get('/api/vehicle/get-options-by-type/(:num)', 'apiVehicle::optionsByType/$1');
	$routes->get('/api/vehicle/options','apiVehicle::options');

	$routes->get('/', 'vBooking');
	$routes->get('/booking', 'vBooking');
	$routes->get('/booking/create', 'vBooking::create');
	$routes->get('/booking/view/(:num)','vBooking::view/$1');
	$routes->get('/booking/edit/(:num)','vBooking::edit/$1');
	$routes->post('/api/booking/datatables','apiBooking::datatables');
	$routes->post('/api/booking/store','apiBooking::store');
	$routes->get('/api/booking/show/(:num)','apiBooking::show/$1');
	$routes->post('/api/booking/update','apiBooking::update');
	$routes->post('/api/booking/delete','apiBooking::delete');
	$routes->get('/api/booking/options', 'apiBooking::options');
	$routes->get('/api/booking/options/(:any)', 'apiBooking::options/$1');
	$routes->get('/api/booking/export', 'ExportBooking::exportExcel');

	$routes->get('/api/booking-vehicle/get-options-by-booking/(:num)', 'apiBookingVehicle::optionsByBooking/$1');
	$routes->post('/api/booking-vehicle/create', 'apiBookingVehicle::store');
	$routes->post('/api/booking-vehicle/update', 'apiBookingVehicle::update');
	$routes->post('/api/booking-vehicle/delete', 'apiBookingVehicle::delete');

	$routes->get('/trip-report', 'vTripReport');
	$routes->get('/trip-report/create', 'vTripReport::create');
	$routes->post('/api/trip-report/datatables','apiTripReport::datatables');
	$routes->post('/api/trip-report/store','apiTripReport::store');
	$routes->post('/api/trip-report/delete','apiTripReport::delete');
	$routes->get('/api/trip-report/options', 'apiTripReport::options');
	$routes->get('/api/trip-report/export', 'ExportTripReport::exportExcel');

	$routes->get('/general-expense', 'vGeneralExpense');
	$routes->get('/general-expense/create', 'vGeneralExpense::create');
	$routes->get('/general-expense/view/(:num)','vGeneralExpense::view/$1');
	$routes->get('/general-expense/edit/(:num)','vGeneralExpense::edit/$1');
	$routes->post('/api/general-expense/datatables','apiGeneralExpense::datatables');
	$routes->post('/api/general-expense/store','apiGeneralExpense::store');
	$routes->get('/api/general-expense/show/(:num)','apiGeneralExpense::show/$1');
	$routes->post('/api/general-expense/update','apiGeneralExpense::update');
	$routes->post('/api/general-expense/delete','apiGeneralExpense::delete');
	$routes->get('/api/general-expense/options', 'apiGeneralExpense::options');
	$routes->get('/api/general-expense/export', 'ExportGeneralExpense::exportExcel');

	$routes->get('/api/transaction-category/options-by-type/(:segment)', 'apiTransactionCategory::optionsByType/$1');

	$routes->get('/payment', 'vPayment');
	$routes->get('/payment/create', 'vPayment::create');
	$routes->get('/payment/view/(:num)','vPayment::view/$1');
	$routes->get('/payment/edit/(:num)','vPayment::edit/$1');
	$routes->get('/payment/receipt-print/(:num)','vPayment::receiptPrint/$1');
	$routes->post('/api/payment/datatables','apiPayment::datatables');
	$routes->post('/api/payment/store','apiPayment::store');
	$routes->get('/api/payment/show/(:num)','apiPayment::show/$1');
	$routes->post('/api/payment/update','apiPayment::update');
	$routes->post('/api/payment/delete','apiPayment::delete');
	$routes->get('/api/payment/summary', 'apiPayment::paymentSummary');
	$routes->get('/api/payment/booking-payments', 'apiPayment::bookingPayments');
	$routes->get('/api/payment/options', 'apiPayment::options');


});