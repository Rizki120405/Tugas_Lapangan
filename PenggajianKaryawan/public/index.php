<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;

// Mulai sesi
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Definisikan route
Router::get('/', function() {
    if (\App\Core\Auth::user()) {
        header('Location: /dashboard');
    } else {
        header('Location: /login');
    }
    exit();
});

Router::get('/login', 'AuthController@showLoginForm');
Router::post('/login', 'AuthController@login');
Router::get('/logout', 'AuthController@logout');

Router::get('/dashboard', 'DashboardController@index');

Router::get('/karyawan', 'KaryawanController@index');
Router::get('/karyawan/create', 'KaryawanController@create');
Router::post('/karyawan', 'KaryawanController@store');
Router::get('/karyawan/(\d+)/edit', 'KaryawanController@edit');
Router::post('/karyawan/(\d+)', 'KaryawanController@update');
Router::get('/karyawan/(\d+)/delete', 'KaryawanController@delete');

Router::get('/absensi', 'AbsensiController@index');
Router::get('/absensi/create', 'AbsensiController@create');
Router::post('/absensi', 'AbsensiController@store');
Router::get('/absensi/(\d+)/edit', 'AbsensiController@edit');
Router::post('/absensi/(\d+)', 'AbsensiController@update');
Router::get('/absensi/(\d+)/delete', 'AbsensiController@delete');

Router::get('/penggajian', 'PenggajianController@index');
Router::get('/penggajian/create', 'PenggajianController@create');
Router::post('/penggajian', 'PenggajianController@store');
Router::get('/penggajian/(\d+)/edit', 'PenggajianController@edit');
Router::post('/penggajian/(\d+)', 'PenggajianController@update');
Router::get('/penggajian/(\d+)/delete', 'PenggajianController@delete');
Router::get('/penggajian/(\d+)/slip', 'PenggajianController@generateSlipGaji');

// Jalankan router
Router::dispatch();