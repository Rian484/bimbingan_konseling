<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Guru BK - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-700 pb-24 md:pb-0">

    <!-- Premium Navbar -->
    <nav class="bg-white/80 backdrop-blur-xl border-b border-slate-200 fixed w-full z-50 top-0 left-0 transition-all shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex justify-between items-center">
            <div class="flex items-center gap-3 sm:gap-4">
                <a href="/guru/dashboard" class="w-9 h-9 sm:w-11 sm:h-11 bg-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-indigo-600/20 hover:scale-105 transition-transform">
                    <i class="fas fa-arrow-left text-base sm:text-lg"></i>
                </a>
                <div>
                    <span class="font-extrabold text-base sm:text-xl text-slate-900 tracking-tight block leading-none">Profil <span class="text-indigo-600">Saya</span></span>
                    <span class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1 block">Guru BK Portal</span>
                </div>
            </div>
            
            <div class="flex items-center gap-2 sm:gap-4">
                <a href="/guru/logout" class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center rounded-xl bg-rose-50 text-rose-500 hover:bg-rose-600 hover:text-white transition-all shadow-sm" title="Keluar">
                    <i class="fas fa-power-off text-sm"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-16">
        
        <!-- Profile Header Card -->
        <div class="bg-white rounded-[48px] shadow-2xl shadow-indigo-600/5 border border-slate-100 overflow-hidden mb-10 animate-in fade-in slide-in-from-bottom-5 duration-700">
            <div class="h-40 bg-gradient-to-br from-indigo-600 via-indigo-700 to-indigo-900 relative">
                <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
                <div class="absolute -bottom-16 left-1/2 -translate-x-1/2 md:left-16 md:translate-x-0 p-2 bg-white rounded-[40px] shadow-xl">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($guru['nama']) ?>&background=4f46e5&color=fff&size=150&bold=true" 
                         alt="Avatar" class="w-28 h-28 md:w-32 md:h-32 rounded-[32px] object-cover">
                </div>
            </div>
            
            <div class="pt-20 pb-12 px-8 md:px-16 text-center md:text-left flex flex-col md:flex-row md:items-end justify-between gap-8">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-2"><?= esc($guru['nama']) ?></h1>
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-3">
                        <span class="px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest border border-indigo-100">Konselor Utama</span>
                        <span class="px-4 py-1.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest italic">ID: #<?= $guru['id'] ?></span>
                    </div>
                </div>
                
                <div class="flex items-center justify-center gap-10 border-t md:border-t-0 md:border-l border-slate-100 pt-8 md:pt-0 md:pl-10">
                    <div class="text-center">
                        <p class="text-2xl font-black text-slate-900"><?= number_format($total_chats) ?></p>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Total Chat</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-black text-slate-900"><?= number_format($total_jadwal) ?></p>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Jadwal Sesi</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
            
            <!-- Account Details -->
            <div class="md:col-span-12">
                <div class="bg-white rounded-[40px] shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-8 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-black text-slate-900 uppercase tracking-[3px] italic">Detail Akun & Tanggung Jawab</h3>
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i class="fas fa-address-card text-xs"></i>
                        </div>
                    </div>
                    
                    <div class="p-8 md:p-12">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                            <div class="space-y-2 group">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 group-hover:text-indigo-500 transition-colors">Username Login</label>
                                <div class="px-7 py-5 bg-slate-50 rounded-2xl border border-slate-100 text-sm font-bold text-slate-800 tracking-tight">
                                    <?= esc($guru['username']) ?>
                                </div>
                            </div>

                            <div class="space-y-2 group">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 group-hover:text-indigo-500 transition-colors">Kelas Binaan</label>
                                <div class="flex flex-wrap gap-2">
                                    <?php 
                                        $kelasArr = !empty($guru['kelas_binaan']) ? explode(',', $guru['kelas_binaan']) : []; 
                                        if(empty($kelasArr)):
                                    ?>
                                        <div class="px-7 py-5 bg-slate-50 rounded-2xl border border-slate-100 text-sm font-bold text-slate-400 italic w-full">
                                            Belum ada kelas binaan yang ditugaskan.
                                        </div>
                                    <?php else: ?>
                                        <?php foreach($kelasArr as $k): ?>
                                            <span class="px-5 py-3 bg-indigo-50 text-indigo-700 rounded-xl border border-indigo-100 font-black text-xs uppercase tracking-wider"><?= esc($k) ?></span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="space-y-2 md:col-span-2 group">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 group-hover:text-indigo-500 transition-colors">Peran Sistem</label>
                                <div class="px-7 py-5 bg-emerald-50 rounded-2xl border border-emerald-100 text-sm font-bold text-emerald-800 tracking-tight flex items-center gap-3">
                                    <i class="fas fa-check-circle text-emerald-500"></i>
                                    Sebagai Konselor Utama, Anda memiliki akses penuh ke manajemen jadwal dan ruang chat siswa binaan Anda.
                                </div>
                            </div>
                        </div>

                        <div class="mt-12 p-8 bg-slate-900 rounded-[32px] text-white relative overflow-hidden group">
                            <div class="absolute -bottom-8 -right-8 w-40 h-40 bg-white/5 rounded-full blur-3xl group-hover:bg-white/10 transition-colors duration-700"></div>
                            <div class="relative z-10 flex flex-col md:flex-row items-center gap-6">
                                <div class="w-16 h-16 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-amber-300 shadow-inner">
                                    <i class="fas fa-lock text-2xl"></i>
                                </div>
                                <div class="text-center md:text-left flex-1">
                                    <h4 class="text-sm font-black uppercase tracking-widest mb-1 italic">Keamanan Akun</h4>
                                    <p class="text-xs text-slate-400 font-medium">Informasi akun ini telah dikunci untuk keamanan data konselor. Untuk melakukan perubahan data atau lupa kata sandi, silakan hubungi <span class="text-white font-bold decoration-indigo-500 underline underline-offset-4 cursor-help">Tim IT / Administrator Utama</span>.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
        <p class="text-center mt-16 text-[10px] font-black text-slate-300 uppercase tracking-[0.4em]">&copy; <?= date('Y') ?> E-BK Digital &bull; Konselor Profile System</p>
    </div>

    <!-- Bottom Navigation for Mobile (Guru) -->
    <?= view('components/guru_bottom_nav') ?>

</body>
</html>
