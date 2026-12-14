<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// Front End Publik (Katalog KOMIKVERSE)
$routes->get('/', 'KatalogController::index');
$routes->get('katalog', 'KatalogController::index');
$routes->get('katalog/random', 'KatalogController::random');
$routes->get('katalog/(:num)', 'KatalogController::detail/$1');

// Authentication
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

// Area Terproteksi (Login wajib)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('riwayat-pinjam', 'PeminjamanController::riwayatSaya');

    // Khusus Anggota (Ajukan & Kelola Pengajuan Peminjaman Mandiri)
    $routes->group('', ['filter' => 'role:anggota'], static function ($routes) {
        $routes->post('ajukan-pinjam/(:num)', 'PeminjamanController::ajukan/$1');
        $routes->get('riwayat-pinjam/(:num)', 'PeminjamanController::detailSaya/$1');
        $routes->post('riwayat-pinjam/batal/(:num)', 'PeminjamanController::batalkanPengajuan/$1');
    });

    // Khusus Petugas (Verifikasi Pengajuan Peminjaman — BUKAN Admin)
    $routes->group('', ['filter' => 'role:petugas'], static function ($routes) {
        $routes->post('peminjaman/setujui/(:num)', 'PeminjamanController::setujui/$1');
        $routes->post('peminjaman/tolak/(:num)', 'PeminjamanController::tolak/$1');
    });

    // Akses Admin & Petugas
    $routes->group('', ['filter' => 'role:admin,petugas'], static function ($routes) {
        // CRUD Komik
        $routes->get('komik', 'KomikController::index');
        $routes->get('komik/create', 'KomikController::create');
        $routes->post('komik/store', 'KomikController::store');
        $routes->get('komik/(:num)', 'KomikController::show/$1');
        $routes->get('komik/edit/(:num)', 'KomikController::edit/$1');
        $routes->post('komik/update/(:num)', 'KomikController::update/$1');
        $routes->post('komik/toggle-hot/(:num)', 'KomikController::toggleHot/$1');
        $routes->post('komik/delete/(:num)', 'KomikController::delete/$1');

        // CRUD Genre
        $routes->get('genre', 'GenreController::index');
        $routes->get('genre/create', 'GenreController::create');
        $routes->post('genre/store', 'GenreController::store');
        $routes->get('genre/edit/(:num)', 'GenreController::edit/$1');
        $routes->post('genre/update/(:num)', 'GenreController::update/$1');
        $routes->post('genre/delete/(:num)', 'GenreController::delete/$1');

        // Transaksi Peminjaman & Pengembalian
        $routes->get('peminjaman', 'PeminjamanController::index');
        $routes->get('peminjaman/create', 'PeminjamanController::create');
        $routes->post('peminjaman/store', 'PeminjamanController::store');
        $routes->get('peminjaman/(:num)', 'PeminjamanController::detail/$1');
        $routes->post('peminjaman/kembalikan/(:num)', 'PeminjamanController::kembalikan/$1');

        // Laporan
        $routes->get('laporan', 'LaporanController::index');
        $routes->get('laporan/cetak', 'LaporanController::print');
    });

    // Khusus Admin (Kelola Anggota & Hak Akses)
    $routes->group('', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('anggota', 'AnggotaController::index');
        $routes->get('anggota/create', 'AnggotaController::create');
        $routes->post('anggota/store', 'AnggotaController::store');
        $routes->get('anggota/edit/(:num)', 'AnggotaController::edit/$1');
        $routes->post('anggota/update/(:num)', 'AnggotaController::update/$1');
        $routes->post('anggota/delete/(:num)', 'AnggotaController::delete/$1');
    });
});
