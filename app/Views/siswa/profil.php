<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #F8FAFC;
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .hero-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
        }

        .modal-active { overflow: hidden; }
        .modal-container { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }

        /* Custom scrollbar for better aesthetics */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="text-[#1E293B]">

    <!-- Navbar -->
    <?= view('components/navbar', ['transparent' => false]) ?>

    <!-- Main Content -->
    <main class="min-h-screen pb-32">
        
        <!-- Refined Hero Section -->
        <div class="hero-gradient h-[280px] w-full relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-5"></div>
            <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-b from-transparent to-[#F8FAFC]"></div>
            
            <!-- Animated Background Blobs -->
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-indigo-600 rounded-full blur-[120px] opacity-20"></div>
            <div class="absolute top-12 right-12 w-64 h-64 bg-purple-600 rounded-full blur-[100px] opacity-10"></div>
        </div>

        <!-- Unified Profile Dashboard -->
        <div class="container mx-auto px-6 -mt-40 relative z-20 max-w-5xl">
            
            <!-- Main Unified Card -->
            <div class="glass-card rounded-[48px] shadow-2xl shadow-slate-200/50 overflow-hidden animate-fade-in">
                
                <!-- 1. Header Section: Profile Identity -->
                <div class="p-12 md:p-16 text-center border-b border-white/50 bg-gradient-to-b from-white/40 to-transparent">
                    <div class="relative inline-block mb-8">
                        <div class="absolute inset-0 bg-indigo-500 rounded-full blur-2xl opacity-20 scale-125 animate-pulse"></div>
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['nama_lengkap']) ?>&background=4f46e5&size=200&bold=true&color=fff" 
                             alt="Avatar" class="w-28 h-28 md:w-36 md:h-36 rounded-full object-cover border-4 border-white shadow-xl relative z-10 transition-transform hover:scale-105 duration-500">
                        <div class="absolute bottom-1 right-1 w-7 h-7 bg-emerald-500 border-4 border-white rounded-full z-20 shadow-md"></div>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-black text-slate-900 mb-3 tracking-tight"><?= esc($user['nama_lengkap']) ?></h1>
                    
                    <div class="flex flex-wrap items-center justify-center gap-2 mb-10">
                        <span class="px-4 py-1.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-[0.2em]">NISN: <?= esc($user['nisn']) ?></span>
                        <span class="px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-[0.2em] border border-indigo-100/50">Siswa Aktif</span>
                    </div>

                </div>

                <!-- 2. Dashboard Content: Grid Section -->
                <div class="grid grid-cols-1 md:grid-cols-2">
                    
                    <!-- Left Column: Activity Stats -->
                    <div class="p-12 md:p-16 bg-slate-50/50 border-b md:border-b-0 md:border-r border-white/50">
                        <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] mb-10">Ringkasan Aktivitas</h3>
                        
                        <div class="space-y-6">
                            <!-- Stat Item -->
                            <div class="flex items-center gap-6 group">
                                <div class="w-14 h-14 rounded-2xl bg-white shadow-sm border border-slate-100 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white group-hover:scale-110 transition-all duration-300">
                                    <i class="fas fa-calendar-check text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Jadwal Konseling</p>
                                    <p class="text-2xl font-black text-slate-800 tracking-tight"><?= number_format($stats['jadwalAktif']) ?> <span class="text-[10px] text-slate-400 font-bold ml-1 uppercase">Sesi Aktif</span></p>
                                </div>
                            </div>

                            <!-- Stat Item -->
                            <div class="flex items-center gap-6 group">
                                <div class="w-14 h-14 rounded-2xl bg-white shadow-sm border border-slate-100 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white group-hover:scale-110 transition-all duration-300">
                                    <i class="fas fa-comments text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Total Chat</p>
                                    <p class="text-2xl font-black text-slate-800 tracking-tight"><?= number_format($stats['totalChat']) ?> <span class="text-[10px] text-slate-400 font-bold ml-1 uppercase">Pesan</span></p>
                                </div>
                            </div>

                            <!-- Stat Item -->
                            <div class="flex items-center gap-6 group">
                                <div class="w-14 h-14 rounded-2xl bg-white shadow-sm border border-slate-100 text-amber-600 flex items-center justify-center group-hover:bg-amber-600 group-hover:text-white group-hover:scale-110 transition-all duration-300">
                                    <i class="fas fa-clipboard-check text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Total Riwayat</p>
                                    <p class="text-2xl font-black text-slate-800 tracking-tight"><?= number_format($stats['totalJadwal']) ?> <span class="text-[10px] text-slate-400 font-bold ml-1 uppercase">Entri</span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Secondary Links -->
                        <div class="mt-16 pt-10 border-t border-slate-200/50 space-y-3">
                            <a href="/about" class="flex items-center justify-between p-4 rounded-2xl hover:bg-white transition-all border border-transparent hover:border-slate-200 group">
                                <span class="text-xs font-bold text-slate-500 group-hover:text-slate-900 transition-colors uppercase tracking-widest">Tentang E-BK Digital</span>
                                <i class="fas fa-chevron-right text-[10px] text-slate-300 group-hover:text-indigo-600"></i>
                            </a>
                            <a href="/logout" class="flex items-center justify-between p-4 rounded-2xl hover:bg-rose-50 transition-all border border-transparent hover:border-rose-100 group">
                                <span class="text-xs font-bold text-rose-500 uppercase tracking-widest">Logout Sistem</span>
                                <i class="fas fa-power-off text-xs text-rose-300 group-hover:text-rose-600"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Right Column: Personal Details -->
                    <div class="p-12 md:p-16">
                        <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] mb-10">Detail Informasi</h3>
                        
                        <div class="grid grid-cols-1 gap-10">
                            

                            <div class="space-y-2">
                                <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2">
                                    <i class="fas fa-graduation-cap text-amber-400"></i> Kelas & Jurusan
                                </label>
                                <p class="text-sm font-bold text-slate-800 tracking-tight"><?= esc($user['kelas'] ?? '-') ?> <?= esc($user['jurusan'] ?? '-') ?></p>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2">
                                    <i class="far fa-calendar-alt text-purple-400"></i> Terdaftar Sejak
                                </label>
                                <p class="text-sm font-bold text-slate-800 tracking-tight"><?= isset($user['created_at']) ? date('d F Y', strtotime($user['created_at'])) : '-' ?></p>
                            </div>

                            <div class="space-y-2 pt-6 border-t border-slate-100">
                                <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2">
                                    <i class="fas fa-map-marker-alt text-rose-400"></i> Domisili Lengkap
                                </label>
                                <p class="text-sm font-bold text-slate-800 leading-relaxed"><?= esc($user['alamat'] ?? 'Data alamat lengkap belum diisi.') ?></p>
                            </div>

                            <!-- Locked Information Notice -->
                            <div class="mt-8 p-8 bg-slate-900 rounded-[32px] text-white relative overflow-hidden group">
                                <div class="absolute -bottom-8 -right-8 w-40 h-40 bg-white/5 rounded-full blur-3xl group-hover:bg-white/10 transition-colors duration-700"></div>
                                <div class="relative z-10 flex flex-col md:flex-row items-center gap-6">
                                    <div class="w-16 h-16 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-amber-300 shadow-inner">
                                        <i class="fas fa-lock text-2xl"></i>
                                    </div>
                                    <div class="text-center md:text-left flex-1">
                                        <h4 class="text-sm font-black uppercase tracking-widest mb-1 italic">Keamanan Data</h4>
                                        <p class="text-[10px] text-slate-400 font-medium">Informasi akun ini telah dikunci untuk keamanan data siswa. Untuk melakukan perubahan data atau pengaturan kata sandi, silakan hubungi <span class="text-white font-bold decoration-indigo-500 underline underline-offset-4">Guru BK / Administrator</span>.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            
            <p class="text-center mt-12 text-[10px] font-black text-slate-300 uppercase tracking-[0.3em]">&copy; <?= date('Y') ?> E-BK Digital &bull; Privacy Protected</p>
        </div>
    </main>

    <!-- Bottom Navigation for Mobile -->
    <?= view('components/bottom_nav') ?>

</body>
</html>