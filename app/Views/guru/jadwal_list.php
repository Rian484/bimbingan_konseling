<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Jadwal Konseling - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-700">

    <!-- Premium Navbar -->
    <nav class="bg-white/80 backdrop-blur-xl border-b border-slate-200 fixed w-full z-50 top-0 left-0 transition-all shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex justify-between items-center">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="w-9 h-9 sm:w-11 sm:h-11 bg-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-indigo-600/20">
                    <i class="fas fa-shield-halved text-base sm:text-lg"></i>
                </div>
                <div>
                    <span class="font-extrabold text-base sm:text-xl text-slate-900 tracking-tight block leading-none">E-BK <span class="text-indigo-600">Digital</span></span>
                    <span class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1 block">Guru BK Portal</span>
                </div>
            </div>
            
            <div class="hidden lg:flex items-center space-x-1">
                <a href="/guru/dashboard" class="px-5 py-2.5 text-slate-500 hover:text-indigo-600 font-bold rounded-xl hover:bg-slate-50 transition-all">Dashboard</a>
                <a href="/guru/jadwal" class="px-5 py-2.5 bg-indigo-50 text-indigo-600 font-bold rounded-xl transition-all shadow-sm shadow-indigo-600/5">Manajemen Jadwal</a>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden md:flex flex-col items-end border-r border-slate-200 pr-4">
                    <span class="text-sm font-bold text-slate-900 leading-none"><?= session()->get('guru_name') ?></span>
                    <span class="text-[10px] font-black text-indigo-500 uppercase tracking-widest mt-1">Konselor Utama</span>
                </div>
                <div class="group relative">
                    <button class="flex items-center gap-2">
                        <div class="h-9 w-9 sm:h-11 sm:w-11 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 font-black border-2 border-white shadow-md cursor-pointer group-hover:bg-indigo-600 group-hover:text-white transition-all transform group-hover:rotate-6">
                            <?= substr(session()->get('guru_name'), 0, 1) ?>
                        </div>
                        <i class="fas fa-chevron-down text-[10px] text-slate-400 group-hover:rotate-180 transition-transform duration-300"></i>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div class="absolute top-full right-0 mt-3 w-56 bg-white rounded-[24px] shadow-2xl border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-4 group-hover:translate-y-0 z-50 overflow-hidden">
                        <div class="p-3">
                            <a href="/guru/profil" class="flex items-center gap-3 px-4 py-3 text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-indigo-600 rounded-xl transition-all group/item">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center group-hover/item:bg-indigo-100 group-hover/item:text-indigo-600 transition-colors">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                Profil Saya
                            </a>
                            <div class="h-[1px] bg-slate-100 my-2 mx-2"></div>
                            <a href="/guru/logout" class="flex items-center gap-3 px-4 py-3 text-xs font-bold text-rose-500 hover:bg-rose-50 rounded-xl transition-all group/logout">
                                <div class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center group-hover/logout:bg-rose-500 group-hover/logout:text-white transition-colors">
                                    <i class="fas fa-power-off"></i>
                                </div>
                                Keluar
                            </a>
                        </div>
                    </div>
                </div>
                <a href="/guru/logout" class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center rounded-xl bg-rose-50 text-rose-500 hover:bg-rose-600 hover:text-white transition-all shadow-sm" title="Keluar">
                    <i class="fas fa-power-off text-sm"></i>
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container mx-auto px-4 sm:px-6 md:px-8 py-6 sm:py-10 max-w-7xl pt-24 sm:pt-28">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Manajemen <span class="text-indigo-600">Jadwal</span></h1>
                <p class="text-slate-500 font-medium text-sm mt-1">Atur ketersediaan waktu dan kelola permintaan konseling siswa.</p>
            </div>
            <a href="/guru/dashboard" class="px-5 py-2.5 bg-white border border-slate-200 rounded-2xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-all flex items-center gap-2 shadow-sm">
                <i class="fas fa-arrow-left text-slate-400"></i> Dashboard
            </a>
        </div>


        <!-- Quick Actions & Slots -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            <!-- Form Tambah Slot -->
            <div class="bg-white rounded-[32px] shadow-sm border border-slate-200 p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 tracking-tight text-lg">Buka Slot Baru</h3>
                </div>
                <form action="/guru/jadwal/tambah" method="POST" class="space-y-5">
                    <?= csrf_field() ?>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Pilih Tanggal</label>
                        <input type="date" name="tanggal" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Pilih Jam</label>
                        <input type="time" name="jam" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all" required>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20 active:scale-[0.98]">
                        Simpan Slot Waktu
                    </button>
                    <p class="text-[10px] text-center text-slate-400 font-medium italic">Satu slot mewakili satu sesi konsultasi.</p>
                </form>
            </div>

            <!-- Daftar Slot Tersedia -->
            <div class="lg:col-span-2 bg-white rounded-[32px] shadow-sm border border-slate-200 p-8 overflow-hidden relative">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3 class="font-bold text-slate-900 tracking-tight text-lg">Slot Tersedia</h3>
                    </div>
                    <span class="text-xs font-bold text-slate-400"><?= count($jadwal_tersedia) ?> Slot Aktif</span>
                </div>
                
                <?php if(empty($jadwal_tersedia)): ?>
                    <div class="flex flex-col items-center justify-center py-10 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-calendar-xmark text-2xl text-slate-200"></i>
                        </div>
                        <p class="text-slate-400 italic text-sm font-medium">Belum ada slot waktu yang tersedia.<br>Silakan tambah slot baru di sebelah kiri.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                        <?php foreach($jadwal_tersedia as $t): ?>
                            <div class="bg-emerald-50/50 border border-emerald-100 rounded-2xl p-4 relative group transition-all hover:bg-emerald-50">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">Available</span>
                                    <p class="font-bold text-slate-900 mt-1"><?= date('d M Y', strtotime($t['tanggal'])) ?></p>
                                    <p class="text-emerald-700 font-black text-xl tracking-tight"><?= date('H:i', strtotime($t['jam'])) ?></p>
                                </div>
                                <button onclick="confirmAction('/guru/jadwal/hapus/<?= $t['id'] ?>', 'Hapus slot waktu ini? Siswa tidak akan bisa memilih slot ini lagi.', 'warning', 'Ya, Hapus!')" class="absolute top-3 right-3 w-8 h-8 flex items-center justify-center rounded-xl bg-white text-rose-500 shadow-sm opacity-0 group-hover:opacity-100 transition-all hover:bg-rose-500 hover:text-white">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div class="absolute bottom-0 left-0 right-0 h-12 bg-gradient-to-t from-white pointer-events-none"></div>
            </div>
        </div>

        <!-- Notification Sections (Priority) -->
        <div class="space-y-8 mb-12">
            
            <!-- Pending Requests -->
            <?php if(!empty($jadwal_pending)): ?>
            <div class="space-y-4">
                <div class="flex items-center gap-2 px-2">
                    <div class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></div>
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Menunggu Persetujuan <span class="bg-amber-100 text-amber-700 px-2 py-0.5 rounded-lg ml-2 text-xs"><?= count($jadwal_pending) ?> Baru</span></h3>
                </div>
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                    <?php foreach($jadwal_pending as $j): ?>
                        <div class="bg-white rounded-[32px] border-l-4 border-l-amber-500 shadow-lg shadow-amber-500/5 p-6 border border-slate-200">
                            <div class="flex flex-col md:flex-row gap-6">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-700">
                                            <?= strtoupper(substr($j['nama_lengkap'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-900 leading-none"><?= esc($j['nama_lengkap']) ?></h4>
                                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-1"><?= esc($j['kelas']) ?> &bull; <?= esc($j['jurusan']) ?></p>
                                        </div>
                                    </div>
                                    <div class="space-y-2 mb-4">
                                        <div class="flex items-center gap-2 text-sm">
                                            <i class="fas fa-calendar-day text-indigo-500 w-4"></i>
                                            <span class="font-bold text-slate-700"><?= date('d M Y', strtotime($j['tanggal'])) ?></span>
                                            <span class="text-slate-300">|</span>
                                            <span class="font-black text-indigo-600"><?= date('H:i', strtotime($j['jam'])) ?></span>
                                        </div>
                                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Topik & Keluhan</p>
                                            <p class="text-sm font-bold text-slate-800 mb-1"><?= esc($j['topik']) ?></p>
                                            <p class="text-xs text-slate-500 italic">"<?= esc($j['keluhan']) ?>"</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-full md:w-64 space-y-3">
                                    <!-- Approve Form -->
                                    <form action="/guru/jadwal/update/<?= $j['id'] ?>/disetujui" method="POST" class="space-y-2">
                                        <?= csrf_field() ?>
                                        <input type="text" name="pesan_guru" placeholder="Catatan ke siswa..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none">
                                        <button type="submit" class="w-full py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 transition-all shadow-md shadow-emerald-500/10">Setujui Pertemuan</button>
                                    </form>
                                    <!-- Reject Form -->
                                    <form action="/guru/jadwal/update/<?= $j['id'] ?>/ditolak" method="POST" class="space-y-2">
                                        <?= csrf_field() ?>
                                        <input type="text" name="pesan_guru" placeholder="Alasan penolakan..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs outline-none" required>
                                        <button type="submit" class="w-full py-2 bg-slate-100 text-rose-600 rounded-xl text-xs font-bold hover:bg-rose-50 transition-all">Tolak</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Canceled by Student Section -->
            <?php if(!empty($jadwal_cancelled)): ?>
            <div class="space-y-4">
                <div class="flex items-center gap-2 px-2">
                    <div class="w-2 h-2 rounded-full bg-rose-500"></div>
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Notifikasi Pembatalan Siswa</h3>
                </div>
                <div class="bg-white rounded-[32px] border border-rose-100 overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-rose-50/50 text-[10px] font-black text-rose-600 uppercase tracking-widest border-b border-rose-50">
                                <tr>
                                    <th class="px-8 py-5">Identitas Siswa</th>
                                    <th class="px-8 py-5">Rencana Awal</th>
                                    <th class="px-8 py-5">Alasan Pembatalan</th>
                                    <th class="px-8 py-5 text-center">Tinjau Pembatalan</th>
                                    <th class="px-8 py-5">Dibatalkan Pada</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-rose-50italic-last">
                                <?php foreach($jadwal_cancelled as $bc): ?>
                                    <tr class="hover:bg-rose-50/30 transition-colors">
                                        <td class="px-8 py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold">
                                                    <i class="fas fa-user-slash text-xs"></i>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-bold text-slate-900"><?= esc($bc['nama_lengkap']) ?></div>
                                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider"><?= esc($bc['kelas']) ?> &bull; <?= esc($bc['jurusan']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="text-xs font-bold text-slate-600"><?= date('d/m/y', strtotime($bc['tanggal'])) ?></div>
                                            <div class="text-sm font-extrabold text-indigo-600"><?= date('H:i', strtotime($bc['jam'])) ?></div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="p-3 bg-white border border-rose-100 rounded-xl shadow-sm text-xs italic text-rose-600 font-medium">
                                                "<?= esc($bc['alasan_batal'] ?: 'Siswa memilih membatalkan jadwal ini.') ?>"
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="flex flex-col gap-2 max-w-[200px] mx-auto">
                                                <form action="/guru/jadwal/cancel-action/<?= $bc['id'] ?>/approve" method="POST" class="w-full">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="pesan_guru" value="Pembatalan disetujui">
                                                    <button type="submit" class="w-full py-2 bg-rose-600 text-white rounded-xl text-[10px] font-black uppercase tracking-wider hover:bg-rose-700 transition-all shadow-md shadow-rose-200">Terima Batal</button>
                                                </form>
                                                <form action="/guru/jadwal/cancel-action/<?= $bc['id'] ?>/reject" method="POST" class="flex gap-2">
                                                    <?= csrf_field() ?>
                                                    <input type="text" name="pesan_guru" placeholder="Catatan..." class="text-[10px] border border-slate-200 rounded-lg px-2 py-1.5 w-full outline-none focus:border-indigo-500" required>
                                                    <button type="submit" class="bg-slate-200 text-slate-700 px-3 rounded-lg text-[10px] font-black uppercase hover:bg-slate-300">Tolak</button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5 text-[10px] font-bold text-slate-400">
                                            <?= date('d M Y, H:i', strtotime($bc['updated_at'])) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>

        <!-- History Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-extrabold text-slate-900 tracking-tight px-2">Riwayat & Log Terkini</h3>
            <div class="bg-white rounded-[32px] border border-slate-200 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">
                            <tr>
                                <th class="px-8 py-5">Identitas Siswa</th>
                                <th class="px-8 py-5">Waktu Sesi</th>
                                <th class="px-8 py-5">Status Akhir</th>
                                <th class="px-8 py-5">Catatan Konselor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 italic-last">
                            <?php if(!empty($jadwal_history)): ?>
                                <?php foreach($jadwal_history as $h): ?>
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-8 py-5">
                                            <div class="text-sm font-bold text-slate-900"><?= esc($h['nama_lengkap']) ?></div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="text-xs font-bold text-slate-800"><?= date('d F Y', strtotime($h['tanggal'])) ?></div>
                                            <div class="text-[10px] font-bold text-slate-400 mt-0.5"><?= date('H:i', strtotime($h['jam'])) ?> WIB</div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <span class="inline-flex px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider
                                                <?php
                                                    if($h['status'] == 'disetujui') echo 'bg-blue-100 text-blue-700';
                                                    elseif($h['status'] == 'selesai') echo 'bg-emerald-100 text-emerald-700';
                                                    elseif($h['status'] == 'cancel_pending') echo 'bg-amber-100 text-amber-700';
                                                    elseif($h['status'] == 'ditolak') echo 'bg-rose-100 text-rose-700';
                                                    else echo 'bg-slate-100 text-slate-600';
                                                ?>">
                                                <?= $h['status'] == 'cancel_pending' ? 'Tinjau Pembatalan' : esc($h['status']) ?>
                                            </span>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="text-xs font-semibold text-slate-600 max-w-xs leading-relaxed">
                                                <?= esc($h['pesan_guru'] ?: '-') ?>
                                                <?php if($h['alasan_batal']): ?>
                                                    <div class="text-[9px] text-rose-400 mt-1 italic font-black uppercase">Alasan Siswa: <?= esc($h['alasan_batal']) ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-8 py-10 text-center text-slate-400 text-sm italic">Belum ada riwayat aktivitas.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const SwalCustom = Swal.mixin({
            customClass: {
                confirmButton: 'px-6 py-3 rounded-2xl bg-indigo-600 text-white font-bold mx-2 shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all duration-300',
                cancelButton: 'px-6 py-3 rounded-2xl bg-slate-100 text-slate-600 font-bold mx-2 hover:bg-slate-200 transition-all duration-300',
                popup: 'rounded-[32px] border-none shadow-2xl'
            },
            buttonsStyling: false
        });

        function confirmAction(url, message, icon = 'warning', confirmText = 'Ya, Lanjutkan!') {
            SwalCustom.fire({
                title: 'Konfirmasi',
                text: message,
                icon: icon,
                showCancelButton: true,
                confirmButtonText: confirmText,
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        didOpen: () => { Swal.showLoading() },
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        customClass: { popup: 'rounded-3xl' }
                    });
                    window.location.href = url;
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            <?php if(session()->getFlashdata('success')): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '<?= session()->getFlashdata('success') ?>',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    customClass: { popup: 'rounded-[32px]' }
                });
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '<?= session()->getFlashdata('error') ?>',
                    timer: 4000,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    customClass: { popup: 'rounded-[32px]' }
                });
            <?php endif; ?>
        });
    </script>

    <!-- Bottom Navigation for Mobile (Guru) -->
    <?= view('components/guru_bottom_nav') ?>

</body>
</html>