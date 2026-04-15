<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Guru BK Dashboard - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        @media (max-width: 767px) {
            .guru-main-content { padding-top: 6rem !important; }
        }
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
                <a href="/guru/dashboard" class="px-5 py-2.5 bg-indigo-50 text-indigo-600 font-bold rounded-xl transition-all shadow-sm shadow-indigo-600/5">Dashboard</a>
                <a href="/guru/jadwal" class="px-5 py-2.5 text-slate-500 hover:text-indigo-600 font-bold rounded-xl hover:bg-slate-50 transition-all">Manajemen Jadwal</a>
            </div>

            <div class="flex items-center gap-2 sm:gap-4">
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

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-16 guru-main-content">
        
        <!-- Welcome Section -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Apa kabar hari ini, <span class="text-indigo-600 italic"><?= explode(' ', session()->get('guru_name'))[0] ?>?</span></h1>
                <p class="text-slate-500 font-medium mt-1 text-sm sm:text-base">Ayo bantu siswa kita meraih masa depan yang lebih cerah.</p>
            </div>
            <div class="flex items-center gap-3 bg-white px-4 sm:px-5 py-3 rounded-2xl shadow-sm border border-slate-200 self-start sm:self-auto">
                <div class="w-9 h-9 sm:w-10 sm:h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                    <i class="far fa-calendar-check"></i>
                </div>
                <div class="text-left">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Hari Ini</p>
                    <p class="text-xs sm:text-sm font-bold text-slate-700 leading-none"><?= date('l, d F Y') ?></p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Column: Insights & Quick Info -->
            <div class="lg:col-span-4 flex flex-col gap-8">
                
                <!-- Performance Stats -->
                <div class="bg-white rounded-[32px] shadow-sm border border-slate-200 p-8 relative overflow-hidden group">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-indigo-50 rounded-full blur-2xl group-hover:bg-indigo-100 transition-colors duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-600/30">
                                <i class="fas fa-chart-line text-sm"></i>
                            </div>
                            <h3 class="font-black text-slate-900 text-xs uppercase tracking-[2px]">Aktivitas Chat</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 gap-4">
                            <div class="bg-slate-50 rounded-3xl p-6 border border-slate-100 group/item hover:bg-white hover:shadow-xl hover:shadow-indigo-600/5 transition-all">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Total Siswa Terhubung</p>
                                <div class="flex items-baseline gap-2">
                                    <span class="text-3xl font-black text-slate-900"><?= count($conversations) ?></span>
                                    <span class="text-xs font-bold text-slate-400 italic">Percakapan</span>
                                </div>
                            </div>
                            
                            <?php $totalUnread = array_sum(array_column($conversations, 'unread_count')); ?>
                            <div class="bg-rose-50 rounded-3xl p-6 border border-rose-100 group/item hover:bg-rose-600 hover:text-white transition-all">
                                <p class="text-[10px] font-black text-rose-400 group-hover/item:text-rose-100 uppercase tracking-widest mb-2">Pesan Belum Terjawab</p>
                                <div class="flex items-baseline gap-2">
                                    <span class="text-3xl font-black <?= $totalUnread > 0 ? 'text-rose-600' : 'text-emerald-600' ?> group-hover/item:text-white"><?= $totalUnread ?></span>
                                    <span class="text-xs font-bold text-rose-400 group-hover/item:text-rose-100 italic">Butuh Tindakan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ethics/Motivation -->
                <div class="bg-gradient-to-br from-indigo-800 to-indigo-950 rounded-[32px] shadow-xl p-8 text-white relative overflow-hidden group">
                    <div class="absolute bottom-0 right-0 opacity-10 translate-y-8 translate-x-8">
                        <i class="fas fa-quote-right text-9xl"></i>
                    </div>
                    <div class="relative z-10">
                        <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-heart text-indigo-300"></i>
                        </div>
                        <h3 class="font-black text-xs uppercase tracking-[3px] text-indigo-300 mb-4 italic">Etika Profesional</h3>
                        <p class="text-base font-medium leading-relaxed text-indigo-50/80">
                            "Menjaga kerahasiaan konseli adalah amanah terbesar. Gunakan data ini secara bijak untuk kebaikan siswa."
                        </p>
                    </div>
                </div>

                <!-- Activity Log -->
                <div class="bg-white rounded-[32px] shadow-sm border border-slate-200 overflow-hidden flex flex-col">
                    <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-[10px] font-black text-slate-900 uppercase tracking-[2px]">Log Keamanan</h3>
                        <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                    </div>
                    <div class="divide-y divide-slate-50 max-h-[300px] overflow-y-auto custom-scrollbar">
                        <?php if(empty($logs)): ?>
                            <div class="p-10 text-center text-slate-400 text-xs italic">Aman & Terkendali.</div>
                        <?php else: ?>
                            <?php foreach($logs as $log): ?>
                                <div class="p-5 hover:bg-slate-50 transition-colors">
                                    <p class="text-xs text-slate-700 font-bold mb-1.5 leading-snug"><?= esc($log['activity']) ?></p>
                                    <div class="flex items-center gap-3 text-[9px] font-black text-slate-400 uppercase tracking-widest">
                                        <span class="flex items-center gap-1"><i class="far fa-clock"></i> <?= date('d M, H:i', strtotime($log['created_at'])) ?></span>
                                        <span class="px-2 py-0.5 bg-slate-100 rounded-md"><?= esc($log['ip_address']) ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Monitoring & Actions -->
            <div class="lg:col-span-8 flex flex-col gap-8">
                
                <!-- Jadwal Baru & Pembatalan Notifier -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Pending Requests -->
                    <div class="bg-white rounded-[32px] shadow-sm border border-slate-200 overflow-hidden flex flex-col">
                        <div class="p-8 border-b border-slate-100 bg-emerald-50/30 flex justify-between items-center">
                            <div>
                                <h2 class="text-base font-black text-slate-900 tracking-tight">Request Baru</h2>
                                <p class="text-[10px] text-emerald-600 font-black uppercase tracking-widest mt-0.5">Pertemuan Siswa</p>
                            </div>
                            <a href="/guru/jadwal" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-emerald-100 text-emerald-600 hover:bg-emerald-600 hover:text-white shadow-sm transition-all">
                                <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                        <div class="divide-y divide-slate-50 flex-1">
                            <?php if(empty($jadwal_pending)): ?>
                                <div class="p-12 text-center text-slate-400 italic">
                                    <i class="fas fa-check-circle text-4xl mb-4 block opacity-10"></i>
                                    <p class="text-xs font-bold">Semua beres!</p>
                                </div>
                            <?php else: ?>
                                <?php foreach($jadwal_pending as $j): ?>
                                    <div class="p-6 hover:bg-emerald-50/20 transition-all flex items-center justify-between group">
                                        <div class="flex items-center gap-4 min-w-0">
                                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($j['nama_lengkap']) ?>&background=10b981&color=fff&bold=true" class="w-10 h-10 rounded-xl shadow-sm">
                                            <div class="min-w-0">
                                                <h4 class="font-bold text-slate-800 text-sm truncate"><?= esc($j['nama_lengkap']) ?></h4>
                                                <p class="text-[10px] font-black text-indigo-500 uppercase tracking-widest mb-1"><?= esc($j['kelas']) ?></p>
                                                <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400">
                                                    <span class="bg-white border border-slate-100 px-1.5 py-0.5 rounded italic">"<?= esc($j['topik']) ?>"</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Cancellation Alerts (Crucial) -->
                    <div class="bg-white rounded-[32px] shadow-sm border border-slate-200 overflow-hidden flex flex-col">
                        <div class="p-8 border-b border-slate-100 bg-rose-50/50 flex justify-between items-center">
                            <div>
                                <h2 class="text-base font-black text-slate-900 tracking-tight">Pembatalan</h2>
                                <p class="text-[10px] text-rose-600 font-black uppercase tracking-widest mt-0.5">Siswa Membatalkan</p>
                            </div>
                            <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-rose-600 text-white shadow-lg shadow-rose-600/30">
                                <i class="fas fa-bell text-xs"></i>
                            </div>
                        </div>
                        <div class="divide-y divide-slate-50 flex-1">
                            <?php if(empty($jadwal_batal)): ?>
                                <div class="p-12 text-center text-slate-400 italic">
                                    <p class="text-[10px] font-black uppercase tracking-[2px] opacity-40 italic">Tidak ada pembatalan.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach(array_slice($jadwal_batal, 0, 3) as $b): ?>
                                    <div class="p-6 bg-rose-50/20 hover:bg-rose-50 transition-all">
                                        <div class="flex items-start gap-4">
                                            <div class="w-10 h-10 bg-rose-100 text-rose-600 rounded-xl flex items-center justify-center flex-shrink-0 animate-pulse">
                                                <i class="fas fa-calendar-xmark text-sm"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-slate-800 text-sm"><?= esc($b['nama_lengkap']) ?></h4>
                                                <p class="text-[10px] text-rose-600 font-bold italic mt-0.5 leading-snug">"<?= esc($b['alasan_batal'] ?: 'Siswa membatalkan tanpa alasan.') ?>"</p>
                                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-2"><?= date('d M - H:i', strtotime($b['tanggal'] . ' ' . $b['jam'])) ?> WIB</p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Recent Conversations -->
                <div class="bg-white rounded-[32px] shadow-sm border border-slate-200 overflow-hidden flex flex-col h-[600px]">
                    <div class="p-8 border-b border-slate-100 bg-slate-50/30 flex justify-between items-center sticky top-0 z-10">
                        <div>
                            <h2 class="text-xl font-black text-slate-900 tracking-tight">Percakapan Konseling</h2>
                            <p class="text-xs text-slate-500 font-medium mt-1">Interaksi terakhir dengan siswa binaan Anda.</p>
                        </div>
                        <div class="relative hidden md:block">
                            <input type="text" placeholder="Cari Siswa..." class="pl-12 pr-6 py-3 bg-white border border-slate-200 rounded-[20px] text-sm focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 w-64 transition-all shadow-sm">
                            <i class="fas fa-search absolute left-5 top-3.5 text-slate-400 text-xs"></i>
                        </div>
                    </div>
                    
                    <div class="overflow-y-auto flex-1 p-4 space-y-8 custom-scrollbar">
                        <?php if(empty($conversations)): ?>
                            <div class="h-full flex flex-col items-center justify-center text-center p-10">
                                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mb-6">
                                    <i class="far fa-comments text-4xl text-slate-200"></i>
                                </div>
                                <h3 class="text-lg font-bold text-slate-700">Mulai Percakapan</h3>
                                <p class="text-sm text-slate-400 max-w-xs mx-auto mt-2">Belum ada aktivitas chat. Siswa yang membutuhkan bimbingan akan muncul di sini.</p>
                            </div>
                        <?php else: ?>
                            <?php 
                            $catConfig = [
                                'Pribadi' => ['icon' => 'fa-user', 'color' => 'blue'],
                                'Sosial' => ['icon' => 'fa-users', 'color' => 'emerald'],
                                'Belajar' => ['icon' => 'fa-brain', 'color' => 'purple'],
                                'Karir' => ['icon' => 'fa-briefcase', 'color' => 'amber'],
                                'Keluarga' => ['icon' => 'fa-home', 'color' => 'rose'],
                                'Lainnya' => ['icon' => 'fa-ellipsis-h', 'color' => 'slate']
                            ];
                            ?>

                            <?php foreach($grouped_conversations as $category => $items): 
                                $cfg = $catConfig[$category] ?? $catConfig['Lainnya'];
                            ?>
                                <div class="space-y-4">
                                    <!-- Category Header -->
                                    <div class="flex items-center gap-3 px-4 pt-2">
                                        <div class="w-8 h-8 rounded-lg bg-<?= $cfg['color'] ?>-50 text-<?= $cfg['color'] ?>-600 flex items-center justify-center text-xs shadow-sm">
                                            <i class="fas <?= $cfg['icon'] ?>"></i>
                                        </div>
                                        <h3 class="font-black text-[11px] uppercase tracking-[3px] text-<?= $cfg['color'] ?>-600"><?= esc($category) ?> <span class="ml-1 opacity-40">(<?= count($items) ?>)</span></h3>
                                        <div class="flex-1 h-[1px] bg-<?= $cfg['color'] ?>-100"></div>
                                    </div>

                                    <div class="space-y-3">
                                        <?php foreach($items as $conv): ?>
                                            <a href="/guru/chat/<?= $conv['student_id'] ?>" class="group flex items-center p-5 rounded-[28px] bg-white border border-slate-50 hover:border-<?= $cfg['color'] ?>-100 hover:bg-<?= $cfg['color'] ?>-50/20 hover:shadow-xl hover:shadow-<?= $cfg['color'] ?>-600/5 transition-all duration-300">
                                                <div class="relative flex-shrink-0 mr-5">
                                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($conv['student_name']) ?>&background=<?= ($cfg['color'] == 'blue' ? '2563eb' : ($cfg['color'] == 'emerald' ? '10b981' : ($cfg['color'] == 'purple' ? '9333ea' : ($cfg['color'] == 'amber' ? 'd97706' : ($cfg['color'] == 'rose' ? 'e11d48' : '475569'))))) ?>&color=fff&bold=true" class="w-14 h-14 rounded-[22px] shadow-md ring-4 ring-white group-hover:ring-<?= $cfg['color'] ?>-100 group-hover:rotate-3 transition-all">
                                                    <?php if($conv['unread_count'] > 0): ?>
                                                        <span class="absolute -top-2 -right-2 w-7 h-7 bg-rose-600 text-white text-[11px] flex items-center justify-center rounded-xl border-4 border-white font-black shadow-lg animate-bounce">
                                                            <?= $conv['unread_count'] ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex justify-between items-baseline mb-1">
                                                        <h3 class="text-base font-black text-slate-900 truncate group-hover:text-<?= $cfg['color'] ?>-700 transition-colors"><?= esc($conv['student_name']) ?></h3>
                                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest whitespace-nowrap ml-3"><?= date('d M, H:i', strtotime($conv['time'])) ?></span>
                                                    </div>
                                                    <div class="flex items-center gap-2 mb-2">
                                                        <span class="text-[9px] font-black text-<?= $cfg['color'] ?>-500 uppercase tracking-wider bg-<?= $cfg['color'] ?>-50 px-2 py-0.5 rounded-lg border border-<?= $cfg['color'] ?>-100"><?= esc($conv['student_kelas']) ?></span>
                                                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-wider bg-slate-100 px-2 py-0.5 rounded-lg"><?= esc($conv['student_jurusan']) ?></span>
                                                    </div>
                                                    <p class="text-sm text-slate-500 truncate pr-6 <?= $conv['unread_count'] > 0 ? 'font-bold text-slate-900 group-hover:text-'. $cfg['color'] .'-900' : 'group-hover:text-slate-700' ?> transition-colors">
                                                        <?= $conv['unread_count'] > 0 ? '<i class="fas fa-circle text-[6px] text-rose-500 mr-2 align-middle"></i>' : '' ?>
                                                        <?= esc($conv['last_message']) ?>
                                                    </p>
                                                </div>
                                                <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-slate-100 text-slate-300 group-hover:bg-<?= $cfg['color'] ?>-600 group-hover:text-white group-hover:border-<?= $cfg['color'] ?>-600 transition-all shadow-sm">
                                                    <i class="fas fa-chevron-right text-xs"></i>
                                                </div>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation for Mobile (Guru) -->
    <?= view('components/guru_bottom_nav') ?>

</body>
</html>