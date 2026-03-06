<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');
$routes->get('/', 'Auth::login');
$routes->post('/prosesLogin', 'Auth::prosesLogin');
$routes->get('/logout', 'Auth::logout');

// $routes->get('/admin/dashboard', 'Admin::dashboard');
// $routes->get('/user/dashboard', 'User::dashboard');

$routes->get('/admin/dashboard', 'Absensi::adminDashboard');
$routes->post('admin/updateAbsensi', 'Absensi::updateAbsensi');
$routes->post('admin/uploadExcel', 'Absensi::uploadExcel');
$routes->get('/user/dashboard', 'Absensi::userDashboard');

$routes->post('/admin/import', 'Absensi::import');

$routes->group('', ['filter' => 'auth'], function($routes){
    $routes->get('/admin/dashboard', 'Admin::dashboard');
    $routes->get('/user/dashboard', 'User::dashboard');
});

$routes->get('/admin/users', 'AdminUser::index');
$routes->post('/admin/users/save', 'AdminUser::save');
$routes->get('/admin/users/delete/(:num)', 'AdminUser::delete/$1');
$routes->get('/admin/users/search', 'AdminUser::searchUser');

$routes->get('/admin/outlets', 'AdminOutlet::index');
$routes->post('/admin/outlets/save', 'AdminOutlet::save');
$routes->get('/admin/outlets/delete/(:num)', 'AdminOutlet::delete/$1');

$routes->get('/admin/transport', 'Transport::adminIndex');
$routes->get('/admin/transport/form', 'Transport::adminForm');
$routes->post('/admin/transport/simpan', 'Transport::simpan');
$routes->get('/admin/transport/delete/(:num)', 'Transport::delete/$1');
$routes->post('/admin/transport/preview', 'Transport::preview');
$routes->post('/admin/transport/getUser','Transport::getUser');
$routes->post('/admin/transport/getOutlet','Transport::getOutlet');
$routes->get('/admin/transport/export', 'Transport::exportExcel');
$routes->get('/admin/transport/export-rekap', 'Transport::exportRekap');
$routes->get('/admin/transport/send-email', 'Transport::sendEmailReport');

$routes->get('/user/transport', 'Transport::userIndex');
$routes->get('/user/transport/export', 'Transport::userExport');

$routes->get('/profile', 'Profile::index');
$routes->post('/profile/update', 'Profile::update');

$routes->get('/admin/kinerja', 'Laporan::adminIndex');
$routes->get('/admin/kinerja/detail/(:num)', 'Laporan::adminDetail/$1');
$routes->get('/admin/kinerja/export', 'Laporan::exportExcel');

$routes->get('/user/kinerja', 'Laporan::userIndex');
$routes->get('/user/kinerja/create', 'Laporan::create');
$routes->post('/user/kinerja/store', 'Laporan::store');
$routes->get('/user/kinerja/detail/(:num)', 'Laporan::userDetail/$1');
$routes->post('/user/kinerja/delete/(:num)', 'Laporan::delete/$1');
