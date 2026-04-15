<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/about', 'Home::about');
// app/Config/Routes.php

$routes->get('/contact', 'Home::contact');
$routes->get('/contact/detail/(:num)', 'Home::contactDetail');
$routes->post('/contact/send', 'Home::contactSend');
$routes->get('/riwayat', 'Home::riwayat');
$routes->get('/login', 'Home::login');
$routes->post('/login/auth', 'Home::auth');
$routes->get('/profil', 'Home::profil');
$routes->get('/profil/balasan-admin', 'Home::studentReplies');
$routes->post('/profil/update', 'Home::profilUpdate');
$routes->post('/profil/ubah-sandi', 'Home::ubahSandi');
$routes->get('/setup-siswa', 'Home::setupSiswa');
$routes->get('/setup-admin', 'Home::setupAdmin');
$routes->get('/logout', 'Home::logout');
$routes->get('/admin/login', 'Home::adminLogin');
$routes->get('/admin/dashboard', 'Home::adminDashboard');
$routes->post('/admin/login/auth', 'Home::authAdmin');
$routes->get('/admin/logout', 'Home::logoutAdmin');
$routes->get('/admin/profil', 'Home::adminProfil');
$routes->post('/admin/profil/update', 'Home::adminProfilUpdate');
$routes->post('/admin/profil/ubah-sandi', 'Home::adminProfilUbahSandi');


// Routes Anggota Admin
$routes->get('/admin/anggota', 'Home::adminAnggota');
$routes->get('/admin/anggota/hapus/(:num)', 'Home::adminAnggotaHapus/$1');
$routes->get('admin/anggota/tambah', 'Home::adminAnggotaTambah');
$routes->post('admin/anggota/simpan', 'Home::adminAnggotaSimpan');
$routes->get('admin/anggota/edit/(:num)', 'Home::adminAnggotaEdit/$1');
$routes->post('admin/anggota/update/(:num)', 'Home::adminAnggotaUpdate/$1');
$routes->get('admin/anggota/export', 'Home::adminAnggotaExport');
$routes->get('admin/anggota/import', 'Home::adminAnggotaImportPage');
$routes->post('admin/anggota/import', 'Home::adminAnggotaImport');
$routes->get('admin/anggota/template', 'Home::adminAnggotaTemplate');

// Routes Jurusan Admin
$routes->get('/admin/jurusan', 'Home::adminJurusan');
$routes->get('/admin/jurusan/tambah', 'Home::adminJurusanTambah');
$routes->post('/admin/jurusan/simpan', 'Home::adminJurusanSimpan');
$routes->get('/admin/jurusan/edit/(:num)', 'Home::adminJurusanEdit/$1');
$routes->post('/admin/jurusan/update/(:num)', 'Home::adminJurusanUpdate/$1');
$routes->get('/admin/jurusan/hapus/(:num)', 'Home::adminJurusanHapus/$1');

// Routes Guru Admin
$routes->get('/admin/guru', 'Home::adminGuru');
$routes->get('/admin/guru/tambah', 'Home::adminGuruTambah');
$routes->post('/admin/guru/simpan', 'Home::adminGuruSimpan');
$routes->get('/admin/guru/edit/(:num)', 'Home::adminGuruEdit/$1');
$routes->post('/admin/guru/update/(:num)', 'Home::adminGuruUpdate/$1');
$routes->get('/admin/guru/hapus/(:num)', 'Home::adminGuruHapus/$1');

// Routes Pesan / Contact Admin
$routes->get('/admin/pesan', 'Home::adminPesan');
$routes->get('/admin/pesan/hapus/(:num)', 'Home::adminPesanHapus/$1');
$routes->get('/admin/pesan/detail/(:num)', 'Home::adminPesanDetail/$1');
$routes->post('/admin/pesan/reply/(:num)', 'Home::adminPesanReply/$1');

// Routes Pengumuman Admin
$routes->get('/admin/pengumuman', 'Home::adminPengumuman');
$routes->get('/admin/pengumuman/tambah', 'Home::adminPengumumanTambah');
$routes->post('/admin/pengumuman/simpan', 'Home::adminPengumumanSimpan');
$routes->get('/admin/pengumuman/edit/(:num)', 'Home::adminPengumumanEdit/$1');
$routes->post('/admin/pengumuman/update/(:num)', 'Home::adminPengumumanUpdate/$1');
$routes->get('/admin/pengumuman/hapus/(:num)', 'Home::adminPengumumanHapus/$1');
$routes->get('/pengumuman/detail/(:num)', 'Home::pengumumanDetail/$1');

// Routes Siswa / Layanan BK
$routes->get('/siswa/dashboard', 'Home::index');
$routes->get('/konseling/individu', 'Home::konselingIndividu');
$routes->get('/konseling/kelompok', 'Home::konselingKelompok');
$routes->get('/konseling/karir', 'Home::konselingKarir');
$routes->get('/konseling/kotak-masalah', 'Home::kotakMasalah');

// Route Chat
$routes->get('/konseling/chat', 'Home::chatRoom');
$routes->post('/konseling/chat/send', 'Home::chatSend');
$routes->post('/konseling/chat/edit/(:num)', 'Home::chatEdit/$1');
$routes->get('/konseling/chat/delete/(:num)', 'Home::chatDelete/$1'); // Hapus tunggal
$routes->post('/konseling/chat/delete-bulk', 'Home::chatDeleteBulk'); // Hapus massal

// Route Jadwal Konseling (Siswa)
$routes->get('/konseling/jadwal', 'Home::jadwal');
$routes->post('/konseling/jadwal/simpan', 'Home::jadwalSimpan');
$routes->post('/konseling/jadwal/cancel/(:num)', 'Home::jadwalCancel/$1');
$routes->get('/notifikasi/get', 'Home::getNotifikasi');
$routes->post('/notifikasi/read/(:num)', 'Home::readNotifikasi/$1');

// Route Guru BK
$routes->get('/guru/login', 'Home::guruLogin');
$routes->post('/guru/login/auth', 'Home::guruAuth');
$routes->get('/guru/dashboard', 'Home::guruDashboard');
$routes->get('/guru/jadwal', 'Home::guruJadwal');
$routes->post('/guru/jadwal/tambah', 'Home::guruTambahJadwal');
$routes->get('/guru/jadwal/hapus/(:num)', 'Home::guruHapusJadwal/$1');
$routes->post('/guru/jadwal/update/(:num)/(:segment)', 'Home::guruJadwalUpdate/$1/$2');
$routes->post('/guru/jadwal/cancel-action/(:num)/(:segment)', 'Home::guruCancelAction/$1/$2');
$routes->get('/guru/chat/(:num)', 'Home::guruChatDetail/$1');
$routes->post('/guru/chat/reply', 'Home::guruChatReply');
$routes->post('/guru/chat/edit/(:num)', 'Home::guruChatEdit/$1');
$routes->get('/guru/chat/delete/(:num)', 'Home::guruChatDelete/$1');
$routes->post('/guru/chat/delete-bulk', 'Home::guruChatDeleteBulk'); // Hapus massal
$routes->get('/guru/logout', 'Home::guruLogout');
$routes->get('/guru/profil', 'Home::guruProfil');

