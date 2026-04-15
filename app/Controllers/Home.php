<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\ActivityLogModel;
use App\Models\AnggotaModel;
use App\Models\ChatModel;
use App\Models\ContactModel;
use App\Models\JurusanModel;
use App\Models\GuruModel;
use App\Models\JadwalModel;
use App\Models\NotifikasiModel;
use App\Models\PengumumanModel;

class Home extends BaseController
{
    public function index(): string
    {
        $anggotaModel = new AnggotaModel();
        $pengumumanModel = new PengumumanModel();

        $data['total_anggota'] = 0;

        try {
            $data['total_anggota'] = $anggotaModel->countAll();
        } catch (\Exception $e) {
            // Log error secara internal, namun biarkan halaman tetap tampil
            log_message('error', 'Database Error on Index: ' . $e->getMessage());
        }

        $data['pengumuman'] = $pengumumanModel->where('is_active', 1)->orderBy('created_at', 'DESC')->findAll();

        return view('siswa/dashboard', $data);
    }

    public function riwayat()
    {
        if (!session()->get('is_student_logged_in')) {
            return redirect()->to('/login');
        }

        $jadwalModel = new JadwalModel();
        $studentId = session()->get('student_id');

        $data['riwayat'] = $jadwalModel->where('anggota_id', $studentId)
                                       ->orderBy('tanggal', 'DESC')
                                       ->orderBy('jam', 'DESC')
                                       ->findAll();

        return view('siswa/riwayat', $data);
    }
    public function login()
    {
        // Cek jika siswa sudah login
        if (session()->get('is_student_logged_in')) {
            return redirect()->to('/');
        }
        return view('siswa/login');
    }

    public function auth()
    {
        $session = session();
        $model = new AnggotaModel();
        $nisn = $this->request->getVar('nisn');
        $password = $this->request->getVar('password');
        
        $data = $model->where('nisn', $nisn)->first();
        
        if ($data) {
            $pass = $data['password'];
            if (password_verify($password, $pass)) {
                $ses_data = [
                    'student_id'       => $data['id'],
                    'student_name'     => $data['nama_lengkap'],
                    'student_nisn'     => $data['nisn'],
                    'is_student_logged_in'     => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('/');
            } else {
                $session->setFlashdata('error', 'Kata sandi salah');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('error', 'NISN tidak ditemukan');
            return redirect()->to('/login');
        }
    }

    public function adminLogin()
    {
        // Cek jika sudah login
        if (session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }
        return view('admin/admin_login');
    }
    
    public function authAdmin()
    {
        $session = session();
        $model = new AdminModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        
        $data = $model->where('username', $username)->first();
        
        if ($data) {
            $pass = $data['password'];
            if (password_verify($password, $pass)) {
                $ses_data = [
                    'admin_id'       => $data['id'],
                    'admin_name'     => $data['nama'],
                    'admin_username' => $data['username'],
                    'is_admin_logged_in'     => TRUE
                ];
                $session->set($ses_data);
                $session->setFlashdata('success', 'Selamat datang kembali, ' . $data['nama']);
                return redirect()->to('/admin/dashboard');
            } else {
                $session->setFlashdata('error', 'Password salah');
                return redirect()->to('/admin/login');
            }
        } else {
            $session->setFlashdata('error', 'Username tidak ditemukan');
            return redirect()->to('/admin/login');
        }
    }

    public function adminDashboard()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        
        $db = \Config\Database::connect();
        $anggotaModel = new AnggotaModel();
        $contactModel = new ContactModel();
        $chatModel = new ChatModel();

        // Mengambil Statistik
        $data['total_siswa'] = $anggotaModel->countAll();
        $data['total_pesan'] = $contactModel->countAll();
        $data['total_buku'] = 0; // Ditambahkan agar tidak error Undefined Variable di view
        
        // Menghitung jumlah siswa unik yang pernah mengirim pesan konseling
        $data['total_konseling'] = $chatModel->where('sender_role', 'anggota')
                                            ->distinct()
                                            ->select('sender_id')
                                            ->countAllResults();

        // Mengambil 5 Pesan Masuk Terbaru
        $data['pesan_terbaru'] = $contactModel->orderBy('created_at', 'DESC')->findAll(5);

        // --- STATISTIK LAYANAN BK (Berdasarkan Subject Pesan) ---
        $allMessages = $contactModel->findAll();
        $categories = [
            'Konseling Pribadi' => 0,
            'Bimbingan Karir' => 0,
            'Masalah Belajar' => 0,
            'Konseling Kelompok' => 0,
            'Lainnya' => 0
        ];

        foreach ($allMessages as $msg) {
            $subject = strtolower($msg['subject']);
            if (strpos($subject, 'pribadi') !== false || strpos($subject, 'personal') !== false || strpos($subject, 'masalah') !== false) {
                $categories['Konseling Pribadi']++;
            } elseif (strpos($subject, 'karir') !== false || strpos($subject, 'kerja') !== false || strpos($subject, 'kuliah') !== false) {
                $categories['Bimbingan Karir']++;
            } elseif (strpos($subject, 'belajar') !== false || strpos($subject, 'nilai') !== false || strpos($subject, 'sekolah') !== false) {
                $categories['Masalah Belajar']++;
            } elseif (strpos($subject, 'kelompok') !== false || strpos($subject, 'teman') !== false) {
                $categories['Konseling Kelompok']++;
            } else {
                $categories['Lainnya']++;
            }
        }

        $totalCategorized = array_sum($categories);
        $statsLayanan = [];
        foreach ($categories as $key => $count) {
            $statsLayanan[] = [
                'label' => $key,
                'percentage' => $totalCategorized > 0 ? round(($count / $totalCategorized) * 100) : 0
            ];
        }
        // Urutkan dari persentase terbesar
        usort($statsLayanan, function($a, $b) { return $b['percentage'] <=> $a['percentage']; });
        $data['stats_layanan'] = $statsLayanan;

        return view('admin/admin_dashboard', $data);
    }
    
    public function logoutAdmin()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function setupSiswa()
    {
        $model = new AnggotaModel();
        $nisn = '123456789';
        $password = '12345678';
        
        // Membuat hash password yang valid untuk PHP
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $existing = $model->where('nisn', $nisn)->first();
        
        if ($existing) {
            $model->update($existing['id'], ['password' => $hashedPassword]);
            return "Password berhasil direset. Silakan login dengan NISN: $nisn dan Password: $password";
        } else {
            $model->insert([
                'nisn' => $nisn, 
                'password' => $hashedPassword, 
                'nama_lengkap' => 'Siswa Teladan',
                'kelas' => '10',
                'jurusan' => 'RPL'
            ]);
            return "User berhasil dibuat. Silakan login dengan NISN: $nisn dan Password: $password";
        }
    }

    public function profil()
    {
        if (!session()->get('is_student_logged_in')) {
            return redirect()->to('/login');
        }
        $model = new AnggotaModel();
        $user = $model->find(session()->get('student_id'));

        // Mengambil statistik peminjaman
        $db = \Config\Database::connect();
        
        // Hitung jadwal konseling yang sedang aktif (pending atau approved)
        $jadwalAktif = $db->table('jadwal_konseling')
            ->where('anggota_id', $user['id'])
            ->whereIn('status', ['pending', 'disetujui'])
            ->countAllResults();

        // Hitung total pesan yang pernah dikirim/terima (Sesi Chat)
        $totalChat = $db->table('chats')
            ->where('sender_id', $user['id'])
            ->orWhere('receiver_id', $user['id'])
            ->countAllResults();

        // Hitung total riwayat pengajuan jadwal
        $totalJadwal = $db->table('jadwal_konseling')
            ->where('anggota_id', $user['id'])
            ->countAllResults();

        $data['user'] = $user;
        $data['stats'] = [
            'jadwalAktif' => $jadwalAktif,
            'totalChat'   => $totalChat,
            'totalJadwal' => $totalJadwal
        ];
        
        return view('siswa/profil', $data);
    }

    public function profilUpdate()
    {
        if (!session()->get('is_student_logged_in')) return redirect()->to('/login');
        
        $model = new AnggotaModel();
        $id = session()->get('student_id');

        $model->update($id, [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'no_telp'      => $this->request->getPost('no_telp'),
            'alamat'       => $this->request->getPost('alamat'),
        ]);

        // Update nama di session agar navbar ikut berubah
        session()->set('student_name', $this->request->getPost('nama_lengkap'));

        session()->setFlashdata('success', 'Profil berhasil diperbarui.');
        return redirect()->to('/profil');
    }

    public function ubahSandi()
    {
        if (!session()->get('is_student_logged_in')) return redirect()->to('/login');

        $model = new AnggotaModel();
        $id = session()->get('student_id');
        $user = $model->find($id);

        $currentPass = $this->request->getPost('current_password');
        $newPass = $this->request->getPost('new_password');

        if (password_verify($currentPass, $user['password'])) {
            $model->update($id, ['password' => password_hash($newPass, PASSWORD_DEFAULT)]);
            session()->setFlashdata('success', 'Kata sandi berhasil diubah.');
        } else {
            session()->setFlashdata('error', 'Kata sandi lama tidak sesuai.');
        }
        return redirect()->to('/profil');
    }

    public function adminProfil()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        
        $model = new AdminModel();
        $admin = $model->find(session()->get('admin_id'));
        
        $db = \Config\Database::connect();
        $data['total_logs'] = $db->table('activity_logs')
                                ->where('user_id', $admin['id'])
                                ->countAllResults();
        
        $data['admin'] = $admin;
        return view('admin/profil', $data);
    }

    public function adminProfilUpdate()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        
        $model = new AdminModel();
        $id = session()->get('admin_id');

        $model->update($id, [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
        ]);

        // Update session
        session()->set('admin_name', $this->request->getPost('nama'));
        session()->set('admin_username', $this->request->getPost('username'));

        session()->setFlashdata('success', 'Profil admin berhasil diperbarui.');
        return redirect()->to('/admin/profil');
    }

    public function adminProfilUbahSandi()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');

        $model = new AdminModel();
        $id = session()->get('admin_id');
        $admin = $model->find($id);

        $currentPass = $this->request->getPost('current_password');
        $newPass = $this->request->getPost('new_password');

        if (password_verify($currentPass, $admin['password'])) {
            $model->update($id, ['password' => password_hash($newPass, PASSWORD_DEFAULT)]);
            session()->setFlashdata('success', 'Kata sandi admin berhasil diubah.');
        } else {
            session()->setFlashdata('error', 'Kata sandi lama tidak sesuai.');
        }
        return redirect()->to('/admin/profil');
    }

    public function setupAdmin()
    {
        $model = new AdminModel();
        $username = 'admin@gmail.com';
        $password = 'admin123';
        
        // Membuat hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $existing = $model->where('username', $username)->first();
        
        if ($existing) {
            $model->update($existing['id'], ['password' => $hashedPassword]);
            return "Password Admin berhasil direset.<br>Username: $username<br>Password: $password";
        } else {
            $model->insert(['username' => $username, 'password' => $hashedPassword, 'nama' => 'Administrator']);
            return "Admin berhasil dibuat.<br>Username: $username<br>Password: $password";
        }
    }

    public function setupGuru()
    {
        $model = new GuruModel();
        $username = 'guru@gmail.com';
        $password = 'guru123';
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $existing = $model->where('username', $username)->first();
        
        if ($existing) {
            $model->update($existing['id'], ['password' => $hashedPassword]);
            return "Password Guru berhasil direset.<br>Username: $username<br>Password: $password";
        } else {
            $model->insert(['username' => $username, 'password' => $hashedPassword, 'nama' => 'Guru BK Sekolah']);
            return "Akun Guru berhasil dibuat.<br>Username: $username<br>Password: $password";
        }
    }

    // --- MANAJEMEN ANGGOTA (ADMIN) ---

    public function adminAnggota()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        $model = new AnggotaModel();
        $keyword = $this->request->getGet('q');
        
        if ($keyword) {
            $data['anggota'] = $model->like('nama_lengkap', $keyword)
                                    ->orLike('nisn', $keyword)
                                    ->findAll();
            $data['keyword'] = $keyword;
        } else {
            $data['anggota'] = $model->findAll();
            $data['keyword'] = '';
        }
        
        return view('admin/anggota_index', $data);
    }

    public function adminAnggotaHapus($id)
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        $model = new AnggotaModel();
        $model->delete($id);
        session()->setFlashdata('success', 'Data anggota berhasil dihapus.');
        return redirect()->to('/admin/anggota');
    }

    public function adminAnggotaTambah()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        $jurusanModel = new JurusanModel();
        $data['jurusan'] = $jurusanModel->findAll();
        return view('admin/anggota_tambah', $data);
    }

    public function adminAnggotaSimpan()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $model = new AnggotaModel();
        
        // Validasi sederhana (bisa dikembangkan)
        $nisn = $this->request->getVar('nisn');
        if($model->where('nisn', $nisn)->first()){
            session()->setFlashdata('error', 'NISN sudah terdaftar.');
            return redirect()->back()->withInput();
        }

        $model->save([
            'nama_lengkap' => $this->request->getVar('nama_lengkap'),
            'nisn'         => $nisn,
            'password'     => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'kelas'        => $this->request->getVar('kelas'),
            'jurusan'      => $this->request->getVar('jurusan'),
        ]);

        session()->setFlashdata('success', 'Anggota berhasil ditambahkan.');
        return redirect()->to('/admin/anggota');
    }

    public function adminAnggotaEdit($id)
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        $model = new AnggotaModel();
        $jurusanModel = new JurusanModel();
        $data['anggota'] = $model->find($id);
        $data['jurusan'] = $jurusanModel->findAll();
        return view('admin/anggota_edit', $data);
    }

    public function adminAnggotaUpdate($id)
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        
        $model = new AnggotaModel();
        
        $data = [
            'nama_lengkap' => $this->request->getVar('nama_lengkap'),
            'nisn'         => $this->request->getVar('nisn'),
            'kelas'        => $this->request->getVar('kelas'),
            'jurusan'      => $this->request->getVar('jurusan'),
        ];

        // Hanya update password jika diisi
        $password = $this->request->getVar('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update($id, $data);
        session()->setFlashdata('success', 'Data anggota berhasil diperbarui.');
        return redirect()->to('/admin/anggota');
    }

    // --- MANAJEMEN JURUSAN (ADMIN) ---

    public function adminJurusan()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        $model = new JurusanModel();
        $data['jurusan'] = $model->findAll();
        return view('admin/jurusan_index', $data);
    }

    public function adminJurusanTambah()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        return view('admin/jurusan_tambah');
    }

    public function adminJurusanSimpan()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        $model = new JurusanModel();
        $model->save(['nama_jurusan' => $this->request->getVar('nama_jurusan')]);
        session()->setFlashdata('success', 'Jurusan berhasil ditambahkan.');
        return redirect()->to('/admin/jurusan');
    }

    public function adminJurusanEdit($id)
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        $model = new JurusanModel();
        $data['jurusan'] = $model->find($id);
        return view('admin/jurusan_edit', $data);
    }

    public function adminJurusanUpdate($id)
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        $model = new JurusanModel();
        $model->update($id, ['nama_jurusan' => $this->request->getVar('nama_jurusan')]);
        session()->setFlashdata('success', 'Jurusan berhasil diperbarui.');
        return redirect()->to('/admin/jurusan');
    }

    public function adminJurusanHapus($id)
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        $model = new JurusanModel();
        $model->delete($id);
        session()->setFlashdata('success', 'Jurusan berhasil dihapus.');
        return redirect()->to('/admin/jurusan');
    }

    public function adminAnggotaExport()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        
        $model = new AnggotaModel();
        $anggota = $model->findAll();
        
        $filename = 'data_anggota_' . date('Ymd') . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; "); 

        echo "\xEF\xBB\xBF"; // UTF-8 BOM for Excel
        $file = fopen('php://output', 'w');
        $header = ['Nama Lengkap', 'Password (Hashed)', 'NISN', 'Kelas', 'Jurusan'];
        fputcsv($file, $header, ';');

        foreach ($anggota as $key => $value) {
            $line = [$value['nama_lengkap'], '********', $value['nisn'], $value['kelas'], $value['jurusan']];
            fputcsv($file, $line, ';');
        }
        fclose($file);
        exit;
    }

    public function adminAnggotaImportPage()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        return view('admin/anggota_import');
    }

public function adminAnggotaTemplate()
{
    if (!session()->get('is_admin_logged_in')) {
        return redirect()->to('/admin/login');
    }

    $filename = 'template_anggota.csv';

    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=\"$filename\"");

    echo "\xEF\xBB\xBF"; // UTF-8 BOM for Excel
    $file = fopen('php://output', 'w');

    // Header dengan pemisah titik koma ;
    fputcsv($file, ['Nama Lengkap', 'Password', 'NISN', 'Kelas', 'Jurusan'], ';');

    // Contoh isi
    fputcsv($file, ['Siswa Contoh', 'password123', '1234567890', '10', 'RPL'], ';');

    fclose($file);
    exit;
}



    public function adminAnggotaImport()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');

        $file = $this->request->getFile('file_csv');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $filepath = $file->getTempName();
            $fileHandle = fopen($filepath, "r");
            $model = new AnggotaModel();
            
            // Skip header baris pertama, gunakan pemisah ;
            fgetcsv($fileHandle, 0, ';');

            while (($row = fgetcsv($fileHandle, 0, ';')) !== FALSE) {
                // Format CSV harus: Nama, Password(Plain), NISN, Kelas, Jurusan
                if(count($row) >= 5) {
                    $data = [
                        'nama_lengkap' => $row[0],
                        'password'     => password_hash($row[1], PASSWORD_DEFAULT),
                        'nisn'         => $row[2],
                        'kelas'        => $row[3],
                        'jurusan'      => $row[4]
                    ];
                    // Cek duplikat NISN
                    if(!$model->where('nisn', $row[2])->first()){
                        $model->insert($data);
                    }
                }
            }
            fclose($fileHandle);
            session()->setFlashdata('success', 'Data berhasil diimport.');
        } else {
            session()->setFlashdata('error', 'Gagal mengupload file.');
        }
        return redirect()->to('/admin/anggota');
    }

    // --- GURU ADMIN ---

    public function adminGuru()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        
        $model = new GuruModel();
        $keyword = $this->request->getGet('q');
        
        if ($keyword) {
            $data['guru'] = $model->like('nama', $keyword)
                                 ->orLike('username', $keyword)
                                 ->findAll();
            $data['keyword'] = $keyword;
        } else {
            $data['guru'] = $model->findAll();
            $data['keyword'] = '';
        }
        
        return view('admin/guru_index', $data);
    }

    public function adminGuruTambah()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        return view('admin/guru_tambah');
    }

    public function adminGuruSimpan()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');

        $model = new GuruModel();
        $kelas_binaanArr = $this->request->getPost('kelas_binaan');
        $kelas_binaanStr = !empty($kelas_binaanArr) ? implode(',', $kelas_binaanArr) : '';

        $data = [
            'nama' => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'kelas_binaan' => $kelas_binaanStr
        ];

        try {
            $model->insert($data);
            session()->setFlashdata('success', 'Data guru berhasil ditambahkan.');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menambah data guru. Username mungkin sudah digunakan.');
        }

        return redirect()->to('/admin/guru');
    }

    public function adminGuruEdit($id)
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');

        $model = new GuruModel();
        $data['guru'] = $model->find($id);

        if (!$data['guru']) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        return view('admin/guru_edit', $data);
    }

    public function adminGuruUpdate($id)
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');

        $model = new GuruModel();
        $kelas_binaanArr = $this->request->getPost('kelas_binaan');
        $kelas_binaanStr = !empty($kelas_binaanArr) ? implode(',', $kelas_binaanArr) : '';

        $data = [
            'nama' => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'kelas_binaan' => $kelas_binaanStr
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update($id, $data);
        session()->setFlashdata('success', 'Data guru berhasil diperbarui.');

        return redirect()->to('/admin/guru');
    }

    public function adminGuruHapus($id)
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');

        $model = new GuruModel();
        $model->delete($id);
        session()->setFlashdata('success', 'Data guru berhasil dihapus.');

        return redirect()->to('/admin/guru');
    }

    // --- FITUR CHAT / KONSELING ---

    public function chatRoom()
    {
        if (!session()->get('is_student_logged_in')) {
            return redirect()->to('/login');
        }

        $chatModel = new ChatModel();
        $studentId = session()->get('student_id');
        $guruModel = new GuruModel();

        // Ambil kelas siswa saat ini
        $anggotaModel = new AnggotaModel();
        $student = $anggotaModel->find($studentId);
        $studentClass = $student ? $student['kelas'] : '';

        // Cari guru yang bertanggung jawab atas kelas siswa tersebut
        $guru = $guruModel->where("FIND_IN_SET('$studentClass', kelas_binaan) > 0")->first();
        if (!$guru) {
            // Fallback: Ambil guru pertama di database jika tidak ada yang cocok
            $guru = $guruModel->orderBy('id', 'ASC')->first();
        }
        $guruId = $guru ? $guru['id'] : 0;
        $data['guru'] = $guru;

        // Tandai pesan dari Guru sebagai sudah dibaca oleh Anggota saat membuka room
        $chatModel->where('sender_id', $guruId)
                  ->where('sender_role', 'guru') 
                  ->where('receiver_id', $studentId)
                  ->where('receiver_role', 'anggota') 
                  ->where('is_read', 0)
                  ->set(['is_read' => 1])
                  ->update();

        $data['chats'] = $chatModel->groupStart()
                ->where('sender_id', $studentId)->where('sender_role', 'anggota')
                ->where('receiver_id', $guruId)->where('receiver_role', 'guru')
            ->groupEnd()
            ->orGroupStart()
                ->where('sender_id', $guruId)->where('sender_role', 'guru')
                ->where('receiver_id', $studentId)->where('receiver_role', 'anggota')
            ->groupEnd()
            ->orderBy('created_at', 'ASC')
            ->findAll();

        // Ambil pesan otomatis dan kategori dari URL jika ada
        $data['pesan_otomatis'] = $this->request->getGet('pesan');
        $urlCategory = $this->request->getGet('category');

        // PENGELOMPOKAN: Cari kategori terakhir yang digunakan siswa ini agar tetap di kategori tersebut
        if ($urlCategory) {
            $data['kategori_aktif'] = $urlCategory;
        } else {
            $lastCat = $chatModel->where('sender_id', $studentId)
                                 ->where('category !=', null)
                                 ->orderBy('created_at', 'DESC')
                                 ->first();
            $data['kategori_aktif'] = $lastCat['category'] ?? '';
        }

        return view('siswa/chat_room', $data);
    }

    public function chatSend()
    {
        if (!session()->get('is_student_logged_in')) return redirect()->to('/login');

        $chatModel = new ChatModel();
        $guruModel = new GuruModel();
        $studentId = session()->get('student_id');

        $anggotaModel = new AnggotaModel();
        $student = $anggotaModel->find($studentId);
        $studentClass = $student ? $student['kelas'] : '';

        // Cari guru PK yg ditugaskan untuk kelas siswa ini
        $guru = $guruModel->where("FIND_IN_SET('$studentClass', kelas_binaan) > 0")->first();
        if (!$guru) {
            $guru = $guruModel->orderBy('id', 'ASC')->first();
        }
        $receiverId = $guru ? $guru['id'] : 0;

        // Log untuk memantau pengiriman
        log_message('debug', "ChatSend attempt: Student $studentId (Class: $studentClass) to Guru $receiverId");

        if ($receiverId == 0) {
            return redirect()->back()->with('error', 'Gagal mengirim pesan: Guru BK tidak ditemukan.');
        }

        $message = trim($this->request->getPost('message') ?? '');
        $replyTo = $this->request->getPost('reply_to');
        $category = $this->request->getPost('category');
        
        // Handle Upload File
        $file = $this->request->getFile('attachment');
        $attachmentUrl = '';
        $attachmentName = '';

        // Cek jika ada file yang diupload dan valid
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/chat';
            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $newName = $file->getRandomName();
            if ($file->move($uploadPath, $newName)) {
                $attachmentUrl = 'uploads/chat/' . $newName;
                $attachmentName = $file->getClientName();
            }
        }

        // Hanya simpan jika ada pesan atau file yang berhasil diupload
        if ($message !== '' || !empty($attachmentUrl)) {
            try {
                $chatModel->insert([
                    'sender_id'   => $studentId,
                    'sender_role' => 'anggota', 
                    'receiver_id' => $receiverId,
                    'receiver_role'=> 'guru', 
                    'message'     => $message,
                    'category'    => $category,
                    'attachment_url' => $attachmentUrl,
                    'attachment_name' => $attachmentName,
                    'is_read'     => 0,
                    'reply_to'    => !empty($replyTo) ? $replyTo : null
                ]);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Database Error saat mengirim pesan: ' . $e->getMessage());
            }
        }

        return redirect()->back();
    }

    public function chatEdit($id)
    {
        if (!session()->get('is_student_logged_in')) return redirect()->to('/login');
        
        $chatModel = new ChatModel();
        $chat = $chatModel->find($id);
        $message = $this->request->getPost('message');
        
        // Pastikan hanya pengirim yang bisa edit dan pesan tidak kosong
        if ($chat && 
            $chat['sender_id'] == session()->get('student_id') && 
            $chat['sender_role'] == 'anggota' && 
            !empty(trim($message))) {
            $chatModel->update($id, [
                'message' => $message,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        return redirect()->to('/konseling/chat');
    }

    public function chatDelete($id)
    {
        if (!session()->get('is_student_logged_in')) return redirect()->to('/login');
        
        $chatModel = new ChatModel();
        $chat = $chatModel->find($id);
        
        if ($chat && $chat['sender_id'] == session()->get('student_id') && $chat['sender_role'] == 'anggota') {
            // Hapus file lampiran jika ada
            if (!empty($chat['attachment_url']) && file_exists(FCPATH . $chat['attachment_url'])) {
                @unlink(FCPATH . $chat['attachment_url']);
            }
            $chatModel->delete($id);
        }
        
        return redirect()->to('/konseling/chat');
    }

    public function chatDeleteBulk()
    {
        if (!session()->get('is_student_logged_in')) return redirect()->to('/login');
        
        $ids = $this->request->getPost('ids');
        if (empty($ids)) return redirect()->back();

        $chatModel = new ChatModel();
        $studentId = session()->get('student_id');

        foreach ($ids as $id) {
            $chat = $chatModel->find($id);
            // Validasi kepemilikan pesan
            if ($chat && $chat['sender_id'] == $studentId && $chat['sender_role'] == 'anggota') {
                if (!empty($chat['attachment_url']) && file_exists(FCPATH . $chat['attachment_url'])) {
                    @unlink(FCPATH . $chat['attachment_url']);
                }
                $chatModel->delete($id);
            }
        }

        session()->setFlashdata('success', count($ids) . ' pesan berhasil dihapus.');
        return redirect()->to('/konseling/chat');
    }

    // --- FITUR GURU BK ---

    public function guruLogin()
    {
        if (session()->get('is_guru_logged_in')) {
            return redirect()->to('/guru/dashboard');
        }
        return view('guru/login');
    }

    public function guruAuth()
    {
        $session = session();
        $model = new GuruModel(); 
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        
        $data = $model->where('username', $username)->first();
        
        if ($data) {
            if (password_verify($password, $data['password'])) {
                $ses_data = [
                    'guru_id'       => $data['id'],
                    'guru_name'     => $data['nama'], 
                    'is_guru_logged_in' => TRUE
                ];
                $session->set($ses_data);
                $this->logActivity('Melakukan login ke sistem');
                return redirect()->to('/guru/dashboard');
            } else {
                $session->setFlashdata('error', 'Password salah');
                return redirect()->to('/guru/login');
            }
        } else {
            $session->setFlashdata('error', 'Username tidak ditemukan');
            return redirect()->to('/guru/login');
        }
    }

    public function guruDashboard()
    {
        if (!session()->get('is_guru_logged_in')) return redirect()->to('/guru/login');

        $chatModel = new ChatModel();
        $anggotaModel = new AnggotaModel();
        $jadwalModel = new JadwalModel(); // Load Model Jadwal
        $logModel = new ActivityLogModel();
        $guruId = session()->get('guru_id');

        // Ambil semua chat yang melibatkan Guru BK
        $allChats = $chatModel->where('sender_id', $guruId)
                              ->orWhere('receiver_id', $guruId)
                              ->orderBy('created_at', 'DESC')
                              ->findAll();

        // Kelompokkan chat berdasarkan siswa dan temukan kategori terakhir
        $conversations = [];
        foreach ($allChats as $chat) {
            $studentId = ($chat['sender_id'] == $guruId && ($chat['sender_role'] ?? 'guru') == 'guru') ? $chat['receiver_id'] : $chat['sender_id'];
            
            if ($studentId > 0 && !isset($conversations[$studentId])) {
                $student = $anggotaModel->find($studentId);
                
                // Cari kategori terakhir yang tidak null untuk percakapan ini
                $catData = $chatModel->where('category !=', null)
                                     ->groupStart()
                                         ->groupStart()
                                             ->where('sender_id', $studentId)->where('sender_role', 'anggota')
                                             ->where('receiver_id', $guruId)->where('receiver_role', 'guru')
                                         ->groupEnd()
                                         ->orGroupStart()
                                             ->where('sender_id', $guruId)->where('sender_role', 'guru')
                                             ->where('receiver_id', $studentId)->where('receiver_role', 'anggota')
                                         ->groupEnd()
                                     ->groupEnd()
                                     ->orderBy('created_at', 'DESC')
                                     ->first();

                $conversations[$studentId] = [
                    'student_id' => $studentId,
                    'student_name' => $student ? $student['nama_lengkap'] : 'Siswa Tidak Dikenal',
                    'student_nisn' => $student ? $student['nisn'] : '-',
                    'student_kelas' => $student ? $student['kelas'] : '-',
                    'student_jurusan' => $student ? $student['jurusan'] : '-',
                    'last_message' => $chat['message'],
                    'category' => $catData['category'] ?? 'Lainnya',
                    'time' => $chat['created_at'],
                    'unread_count' => 0
                ];
            }
            
            // Hitung pesan belum dibaca dari siswa
            if ($chat['sender_id'] == $studentId && ($chat['sender_role'] ?? 'anggota') == 'anggota' && $chat['receiver_id'] == $guruId && $chat['is_read'] == 0) {
                $conversations[$studentId]['unread_count']++;
            }
        }

        // Susun berdasarkan kategori untuk dikirim ke view
        $grouped = [];
        foreach ($conversations as $c) {
            $cat = $c['category'];
            if (!isset($grouped[$cat])) $grouped[$cat] = [];
            $grouped[$cat][] = $c;
        }
        $data['grouped_conversations'] = $grouped;
        $data['conversations'] = $conversations; // Tetap kirim versi flat untuk stats

        // Ambil 3 Permintaan Jadwal Terbaru (Pending) untuk GURU INI
        $data['jadwal_pending'] = $jadwalModel->select('jadwal_konseling.*, anggota.nama_lengkap, anggota.kelas, anggota.jurusan')
                                              ->join('anggota', 'anggota.id = jadwal_konseling.anggota_id')
                                              ->where('status', 'pending')
                                              ->where('guru_id', $guruId)
                                              ->orderBy('created_at', 'DESC')
                                              ->limit(3)
                                              ->findAll();

        // Ambil Pengajuan Pembatalan Terbaru untuk Widget Dashboard
        $data['jadwal_batal'] = $jadwalModel->select('jadwal_konseling.*, anggota.nama_lengkap')
                                              ->join('anggota', 'anggota.id = jadwal_konseling.anggota_id')
                                              ->where('status', 'cancel_pending')
                                              ->where('guru_id', $guruId)
                                              ->orderBy('updated_at', 'DESC')
                                              ->limit(3)
                                              ->findAll();

        $data['conversations'] = array_filter(array_values($conversations));
        $data['logs'] = $logModel->where('user_id', $guruId)
                                 ->orderBy('created_at', 'DESC')
                                 ->limit(5)
                                 ->findAll();

        return view('guru/dashboard', $data);
    }

    public function guruChatDetail($studentId)
    {
        if (!session()->get('is_guru_logged_in')) return redirect()->to('/guru/login');

        $chatModel = new ChatModel();
        $anggotaModel = new AnggotaModel();
        $guruId = session()->get('guru_id');

        // Tandai pesan dari siswa ini sebagai sudah dibaca
        $chatModel->where('sender_id', $studentId)
                  ->where('sender_role', 'anggota') 
                  ->where('receiver_id', $guruId)
                  ->where('receiver_role', 'guru') 
                  ->where('is_read', 0)
                  ->set(['is_read' => 1])
                  ->update();

        $data['student'] = $anggotaModel->find($studentId);
        if (!$data['student']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Siswa dengan ID $studentId tidak ditemukan.");
        }

        $data['chats'] = $chatModel->groupStart()
                ->where('sender_id', $guruId)->where('sender_role', 'guru')
                ->where('receiver_id', $studentId)->where('receiver_role', 'anggota')
            ->groupEnd()
            ->orGroupStart()
                ->where('sender_id', $studentId)->where('sender_role', 'anggota')
                ->where('receiver_id', $guruId)->where('receiver_role', 'guru')
            ->groupEnd()
            ->orderBy('created_at', 'ASC')
            ->findAll();

        // Cari kategori terbaru
        $catData = $chatModel->where('category !=', null)
                            ->groupStart()
                                ->groupStart()
                                    ->where('sender_id', $studentId)->where('sender_role', 'anggota')
                                    ->where('receiver_id', $guruId)->where('receiver_role', 'guru')
                                ->groupEnd()
                                ->orGroupStart()
                                    ->where('sender_id', $guruId)->where('sender_role', 'guru')
                                    ->where('receiver_id', $studentId)->where('receiver_role', 'anggota')
                                ->groupEnd()
                            ->groupEnd()
                            ->orderBy('created_at', 'DESC')
                            ->first();
        $data['current_category'] = $catData['category'] ?? 'Lainnya';

        return view('guru/chat_detail', $data);
    }

    public function guruChatReply()
    {
        if (!session()->get('is_guru_logged_in')) return redirect()->to('/guru/login');

        $chatModel = new ChatModel();
        $studentId = $this->request->getPost('student_id');
        $message = trim($this->request->getPost('message') ?? '');
        $replyTo = $this->request->getPost('reply_to');
        
        // Ambil detail siswa untuk log
        $anggotaModel = new AnggotaModel();
        $student = $anggotaModel->find($studentId);

        // Handle Upload File untuk Guru
        $file = $this->request->getFile('attachment');
        $attachmentUrl = '';
        $attachmentName = '';

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/chat';
            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $newName = $file->getRandomName();
            if ($file->move($uploadPath, $newName)) {
                $attachmentUrl = 'uploads/chat/' . $newName;
                $attachmentName = $file->getClientName();
            }
        }
        
        if ($message !== '' || !empty($attachmentUrl)) {
            $chatModel->save([
                'sender_id'   => session()->get('guru_id'),
                'sender_role' => 'guru', 
                'receiver_id' => $studentId,
                'receiver_role'=> 'anggota', 
                'message'     => $message,
                'attachment_url' => $attachmentUrl,
                'attachment_name' => $attachmentName,
                'is_read'     => 0,
                'reply_to'    => !empty($replyTo) ? $replyTo : null
            ]);
            $this->logActivity('Membalas pesan chat ke Siswa: ' . ($student ? esc($student['nama_lengkap']) . ' (NISN: ' . esc($student['nisn']) . ', Kelas: ' . esc($student['kelas']) . ' ' . esc($student['jurusan']) . ')' : 'ID: ' . $studentId));
        }

        return redirect()->to('/guru/chat/' . $studentId);
    }

    public function guruChatEdit($id)
    {
        if (!session()->get('is_guru_logged_in')) return redirect()->to('/guru/login');
        
        $chatModel = new ChatModel();
        $chat = $chatModel->find($id);
        $studentId = $this->request->getPost('student_id');
        $message = $this->request->getPost('message');
        
        // Guru sender_id adalah 0 dan pesan tidak kosong
        if ($chat && 
            $chat['sender_id'] == session()->get('guru_id') && 
            $chat['sender_role'] == 'guru' && 
            !empty(trim($message))) {
            $chatModel->update($id, [
                'message' => $message,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $this->logActivity('Mengedit pesan chat ID: ' . $id);
        }
        
        return redirect()->to('/guru/chat/' . $studentId);
    }

    public function guruChatDelete($id)
    {
        if (!session()->get('is_guru_logged_in')) return redirect()->to('/guru/login');
        
        $chatModel = new ChatModel();
        $chat = $chatModel->find($id);
        
        if ($chat && $chat['sender_id'] == session()->get('guru_id') && $chat['sender_role'] == 'guru') {
            if (!empty($chat['attachment_url']) && file_exists(FCPATH . $chat['attachment_url'])) {
                @unlink(FCPATH . $chat['attachment_url']);
            }
            $this->logActivity('Menghapus pesan chat ID: ' . $id);
            $chatModel->delete($id);
            return redirect()->to('/guru/chat/' . $chat['receiver_id']);
        }
        
        return redirect()->back();
    }

    public function guruChatDeleteBulk()
    {
        if (!session()->get('is_guru_logged_in')) return redirect()->to('/guru/login');

        $ids = $this->request->getPost('ids');
        $studentId = $this->request->getPost('student_id');
        if (empty($ids)) return redirect()->back();

        $chatModel = new ChatModel();
        $guruId = session()->get('guru_id');

        foreach ($ids as $id) {
            $chat = $chatModel->find($id);
            if ($chat && $chat['sender_id'] == $guruId && $chat['sender_role'] == 'guru') {
                if (!empty($chat['attachment_url']) && file_exists(FCPATH . $chat['attachment_url'])) {
                    @unlink(FCPATH . $chat['attachment_url']);
                }
                $chatModel->delete($id);
            }
        }

        session()->setFlashdata('success', count($ids) . ' pesan berhasil dihapus.');
        return redirect()->to('/guru/chat/' . $studentId);
    }

    // --- FITUR JADWAL TEMU (SISWA) ---

    public function jadwal()
    {
        if (!session()->get('is_student_logged_in')) {
            return redirect()->to('/login');
        }
        
        $jadwalModel = new JadwalModel();
        $studentId = session()->get('student_id');
        $anggotaModel = new AnggotaModel();
        $studentClass = $anggotaModel->find($studentId)['kelas'] ?? '';

        $guruModel = new GuruModel();
        $guru = $guruModel->where("FIND_IN_SET('$studentClass', kelas_binaan) > 0")->first();
        if (!$guru) $guru = $guruModel->orderBy('id', 'ASC')->first();
        $guruId = $guru ? $guru['id'] : 0;
        
        // Ambil jadwal yang tersedia (status 'available') dari guru BK masing-masing
        $data['jadwal_tersedia'] = $jadwalModel->where('status', 'available')
                                               ->where('guru_id', $guruId)
                                               ->where('tanggal >=', date('Y-m-d'))
                                               ->orderBy('tanggal', 'ASC')
                                               ->orderBy('jam', 'ASC')
                                               ->findAll();

        $data['riwayat_jadwal'] = $jadwalModel->where('anggota_id', $studentId)
                                              ->orderBy('created_at', 'DESC')
                                              ->findAll();
                                              
        return view('siswa/jadwal_index', $data);
    }

    public function jadwalSimpan()
    {
        if (!session()->get('is_student_logged_in')) return redirect()->to('/login');

        $jadwalModel = new JadwalModel();
        $jadwalId = $this->request->getPost('jadwal_id');
        
        // Cek ketersediaan
        $jadwal = $jadwalModel->find($jadwalId);
        if ($jadwal && $jadwal['status'] == 'available') {
            $jadwalModel->update($jadwalId, [
                'anggota_id' => session()->get('student_id'),
                'topik'      => $this->request->getPost('topik'),
                'keluhan'    => $this->request->getPost('keluhan'),
                'status'     => 'pending'
            ]);
            session()->setFlashdata('success', 'Jadwal berhasil dibooking. Menunggu konfirmasi Guru BK.');
        } else {
            session()->setFlashdata('error', 'Maaf, jadwal tersebut baru saja diambil orang lain.');
        }
        
        return redirect()->to('/konseling/jadwal');
    }

    public function jadwalCancel($id)
    {
        if (!session()->get('is_student_logged_in')) return redirect()->to('/login');

        $jadwalModel = new JadwalModel();
        $adminModel = new AdminModel();
        $notifModel = new NotifikasiModel();
        $studentId = session()->get('student_id');
        
        // Pastikan jadwal milik siswa yang sedang login
        $jadwal = $jadwalModel->where('id', $id)->where('anggota_id', $studentId)->first();
        
        if (!$jadwal) {
            session()->setFlashdata('error', 'Jadwal tidak ditemukan.');
            return redirect()->back();
        }

        // Hanya bisa cancel jika status masih pending atau approved
        if (!in_array($jadwal['status'], ['pending', 'disetujui'])) {
            session()->setFlashdata('error', 'Jadwal ini sudah tidak dapat dibatalkan.');
            return redirect()->back();
        }

        $alasan = $this->request->getPost('alasan_batal') ?: 'Tidak ada alasan';
        $jadwalModel->update($id, [
            'status' => 'cancel_pending',
            'alasan_batal' => $alasan
        ]);

        // Kirim notifikasi ke Guru BK yang menangani (ID 1/Admin) atau semua Admin
        $admins = $adminModel->findAll();
        foreach ($admins as $admin) {
            $notifModel->save([
                'user_id' => $admin['id'],
                'role'    => 'admin',
                'message' => "PENGAJUAN BATAL: " . session()->get('student_name') . " ingin membatalkan jadwal " . date('d/m', strtotime($jadwal['tanggal'])),
                'link'    => 'guru/jadwal',
                'is_read' => 0
            ]);
        }

        session()->setFlashdata('success', 'Jadwal berhasil dibatalkan.');
        return redirect()->to('/konseling/jadwal');
    }

    // --- FITUR JADWAL (GURU) ---

    public function guruJadwal()
    {
        $guruId = session()->get('guru_id');
        $jadwalModel = new JadwalModel();

        // Ambil slot yang tersedia (dibuat guru ini)
        $data['jadwal_tersedia'] = $jadwalModel->where('status', 'available')
                                               ->where('guru_id', $guruId)
                                               ->orderBy('tanggal', 'ASC')
                                               ->findAll();
        
        // Join dengan tabel anggota untuk dapat nama siswa
        $data['jadwal_pending'] = $jadwalModel->select('jadwal_konseling.*, anggota.nama_lengkap, anggota.kelas, anggota.jurusan')
                                              ->join('anggota', 'anggota.id = jadwal_konseling.anggota_id')
                                              ->where('status', 'pending')
                                              ->where('guru_id', $guruId)
                                              ->orderBy('tanggal', 'ASC')
                                              ->findAll();

        // Ambil Daftar Pengajuan Pembatalan dari Siswa (cancel_pending)
        $data['jadwal_cancelled'] = $jadwalModel->select('jadwal_konseling.*, anggota.nama_lengkap, anggota.kelas, anggota.jurusan')
                                              ->join('anggota', 'anggota.id = jadwal_konseling.anggota_id', 'left')
                                              ->where('status', 'cancel_pending')
                                              ->where('guru_id', $guruId)
                                              ->orderBy('updated_at', 'DESC')
                                              ->findAll();
                                              
        $data['jadwal_history'] = $jadwalModel->select('jadwal_konseling.*, anggota.nama_lengkap')
                                              ->join('anggota', 'anggota.id = jadwal_konseling.anggota_id')
                                              ->whereIn('status', ['disetujui', 'ditolak', 'selesai', 'cancel_pending'])
                                              ->where('guru_id', $guruId)
                                              ->orderBy('updated_at', 'DESC')
                                              ->limit(10)
                                              ->findAll();

        return view('guru/jadwal_list', $data);
    }

    public function guruTambahJadwal()
    {
        if (!session()->get('is_guru_logged_in')) return redirect()->to('/guru/login');
        
        $jadwalModel = new JadwalModel();
        $jadwalModel->save([
            'anggota_id' => null, 
            'guru_id'    => session()->get('guru_id'),
            'tanggal'    => $this->request->getPost('tanggal'),
            'jam'        => $this->request->getPost('jam'),
            'status'     => 'available',
            'topik'      => '-',
            'keluhan'    => '-'
        ]);
        
        $this->logActivity('Menambah slot jadwal baru pada tanggal: ' . $this->request->getPost('tanggal'));
        session()->setFlashdata('success', 'Slot jadwal berhasil ditambahkan.');
        return redirect()->to('/guru/jadwal');
    }

    public function guruHapusJadwal($id)
    {
        if (!session()->get('is_guru_logged_in')) return redirect()->to('/guru/login');
        $jadwalModel = new JadwalModel();
        // Hanya hapus jika status masih available
        $this->logActivity('Menghapus slot jadwal ID: ' . $id);
        $jadwalModel->where('id', $id)->where('status', 'available')->delete();
        session()->setFlashdata('success', 'Slot jadwal dihapus.');
        return redirect()->to('/guru/jadwal');
    }

    public function guruJadwalUpdate($id, $status)
    {
        if (!session()->get('is_guru_logged_in')) return redirect()->to('/guru/login');

        $jadwalModel = new JadwalModel();
        $notifModel = new NotifikasiModel();
        
        $jadwal = $jadwalModel->find($id);
        if(!$jadwal) return redirect()->back();

        $pesanGuru = $this->request->getPost('pesan_guru');

        $jadwalModel->update($id, [
            'status' => $status,
            'pesan_guru' => $pesanGuru
        ]);
        $this->logActivity('Mengubah status jadwal ID ' . $id . ' menjadi ' . $status);

        // Format tanggal agar lebih enak dibaca
        $tgl = date('d/m/Y', strtotime($jadwal['tanggal']));
        $jam = date('H:i', strtotime($jadwal['jam']));

        // Buat Notifikasi untuk Siswa
        if ($status == 'disetujui') {
            $msg = "Jadwal konseling ($tgl $jam) DISETUJUI.";
            if(!empty($pesanGuru)) $msg .= " Pesan: $pesanGuru";
        } else {
            $msg = "Jadwal konseling ($tgl) DITOLAK.";
            if(!empty($pesanGuru)) $msg .= " Info: $pesanGuru";
        }

        $notifModel->save([
            'user_id' => $jadwal['anggota_id'],
            'role'    => 'anggota',
            'message' => $msg,
            'link'    => 'konseling/jadwal',
            'is_read' => 0
        ]);

        return redirect()->to('/guru/jadwal');
    }

    public function guruCancelAction($id, $action)
    {
        if (!session()->get('is_guru_logged_in')) return redirect()->to('/guru/login');

        $jadwalModel = new JadwalModel();
        $notifModel = new NotifikasiModel();
        $jadwal = $jadwalModel->find($id);

        if (!$jadwal) return redirect()->back();

        $pesanGuru = $this->request->getPost('pesan_guru');
        
        if ($action == 'approve') {
            // Guru menyetujui pembatalan
            $newStatus = 'selesai';
            $notifMsg = "Permintaan pembatalan jadwal Anda (" . date('d/m', strtotime($jadwal['tanggal'])) . ") telah DISETUJUI oleh Guru BK.";
        } else {
            // Guru menolak pembatalan, maka status dikembalikan ke 'disetujui' (jadwal tetap jalan)
            $newStatus = 'disetujui';
            $notifMsg = "Permintaan pembatalan jadwal Anda (" . date('d/m', strtotime($jadwal['tanggal'])) . ") DITOLAK. Jadwal tetap dilaksanakan.";
        }

        if (!empty($pesanGuru)) {
            $notifMsg .= " Catatan: " . $pesanGuru;
        }

        $jadwalModel->update($id, [
            'status' => $newStatus,
            'pesan_guru' => $pesanGuru
        ]);
        $this->logActivity('Memproses aksi pembatalan pada jadwal ID: ' . $id);

        // Kirim Notifikasi balik ke Siswa
        $notifModel->save([
            'user_id' => $jadwal['anggota_id'],
            'role'    => 'anggota',
            'message' => $notifMsg,
            'link'    => 'konseling/jadwal',
            'is_read' => 0
        ]);

        session()->setFlashdata('success', 'Berhasil memproses pengajuan pembatalan.');
        return redirect()->to('/guru/jadwal');
    }

    // --- API NOTIFIKASI ---
    
    public function getNotifikasi()
    {
        $userId = null;
        $role = '';
        if (session()->get('is_student_logged_in')) {
            $userId = session()->get('student_id');
            $role = 'anggota';
        } elseif (session()->get('is_guru_logged_in')) {
            $userId = session()->get('guru_id');
            $role = 'admin'; // Sesuaikan dengan Enum di database Anda
        } elseif (session()->get('is_admin_logged_in')) {
            $userId = session()->get('admin_id');
            $role = 'admin';
        }

        if ($userId === null) return $this->response->setJSON([]);
        
        $notifModel = new NotifikasiModel();
        $notifs = $notifModel->where('user_id', $userId)
                             ->where('role', $role)
                             ->where('is_read', 0)
                             ->orderBy('created_at', 'DESC')
                             ->findAll();
                             
        return $this->response->setJSON($notifs);
    }
    
    public function readNotifikasi($id)
    {
        if (!session()->get('is_student_logged_in') && !session()->get('is_guru_logged_in') && !session()->get('is_admin_logged_in')) return $this->response->setJSON(['status'=>'error']);
        
        $notifModel = new NotifikasiModel();
        $notifModel->update($id, ['is_read' => 1]);
        
        return $this->response->setJSON(['status'=>'success']);
    }

    public function guruProfil()
    {
        if (!session()->get('is_guru_logged_in')) {
            return redirect()->to('/guru/login');
        }
        
        $model = new GuruModel();
        $guruId = session()->get('guru_id');
        $guru = $model->find($guruId);
        
        $db = \Config\Database::connect();
        
        // Stats: Total Chats involving this Guru
        $data['total_chats'] = $db->table('chats')
                                ->groupStart()
                                    ->where('sender_id', $guruId)->where('sender_role', 'guru')
                                ->groupEnd()
                                ->orGroupStart()
                                    ->where('receiver_id', $guruId)->where('receiver_role', 'guru')
                                ->groupEnd()
                                ->countAllResults();

        // Stats: Total Counseling Sessions managed by this Guru
        $data['total_jadwal'] = $db->table('jadwal_konseling')
                                ->where('guru_id', $guruId)
                                ->countAllResults();
        
        $data['guru'] = $guru;
        return view('guru/profil', $data);
    }

    public function guruLogout()
    {
        session()->destroy();
        return redirect()->to('/guru/login');
    }

    // --- ADMIN PESAN / CONTACT ---

    /**
     * Menampilkan daftar pesan masuk dari form hubungi kami untuk Admin
     */
    public function adminPesan()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        $model = new ContactModel();
        $data['pesan'] = $model->orderBy('created_at', 'DESC')->findAll();
        return view('admin/pesan_index', $data);
    }

    /**
     * Menghapus pesan masuk
     */
    public function adminPesanHapus($id)
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        $model = new ContactModel();
        $model->delete($id);
        session()->setFlashdata('success', 'Pesan berhasil dihapus.');
        return redirect()->to('/admin/pesan');
    }

    // --- ADMIN PENGUMUMAN CRUD ---

    public function adminPengumuman()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        $model = new PengumumanModel();
        $data['pengumuman'] = $model->orderBy('created_at', 'DESC')->findAll();
        return view('admin/pengumuman_index', $data);
    }

    public function adminPengumumanTambah()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        return view('admin/pengumuman_tambah');
    }

    public function adminPengumumanSimpan()
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        
        $model = new PengumumanModel();
        $data = [
            'judul'     => $this->request->getVar('judul'),
            'isi'       => $this->request->getVar('isi'),
            'is_active' => $this->request->getVar('is_active') ?? 1
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/pengumuman', $newName);
            $data['gambar'] = $newName;
        }

        $model->save($data);

        session()->setFlashdata('success', 'Pengumuman berhasil ditambahkan.');
        return redirect()->to('/admin/pengumuman');
    }

    public function adminPengumumanEdit($id)
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        $model = new PengumumanModel();
        $data['p'] = $model->find($id);
        return view('admin/pengumuman_edit', $data);
    }

    public function adminPengumumanUpdate($id)
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        
        $model = new PengumumanModel();
        $pengumuman = $model->find($id);
        
        $data = [
            'judul'     => $this->request->getVar('judul'),
            'isi'       => $this->request->getVar('isi'),
            'is_active' => $this->request->getVar('is_active') ?? 0
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus gambar lama jika ada
            if (!empty($pengumuman['gambar']) && file_exists(FCPATH . 'uploads/pengumuman/' . $pengumuman['gambar'])) {
                unlink(FCPATH . 'uploads/pengumuman/' . $pengumuman['gambar']);
            }
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/pengumuman', $newName);
            $data['gambar'] = $newName;
        }

        $model->update($id, $data);

        session()->setFlashdata('success', 'Pengumuman berhasil diperbarui.');
        return redirect()->to('/admin/pengumuman');
    }

    public function adminPengumumanHapus($id)
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        $model = new PengumumanModel();
        $pengumuman = $model->find($id);
        
        if ($pengumuman && !empty($pengumuman['gambar'])) {
            if (file_exists(FCPATH . 'uploads/pengumuman/' . $pengumuman['gambar'])) {
                unlink(FCPATH . 'uploads/pengumuman/' . $pengumuman['gambar']);
            }
        }
        
        $model->delete($id);
        session()->setFlashdata('success', 'Pengumuman berhasil dihapus.');
        return redirect()->to('/admin/pengumuman');
    }

    public function pengumumanDetail($id)
    {
        $model = new PengumumanModel();
        $data['p'] = $model->find($id);
        if (!$data['p']) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        
        return view('siswa/pengumuman_detail', $data);
    }

    public function about()
    {
        $data = [
            'title' => 'Tentang Kami',
            'transparent' => true // Agar navbar transparan di atas hero image jika diperlukan
        ];
        return view('pages/about', $data);
    }

    public function contact()
    {
        if (!session()->get('is_student_logged_in')) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengirim pesan.');
            return redirect()->to('/login');
        }

        $anggotaModel = new AnggotaModel();
        $student = $anggotaModel->find(session()->get('student_id'));

        $data = [
            'title' => 'Hubungi Kami',
            'student' => $student
        ];
        return view('pages/contact', $data);
    }

    public function contactSend()
    {
        if (!session()->get('is_student_logged_in')) {
            return redirect()->to('/login');
        }

        // Validasi input
        if (!$this->validate([
            'nama'    => 'required|min_length[3]',
            'jurusan' => 'required',
            'subject' => 'required|min_length[5]',
            'message' => 'required|min_length[10]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan ke database menggunakan ContactModel
        $model = new ContactModel();
        $model->save([
            'nama'    => $this->request->getVar('nama'),
            'jurusan' => $this->request->getVar('jurusan'),
            'subject' => $this->request->getVar('subject'),
            'message' => $this->request->getVar('message'),
            'anggota_id' => session()->get('student_id'), // Pastikan kolom ini ada di tabel contacts
        ]);

        return redirect()->to('/contact')->with('success', 'Terima kasih! Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.');
    }

    public function adminPesanDetail($id)
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        
        $contactModel = new ContactModel();
        $anggotaModel = new AnggotaModel();

        $data['p'] = $contactModel->find($id);
        $data['anggota'] = !empty($data['p']['anggota_id']) ? $anggotaModel->find($data['p']['anggota_id']) : null;

        return view('admin/pesan_detail', $data);
    }

    public function adminPesanReply($id)
    {
        if (!session()->get('is_admin_logged_in')) return redirect()->to('/admin/login');
        
        $model = new ContactModel();
        $notifModel = new NotifikasiModel();
        
        $pesan = $model->find($id);
        $reply = $this->request->getPost('reply');

        $model->update($id, [
            'reply_message' => $reply, // Pastikan kolom ini ada di tabel contacts
            'replied_at'    => date('Y-m-d H:i:s')
        ]);

        // Kirim Notifikasi ke Siswa
        if ($pesan['anggota_id']) {
            $notifModel->save([
                'user_id' => $pesan['anggota_id'],
                'role'    => 'anggota',
                'message' => "Admin telah membalas pesan Anda: " . $pesan['subject'],
                'link'    => 'contact/detail/' . $id,
                'is_read' => 0
            ]);
        }

        session()->setFlashdata('success', 'Balasan berhasil dikirim.');
        return redirect()->to('/admin/pesan');
    }

    public function contactDetail($id = null)
    {
        if ($id === null) {
            return redirect()->to('/profil/balasan-admin');
        }

        if (!session()->get('is_student_logged_in')) return redirect()->to('/login');
        
        $model = new ContactModel();
        $data['p'] = $model->where('id', $id)->where('anggota_id', session()->get('student_id'))->first();
        
        if (!$data['p']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Pesan tidak ditemukan atau Anda tidak memiliki akses.");
        }
        
        $data['title'] = 'Detail Balasan Admin';
        return view('pages/contact_detail', $data);
    }

    public function studentReplies()
    {
        if (!session()->get('is_student_logged_in')) {
            return redirect()->to('/login');
        }

        $contactModel = new ContactModel();
        $studentId = session()->get('student_id');

        // Mengambil semua pesan milik siswa tersebut yang sudah dibalas oleh admin
        $data['replies'] = $contactModel->where('anggota_id', $studentId)
                                        ->where('reply_message IS NOT NULL')
                                        ->orderBy('replied_at', 'DESC')
                                        ->findAll();
        return view('pages/student_replies', $data);
    }
}
