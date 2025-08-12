<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| File ini berisi aturan untuk mengarahkan URL ke Controller dan method
| yang sesuai.
|
| https://codeigniter.com/userguide3/general/routing.html
*/

// Pengaturan dasar dan controller default saat website pertama kali dibuka.
$route['default_controller'] = 'welcome';

// Controller yang akan dipanggil jika halaman tidak ditemukan (404 Not Found).
$route['404_override'] = 'welcome/notfound'; // Anda bisa membuat method notfound() di Welcome.

// Opsi untuk menerjemahkan tanda hubung (-) di URL menjadi underscore (_).
$route['translate_uri_dashes'] = FALSE;


/*
| -------------------------------------------------------------------------
| RUTE SPESIFIK APLIKASI ANDA
| -------------------------------------------------------------------------
| Letakkan semua rute yang jelas dan spesifik di sini.
| Rute yang lebih spesifik harus diletakkan di atas rute yang lebih umum.
| Contoh: 'produk/sepatu' harus di atas 'produk/(:any)'.
*/

// --- Rute untuk Backend (Halaman Admin/Dashboard) ---
$route['login']         = 'login';
$route['page']          = 'page';
$route['dashboard']     = 'dashboard/index';
$route['artikel']       = 'dashboard/artikel';  // Mungkin perlu lebih spesifik, misal: 'dashboard/artikel'
$route['profil']        = 'dashboard/profil';
$route['pengaturan']    = 'dashboard/pengaturan';
$route['pengguna']      = 'dashboard/pengguna';
$route['dashboard/pages'] = 'page/index';
// Jika Anda menggunakan nama controller 'auth', rute register bisa seperti ini:
// $route['register']      = 'auth/register';

// --- Rute untuk Manajemen Halaman (menunjuk ke controller 'Page') ---
$route['pages']                 = 'page';
$route['pages/tambah']          = 'page/tambah';
$route['pages/aksi_tambah']     = 'page/aksi_tambah';
$route['pages/edit/(:num)']     = 'page/edit/$1';
$route['pages/update']          = 'page/update';
$route['pages/hapus/(:num)']    = 'page/hapus/$1';

$route['404_override'] = 'welcome/notfound';

// application/config/routes.php

// ... (rute-rute Anda yang sudah ada) ...


// === [TAMBAHAN] Rute untuk Manajemen Portfolio ===
$route['dashboard/portfolio']           = 'portfolio';
$route['dashboard/portfolio/tambah']    = 'portfolio/tambah';
$route['dashboard/portfolio/aksi_tambah'] = 'portfolio/aksi_tambah';
$route['dashboard/portfolio/edit/(:num)']   = 'portfolio/edit/$1';
$route['dashboard/portfolio/aksi_update'] = 'portfolio/aksi_update';
$route['dashboard/portfolio/hapus/(:num)']  = 'portfolio/hapus/$1';

// === [TAMBAHAN] Rute untuk Manajemen Kategori Portfolio ===
$route['dashboard/portfolio-kategori']           = 'portfolio_kategori';
$route['dashboard/portfolio-kategori/tambah']    = 'portfolio_kategori/tambah';
$route['dashboard/portfolio-kategori/aksi_tambah'] = 'portfolio_kategori/aksi_tambah';
$route['dashboard/portfolio-kategori/edit/(:num)']   = 'portfolio_kategori/edit/$1';
$route['dashboard/portfolio-kategori/aksi_update'] = 'portfolio_kategori/aksi_update';
$route['dashboard/portfolio-kategori/hapus/(:num)']  = 'portfolio_kategori/hapus/$1';

// === [TAMBAHAN] Rute untuk Manajemen Layanan ===
$route['dashboard/layanan']                 = 'layanan';
$route['dashboard/layanan/tambah']          = 'layanan/tambah';
$route['dashboard/layanan/aksi_tambah']     = 'layanan/aksi_tambah';
$route['dashboard/layanan/edit/(:num)']     = 'layanan/edit/$1';
$route['dashboard/layanan/aksi_update']     = 'layanan/aksi_update';
$route['dashboard/layanan/hapus/(:num)']    = 'layanan/hapus/$1';

// --- Rute untuk Frontend (Halaman Publik) ---
$route['blog']                  = 'welcome/blog';
$route['blog/(:num)']           = 'welcome/blog/$1'; // Untuk pagination halaman blog

$route['search']                = 'welcome/search';

$route['kategori/(:any)']       = 'welcome/kategori/$1';
$route['kategori/(:any)/(:num)'] = 'welcome/kategori/$1/$2'; // Untuk pagination kategori

$route['page/(:any)']           = 'welcome/page/$1'; // Untuk halaman statis seperti "tentang-kami"

// --- Rute untuk Admin CMS Baru ---
$route['admin'] = 'admin/dashboard';
$route['admin/dashboard'] = 'admin/dashboard';
$route['admin/article'] = 'admin/article';
$route['admin/article/(:any)'] = 'admin/article/$1';
$route['admin/category'] = 'admin/category';
$route['admin/category/(:any)'] = 'admin/category/$1';
$route['admin/user'] = 'admin/user';
$route['admin/user/(:any)'] = 'admin/user/$1';
$route['admin/login'] = 'admin/auth/login';
$route['admin/logout'] = 'admin/auth/logout';

$route['(:any)'] = 'welcome/single/$1';

$route['dashboard/portfolio']           = 'portfolio';
$route['dashboard/portfolio/tambah']    = 'portfolio/tambah';
$route['dashboard/portfolio/aksi_tambah'] = 'portfolio/aksi_tambah';
$route['dashboard/portfolio/edit/(:num)']   = 'portfolio/edit/$1';
$route['dashboard/portfolio/aksi_update'] = 'portfolio/aksi_update';
$route['dashboard/portfolio/hapus/(:num)']  = 'portfolio/hapus/$1';

$route['dashboard/portfolio-kategori']           = 'portfolio_kategori';
$route['dashboard/portfolio-kategori/tambah']    = 'portfolio_kategori/tambah';
$route['dashboard/portfolio-kategori/aksi_tambah'] = 'portfolio_kategori/aksi_tambah';
$route['dashboard/portfolio-kategori/edit/(:num)']   = 'portfolio_kategori/edit/$1';
$route['dashboard/portfolio-kategori/aksi_update'] = 'portfolio_kategori/aksi_update';
$route['dashboard/portfolio-kategori/hapus/(:num)']  = 'portfolio_kategori/hapus/$1';
$route['portfolio/(:num)'] = 'welcome/portfolio_detail/$1';

$route['dashboard/layanan']                 = 'layanan';
$route['dashboard/layanan/tambah']          = 'layanan/tambah';
$route['dashboard/layanan/aksi_tambah']     = 'layanan/aksi_tambah';
$route['dashboard/layanan/edit/(:num)']     = 'layanan/edit/$1';
$route['dashboard/layanan/aksi_update']     = 'layanan/aksi_update';
$route['dashboard/layanan/hapus/(:num)']    = 'layanan/hapus/$1';