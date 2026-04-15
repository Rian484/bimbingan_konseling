<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesan - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        
        .bubble-student::before {
            content: '';
            position: absolute;
            top: 20px;
            left: -8px;
            width: 16px;
            height: 16px;
            background: #fff;
            transform: rotate(45deg);
            border-left: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }

        .bubble-admin::before {
            content: '';
            position: absolute;
            top: 20px;
            right: -8px;
            width: 16px;
            height: 16px;
            background: #4f46e5;
            transform: rotate(45deg);
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#1E293B]">

    <!-- Navbar -->
    <?= view('components/navbar', ['transparent' => false]) ?>

    <main class="pt-28 pb-32">
        <div class="container mx-auto px-6 max-w-4xl">
            
            <!-- Dynamic Page Header -->
            <div class="flex items-center justify-between mb-10 animate-fade-in-up">
                <div>
                    <nav class="flex mb-2" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-2 text-slate-400 text-[10px] font-black uppercase tracking-widest">
                            <li><a href="/profil/balasan-admin" class="hover:text-indigo-600 transition-colors">Kotak Masalah</a></li>
                            <li><i class="fas fa-chevron-right text-[8px] mx-1"></i></li>
                            <li class="text-slate-600">Detail Pesan</li>
                        </ol>
                    </nav>
                    <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Informasi Komunikasi</h1>
                </div>
                <a href="/profil/balasan-admin" class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-slate-100 flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:border-indigo-100 transition-all">
                    <i class="fas fa-arrow-left"></i>
                </a>
            </div>

            <!-- Subject Banner -->
            <div class="glass-card p-6 rounded-[32px] border-l-8 border-l-indigo-600 mb-12 shadow-sm animate-fade-in-up" style="animation-delay: 0.1s">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Subjek Pesan</p>
                <h2 class="text-xl font-black text-slate-800 italic"><?= esc($p['subject']) ?></h2>
            </div>

            <!-- Conversations Flow -->
            <div class="space-y-12">
                
                <!-- Student Card -->
                <div class="relative flex flex-col items-start animate-fade-in-up" style="animation-delay: 0.2s">
                    <div class="flex items-center gap-3 mb-3 ml-2">
                        <div class="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 text-xs">
                            <i class="fas fa-user"></i>
                        </div>
                        <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Anda</span>
                        <span class="text-[9px] font-bold text-slate-300"><?= date('d F Y, H:i', strtotime($p['created_at'])) ?></span>
                    </div>
                    
                    <div class="glass-card p-8 rounded-[36px] rounded-tl-none relative w-full lg:max-w-[85%] shadow-sm bubble-student">
                        <p class="text-slate-600 text-sm italic leading-relaxed font-medium">
                            "<?= esc($p['message']) ?>"
                        </p>
                    </div>
                </div>

                <!-- Divider -->
                <div class="flex items-center justify-center py-4 animate-fade-in-up" style="animation-delay: 0.3s">
                    <div class="h-[1px] flex-grow bg-slate-100"></div>
                    <div class="mx-6 text-[10px] font-black text-slate-300 uppercase tracking-[0.4em]">Respon</div>
                    <div class="h-[1px] flex-grow bg-slate-100"></div>
                </div>

                <!-- Admin Card -->
                <?php if($p['reply_message']): ?>
                    <div class="relative flex flex-col items-end animate-fade-in-up" style="animation-delay: 0.4s">
                        <div class="flex items-center gap-3 mb-3 mr-2">
                            <span class="text-[9px] font-bold text-slate-300"><?= date('d F Y, H:i', strtotime($p['replied_at'])) ?></span>
                            <span class="text-[10px] font-black text-indigo-500 uppercase tracking-widest">Admin E-BK Digital</span>
                            <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center text-white text-xs shadow-lg shadow-indigo-600/20">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                        </div>
                        
                        <div class="bg-indigo-600 p-8 md:p-10 rounded-[40px] rounded-tr-none relative w-full lg:max-w-[85%] shadow-2xl shadow-indigo-600/20 bubble-admin text-white">
                            <div class="absolute top-4 right-6 text-white/5 opacity-50 scale-150">
                                <i class="fas fa-quote-right text-6xl"></i>
                            </div>
                            <div class="relative z-10">
                                <p class="text-[15px] font-bold leading-relaxed mb-6">
                                    <?= nl2br(esc($p['reply_message'])) ?>
                                </p>
                                <div class="flex items-center gap-2 pt-6 border-t border-white/10">
                                    <i class="fas fa-check-circle text-indigo-300 text-xs"></i>
                                    <p class="text-[10px] font-bold text-indigo-200 uppercase tracking-widest">Pesan ini telah terverifikasi oleh Sistem Konseling</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center p-16 animate-fade-in-up" style="animation-delay: 0.4s">
                        <div class="w-20 h-20 bg-slate-50 rounded-[28px] border-2 border-dashed border-slate-200 flex items-center justify-center text-slate-300 mx-auto mb-6">
                            <i class="fas fa-hourglass-half text-3xl animate-spin-slow"></i>
                        </div>
                        <p class="text-slate-400 font-bold text-sm tracking-tight">Menunggu balasan dari admin...</p>
                        <p class="text-slate-300 text-[10px] font-medium mt-2">Mohon bersabar, kami akan segera merespon pesan Anda.</p>
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </main>

    <!-- Footer Area -->
    <footer class="bg-white border-t border-slate-100 py-10 mb-16">
        <div class="container mx-auto px-6 text-center">
            <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em]">&copy; <?= date('Y') ?> E-BK Digital. Komunikasi Aman & Terverifikasi.</p>
        </div>
    </footer>

    <!-- Bottom Navigation for Mobile -->
    <?= view('components/bottom_nav') ?>

    <style>
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spin-slow 8s linear infinite;
        }
    </style>

</body>
</html>