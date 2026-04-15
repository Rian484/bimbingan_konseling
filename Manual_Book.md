# 📖 Buku Panduan (Manual Book) Penggunaan Sistem Bimbingan Konseling Sekolah

Selamat datang di Buku Panduan Sistem Bimbingan Konseling Sekolah. Sistem ini dirancang untuk memfasilitasi komunikasi dan penjadwalan antara Siswa, Guru Bimbingan Konseling (BK), dan Administrator Sekolah. 

Sistem ini memiliki **3 Kategori Pengguna Utama**, yaitu:
1. **Siswa (Anggota)**: Pengguna yang melakukan konseling, membuat jadwal temu, dan berkomunikasi dengan Guru BK.
2. **Guru BK**: Pengguna yang mengelola jadwal konseling, merespons permintaan jadwal, dan melayani chat konseling siswa.
3. **Administrator**: Pengguna yang mengelola master data (siswa, jurusan, pengumuman), dan pemantauan sistem.

---

## 👨‍🎓 BAGIAN 1: PANDUAN UNTUK SISWA (ANGGOTA)

### 1.1. Login ke Sistem
1. Buka halaman utama website.
2. Klik tombol **Login** atau akses URL `/login`.
3. Masukkan **NISN** dan **Kata Sandi (Password)** Anda. (Catatan: Siswa baru bisa meminta password default ke Admin sekolah).
4. Klik tombol **Masuk**.

### 1.2. Halaman Beranda & Pengumuman
- Setelah login, di halaman beranda (Home), Anda dapat melihat **Pengumuman Terbaru** dari pihak sekolah/Admin.
- Klik pada pengumuman untuk melihat detail isi pengumuman beserta gambar (jika ada).

### 1.3. Mengelola Profil & Ubah Sandi
1. Navigasikan ke menu **Profil** dari menu utama.
2. Anda dapat melengkapi biodata diri seperti Nama, Email, Nomor Telepon, dan Alamat.
3. Pada halaman yang sama, terdapat tab/tombol untuk **Ubah Kata Sandi** guna menjaga keamanan akun Anda.

### 1.4. Fitur Konseling (Chat)
1. Buka menu **Konseling -> Chat**.
2. Anda akan langsung masuk ke ruang chat (Chat Room) dengan Guru BK Anda.
3. **Kirim Pesan:** Ketik keluhan atau hal yang ingin dikonsultasikan di kolom pesan.
4. **Kirim Lampiran (File/Gambar):** Klik ikon lampiran (attachment) untuk menyisipkan dokumen atau foto hasil tes/lainnya.
5. Anda dapat mengedit atau menghapus pesan yang sudah Anda kirim.

### 1.5. Penjadwalan Temu (Konseling Langsung)
1. Buka menu **Konseling -> Jadwal**.
2. Sistem akan menampilkan **Slot Jadwal Kosong** (Available) yang sudah disediakan oleh Guru BK untuk hari ini ke depan.
3. Klik tombol **Booking / Ambil Jadwal** pada slot waktu yang diinginkan.
4. Masukkan **Topik Konseling** dan **Keluhan/Deskripsi Singkat**.
5. Tunggu konfirmasi (Disetujui/Ditolak) dari Guru BK (Pemberitahuan akan masuk via lonceng Notifikasi di pojok atas).
6. **Pembatalan:** Jika Anda berhalangan, pada Riwayat Jadwal, Anda dapat mengklik **Batalkan** asalkan status masih *Pending* atau *Disetujui*, serta mengisi alasan pembatalan.

### 1.6. Fitur Hubungi Kami
- Untuk laporan umum (di luar sesi konseling), gunakan menu **Hubungi Kami**.
- Masukkan subject (judul keluhan) dan pesan. Pesan ini akan dibaca langsung oleh Administrator sekolah.

---

## 🧑‍🏫 BAGIAN 2: PANDUAN UNTUK GURU BK

### 2.1. Login Guru BK
1. Akses halaman login khusus guru: `/guru/login`.
2. Masukkan **Username** dan **Kata Sandi** (Hubungi Administrator jika belum memiliki).
3. Anda akan diarahkan ke **Dashboard Guru BK**.

### 2.2. Dashboard Guru
Dashboard menampilkan informasi cepat (widget):
- Daftar pesan masuk belum terbaca dari siswa.
- Daftar pengajuan jadwal terbaru yang berstatus *Pending*.
- Daftar pengajuan pembatalan jadwal dari siswa.
- Log aktivitas terbaru Anda.

### 2.3. Melayani Chat Konseling
1. Pada menu **Chat/Konseling**, Anda melihat daftar siswa yang memiliki riwayat chat dengan Anda (terurut dari yang terbaru).
2. Terdapat angka indikator (badge) jika ada pesan yang belum dibaca dari siswa tertentu.
3. Klik pada nama/percakapan siswa tersebut untuk membuka **Room Chat Detail**.
4. Anda dapat membalas pesan, menyisipkan file/dokumen, mengedit, dan menghapus pesan Anda.

### 2.4. Mengelola Slot & Jadwal Temu
Guru BK bertanggung jawab untuk membuat "waktu kerja/jadwal kosong" (Slot Available) yang bisa dipesan oleh siswa.

**A. Membuat Slot Kosong:**
1. Masuk ke menu **Jadwal**.
2. Klik **Tambah Jadwal**.
3. Tentukan **Tanggal** dan **Jam** kapan Anda bersedia menerima konseling tatap muka atau zoom.
4. Simpan, maka slot ini akan muncul di layar siswa.

**B. Merespons Permintaan Konseling Siswa (Pending):**
1. Di bagian Pengajuan Jadwal, lihat nama siswa, keluhan, dan tanggal.
2. Klik **Terima (Approve)** atau **Tolak (Reject)**.
3. Anda bisa mengisi *Pesan Tambahan* untuk siswa (misal: ruang bertemu di mana, atau alasan mengapa ditolak). Catatan otomatis terkirim sebagai Notifikasi ke Siswa.

**C. Merespons Pembatalan Siswa:**
1. Siswa yang membatalkan jadwal akan masuk dengan status *Cancel Pending*.
2. Anda harus merespon persetujuan batal tersebut agar slot jadwal selesai (selesai diproses).

---

## 👨‍💻 BAGIAN 3: PANDUAN UNTUK ADMINISTRATOR

### 3.1. Login Admin
1. Akses URL: `/admin/login`.
2. Masukkan **Username** dan **Password** Admin.

### 3.2. Dashboard Statistik
Admin akan melihat tampilan ringkasan:
- Total Siswa Terdaftar.
- Total Pesan Masuk (via Hubungi Kami).
- Total Siswa yang sedang/telah melakukan konseling.
- **Grafik Analisa Subject Konseling** (Diambil dari kategori masalah umum dari kontak siswa).

### 3.3. Mengelola Data Master Jurusan
1. Navigasi ke menu **Master Data -> Jurusan** (Gunakan URL `/admin/jurusan` jika menu tersembunyi).
2. Kelola (Tambah, Edit, Hapus) daftar nama jurusan yang tersedia di sekolah (contoh: IPA, IPS, RPL, TKJ).

### 3.4. Mengelola Data Siswa (Anggota)
1. Buka menu **Manajemen Siswa** atau `/admin/anggota`.
2. Anda akan melihat daftar semua siswa yang terdaftar.
3. **Tambah Manual:** Klik Tambah, isi Nama, NISN, Password (disarankan Password disamakan dengan NISN terlebih dahulu, siswa bisa menggantinya), Kelas, dan Jurusan.
4. **Ubah (Edit):** Digunakan untuk me-reset password siswa yang lupa passwod/tersesat kelola akun atau memperbaiki kesalahan pengetikan nama.
5. **Import/Export Data Massal:** 
   - Anda bisa mendownload format Template CSV (`/admin/anggota/template`).
   - Isi file template tersebut menggunakan Excel/Spreadsheet.
   - Gunakan fitur **Import CSV** untuk memasukkan ratusan siswa sekaligus ke dalam sistem secara cepat.
   - Gunakan Export untuk mencadangkan (backup) data siswa dalam file `.csv`.

### 3.5. Mengelola Pengumuman
1. Ini adalah konten berita yang tampil langsung di Home page para siswa/publik.
2. Menu: **Pengumuman**.
3. Klik **Tambah Pengumuman**, masukkan **Judul**, **Isi Pengumuman** (bisa HTML sederhana / teks lengkap), dan lampirkan **Gambar Utama** berita jika diperlukan.
4. Anda dapat menset pengumuman tersebut *Active* (Tampil) atau *Non-Active*.

### 3.6. Membaca Kotak Masuk (Pesan Hubungi Kami)
1. Buka menu **Pesan Masuk** (`/admin/pesan`).
2. Digunakan untuk membaca saran, masukan, komplain, atau aduan bullying dari form Hubungi Kami.
3. Pesan yang dirasa kurang pas atau sudah selesai ditindaklanjuti dapat Dihapus.

---
> [!NOTE] 
> Jika terjadi *Error* 404 (Halaman tidak ditemukan) saat mengakses fitur, selalu perhatikan apakah URL yang Anda tuju sudah benar sesuai hak akses Anda (`/admin/...` untuk Administrator, `/guru/...` untuk Guru BK, dan root path `/...` untuk Siswa).
