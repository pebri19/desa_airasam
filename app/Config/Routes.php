<?php

namespace Config;

// Membuat layanan routes
$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// 1. HALAMAN DEPAN
$routes->get('/', 'Home::index');
$routes->get('/login', 'Auth::index');
$routes->post('/auth/process', 'Auth::process');
$routes->get('/logout', 'Auth::logout');
$routes->get('/register', 'Auth::register');
$routes->post('/auth/store', 'Auth::store');

// 2. GRUP OPERATOR
$routes->group('operator', ['filter' => 'auth:operator'], function($routes) {
    $routes->get('dashboard', 'Operator::index');
    
    // Presensi Manual & Data
    $routes->get('presensi_manual', 'Operator::manual');
    $routes->post('simpan_manual', 'Operator::simpanManual');
    $routes->get('data_perangkat', 'Operator::dataPerangkat');
    
    // Edit & Hapus
    $routes->get('hapus/(:num)', 'Operator::hapus/$1');
    $routes->get('edit/(:num)', 'Operator::edit/$1');
    $routes->post('update/(:num)', 'Operator::update/$1');
    $routes->get('hapus_operator/(:num)', 'Operator::hapusOperator/$1');

    // QR & Setting
    $routes->get('qrcode', 'Operator::qrcode');
    $routes->get('scan_saya', 'Operator::scanSaya');
    $routes->post('process_scan_saya', 'Operator::processScanSaya');
    $routes->get('setting_lokasi', 'Operator::settingLokasi');
    $routes->post('simpan_lokasi', 'Operator::simpanLokasi');

    // --- FITUR LAPORAN ---
    $routes->get('laporan', 'Operator::halamanLaporan');
    $routes->post('cetak', 'Operator::cetakLaporan');

    // --- FITUR TAMBAH PEGAWAI ---
    $routes->get('tambah_perangkat', 'Operator::tambah_perangkat');
    $routes->post('simpan_perangkat', 'Operator::simpan_perangkat'); // <-- Ini biar pas disave gak error
});

// 3. GRUP PERANGKAT
$routes->group('perangkat', ['filter' => 'auth:perangkat'], function($routes) {
    $routes->get('dashboard', 'Perangkat::index');
    $routes->get('scan', 'Perangkat::scan');
    $routes->post('process_scan', 'Perangkat::processScan');
    $routes->get('profil', 'Perangkat::profil');
    $routes->post('simpan_profil', 'Perangkat::simpanProfil');
});

if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}