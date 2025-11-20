<?php

namespace Config;

$routes = \Config\Services::routes();

// Load system routes first
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

$routes->get('/', 'AdminController::index');

$routes->group('admin', function ($routes) {

    $routes->get('/', 'AdminController::index');

    // Cars
    $routes->get('cars', 'AdminController::cars');
    $routes->get('cars/create', 'AdminController::createCar');
    $routes->post('cars/create', 'AdminController::storeCar');
    $routes->get('cars/edit/(:num)', 'AdminController::editCar/$1');
    $routes->post('cars/edit/(:num)', 'AdminController::updateCar/$1'); 
    $routes->get('cars/delete/(:num)', 'AdminController::deleteCar/$1');

    // Users
    $routes->get('users', 'AdminController::users');
    $routes->get('users/create', 'AdminController::createUser'); 
    $routes->post('users/create', 'AdminController::storeUser'); 
    $routes->get('users/edit/(:num)', 'AdminController::editUser/$1');
    $routes->post('users/update/(:num)', 'AdminController::updateUser/$1'); 
    $routes->get('users/delete/(:num)', 'AdminController::deleteUser/$1');

    // Rentals
    $routes->get('rentals', 'AdminController::rentals');
    $routes->get('rentals/create', 'AdminController::createRental'); // tampil form
    $routes->post('rentals/create', 'AdminController::storeRental'); // proses POST
    $routes->get('rentals/edit/(:num)', 'AdminController::editRental/$1');
    $routes->post('rentals/edit/(:num)', 'AdminController::updateRental/$1');
    $routes->get('rentals/delete/(:num)', 'AdminController::deleteRental/$1');
    $routes->get('rentals/complete/(:num)', 'AdminController::completeRental/$1');
    $routes->post('rentals/process-return/(:num)', 'AdminController::processReturn/$1');
    $routes->get('rentals/receipt/(:num)', 'AdminController::rentalReceipt/$1');

    // Tracker / Test
    // Tracker / Test
$routes->get('tracker', 'AdminController::tracker');
$routes->get('test-data', 'AdminController::testData');
$routes->get('cars/history/(:num)', 'AdminController::carHistory/$1');

});