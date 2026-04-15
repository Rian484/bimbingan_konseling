<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Siswa Login - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body class="bg-[#0f172a] min-h-screen flex items-center justify-center p-4 overflow-hidden relative">
    
    <!-- Animated Background Elements -->
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-600/20 rounded-full blur-[120px] animate-pulse"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-blue-600/20 rounded-full blur-[120px] animate-pulse" style="animation-delay: 2s;"></div>

    <div class="w-full max-w-[1100px] grid md:grid-cols-2 bg-slate-900/50 rounded-[40px] border border-slate-800 shadow-2xl overflow-hidden relative z-10">
        
        <!-- Left Side: Interactive Branding -->
        <div class="hidden md:flex flex-col justify-between p-16 bg-gradient-to-br from-indigo-600 to-blue-700 relative overflow-hidden">
            <!-- Decorative Pattern -->
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>
            
            <div class="relative z-10">
                <div class="flex items-center gap-4 mb-12">
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-indigo-600 shadow-xl">
                        <i class="fas fa-graduation-cap text-xl"></i>
                    </div>
                    <span class="text-2xl font-black text-white tracking-tight leading-none uppercase tracking-[2px]">E-BK <br>Digital</span>
                </div>

                <div class="animate-float inline-block">
                    <h2 class="text-5xl font-black text-white leading-tight mb-6">Ceritakan <br>Segalanya.</h2>
                    <p class="text-indigo-100 text-lg font-medium max-w-md opacity-80 leading-relaxed">
                        Platform bimbingan konseling digital yang aman, nyaman, dan selalu ada untuk mendenngarkan setiap langkah perjalananmu.
                    </p>
                </div>
            </div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 text-white/60 text-sm font-bold">
                    <div class="w-2 h-2 bg-emerald-400 rounded-full animate-ping"></div>
                    Sistem Aktif & Terenkripsi
                </div>
            </div>
        </div>

        <!-- Right Side: Login Logic -->
        <div class="p-8 md:p-20 flex flex-col justify-center">
            <div class="mb-10 text-center md:text-left">
                <p class="text-indigo-400 font-black text-xs uppercase tracking-[4px] mb-3">Portal Siswa</p>
                <h3 class="text-4xl font-black text-white tracking-tight mb-2">Pintu Menuju Solusi.</h3>
                <p class="text-slate-400 font-medium">Gunakan NISN untuk mulai berkonsultasi secara privat.</p>
            </div>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 p-5 rounded-3xl mb-8 flex items-center gap-4 animate-shake">
                    <div class="w-10 h-10 bg-rose-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-circle-exclamation text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs font-black uppercase tracking-wider">Akses Ditolak</p>
                        <p class="text-sm font-bold opacity-80 leading-none mt-1"><?= session()->getFlashdata('error') ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <form action="/login/auth" method="post" class="space-y-6">
                <div class="group">
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-[2px] mb-3 ml-1 group-focus-within:text-indigo-400 transition-colors">Nomor NISN</label>
                    <div class="relative">
                        <input type="text" name="nisn" required 
                            class="w-full bg-slate-800/50 border border-slate-700/50 text-white rounded-2xl px-6 py-5 focus:outline-none focus:ring-4 focus:ring-indigo-600/20 focus:border-indigo-600 transition-all font-bold placeholder:text-slate-600"
                            placeholder="Contoh: 0012345678">
                        <i class="fas fa-id-card absolute right-6 top-1/2 -translate-y-1/2 text-slate-600 group-focus-within:text-indigo-500 transition-colors"></i>
                    </div>
                </div>

                <div class="group">
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-[2px] mb-3 ml-1 group-focus-within:text-indigo-400 transition-colors">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password" required 
                            class="w-full bg-slate-800/50 border border-slate-700/50 text-white rounded-2xl px-6 py-5 focus:outline-none focus:ring-4 focus:ring-indigo-600/20 focus:border-indigo-600 transition-all font-bold placeholder:text-slate-600"
                            placeholder="••••••••">
                        <i class="fas fa-lock-keyhole absolute right-6 top-1/2 -translate-y-1/2 text-slate-600 group-focus-within:text-indigo-500 transition-colors"></i>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" 
                        class="w-full bg-indigo-600 hover:bg-white text-white hover:text-indigo-900 font-black py-5 rounded-2xl shadow-xl shadow-indigo-600/20 transition-all duration-300 transform active:scale-[0.98] flex items-center justify-center gap-3">
                        Masuk Ke Portal <i class="fas fa-arrow-right text-sm"></i>
                    </button>
                    
                    <p class="text-center text-slate-500 text-sm mt-10">
                        Lupa kata sandi? <br>
                        <span class="text-indigo-400 font-bold italic">Hubungi Guru BK di sekolah Bapak/Ibu.</span>
                    </p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>