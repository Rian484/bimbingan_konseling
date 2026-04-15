<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kotak Masalah - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.7s ease-out forwards;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        
        .pattern-waves {
            background-color: transparent;
            background-image: radial-gradient(at 0% 0%, hsla(243,75%,58%,1) 0, transparent 50%), radial-gradient(at 50% 0%, hsla(265,75%,58%,1) 0, transparent 50%), radial-gradient(at 100% 0%, hsla(243,75%,58%,1) 0, transparent 50%);
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#1E293B]">

    <!-- Navbar -->
    <?= view('components/navbar', ['transparent' => false]) ?>

    <!-- Main Content wrapper -->
    <main class="pt-20 pb-32">
        
        <!-- Hero Section -->
        <div class="relative pattern-waves py-20 overflow-hidden">
            <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-[2px]"></div>
            
            <div class="container mx-auto px-6 relative z-10">
                <nav class="flex mb-6 animate-fade-in-up" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-2 text-white/50 text-[10px] font-black uppercase tracking-[0.2em]">
                        <li><a href="/" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><i class="fas fa-chevron-right text-[8px] mx-1"></i></li>
                        <li class="text-white">Kotak Masalah</li>
                    </ol>
                </nav>
                
                <div class="max-w-2xl animate-fade-in-up">
                    <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 leading-tight">Balasan <span class="text-indigo-300">Admin</span></h1>
                    <p class="text-indigo-100/80 font-medium">Temukan jawaban atas pesan dan kendala yang telah Anda sampaikan kepada kami.</p>
                </div>
            </div>
        </div>

        <!-- List Section -->
        <div class="container mx-auto px-6 -mt-10 relative z-20">
            
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.3em] flex items-center gap-2">
                    <i class="fas fa-stream text-indigo-500"></i> Aktifitas Pesan
                </h2>
                <span class="text-[10px] font-bold bg-white/80 border border-white text-slate-500 py-1.5 px-4 rounded-2xl shadow-sm">Total: <?= count($replies) ?> Pesan</span>
            </div>

            <?php if(empty($replies)): ?>
                <div class="glass-card rounded-[48px] p-20 text-center animate-fade-in-up">
                    <div class="w-24 h-24 bg-slate-50 rounded-[32px] flex items-center justify-center text-slate-200 mx-auto mb-8">
                        <i class="fas fa-envelope-open-text text-5xl"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 mb-3 uppercase tracking-tight">Belum Ada Balasan</h3>
                    <p class="text-slate-500 max-w-sm mx-auto mb-10 text-sm leading-relaxed">Pesan Anda mungkin sedang dikaji oleh Admin kami. Mohon cek kembali secara berkala ya!</p>
                    <a href="/contact" class="inline-flex items-center gap-3 bg-indigo-600 text-white px-10 py-5 rounded-[24px] font-black text-xs uppercase tracking-widest shadow-2xl shadow-indigo-600/30 hover:scale-105 transition-transform">
                        Kirim Pesan Baru <i class="fas fa-paper-plane"></i>
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 gap-8">
                    <?php foreach($replies as $index => $reply): ?>
                        <div class="glass-card rounded-[40px] overflow-hidden shadow-sm border border-white hover:shadow-2xl hover:shadow-indigo-600/5 transition-all duration-500 animate-fade-in-up" style="animation-delay: <?= 0.1 * ($index + 1) ?>s">
                            <div class="p-8 md:p-10">
                                <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
                                    <div class="flex gap-5">
                                        <div class="w-16 h-16 rounded-[22px] bg-slate-50 text-slate-600 flex items-center justify-center border border-white shadow-sm">
                                            <i class="fas fa-comments text-2xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-black text-slate-800 mb-1 leading-tight"><?= esc($reply['subject']) ?></h3>
                                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]"><?= date('d M Y • H:i', strtotime($reply['created_at'])) ?> WIB</p>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center px-4 py-2 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-600 text-[10px] font-black uppercase tracking-widest shadow-sm">
                                        <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse mr-2 shadow-[0_0_8px_rgba(79,70,229,0.5)]"></span>
                                        Dibalas Admin
                                    </span>
                                </div>
                                
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
                                    <!-- Student Side -->
                                    <div class="bg-slate-50/50 p-6 rounded-[32px] border border-slate-100 flex flex-col">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                                            <i class="fas fa-user-circle"></i> Pesan Anda
                                        </p>
                                        <p class="text-sm text-slate-600 italic leading-relaxed flex-grow">"<?= esc($reply['message']) ?>"</p>
                                    </div>

                                    <!-- Admin Side -->
                                    <div class="bg-indigo-600 p-8 rounded-[36px] shadow-xl shadow-indigo-600/20 flex flex-col relative overflow-hidden group">
                                        <div class="absolute -right-8 -bottom-8 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform"></div>
                                        
                                        <p class="text-[9px] font-black text-indigo-200 uppercase tracking-[0.3em] mb-4 flex items-center gap-2 relative z-10">
                                            <i class="fas fa-shield-alt"></i> Respon Admin
                                        </p>
                                        <p class="text-sm text-white font-bold leading-relaxed mb-6 flex-grow relative z-10 line-clamp-3">
                                            <?= esc($reply['reply_message']) ?>
                                        </p>
                                        
                                        <div class="flex justify-between items-center relative z-10 mt-auto">
                                            <p class="text-[10px] font-medium text-indigo-300"><?= date('d/m/y H:i', strtotime($reply['replied_at'])) ?></p>
                                            <a href="/contact/detail/<?= $reply['id'] ?>" class="bg-white text-indigo-600 px-5 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest hover:scale-105 transition-transform shadow-lg">
                                                Lihat Detail <i class="fas fa-external-link-alt ml-1.5"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer Area -->
    <footer class="bg-white border-t border-slate-100 py-12 mb-16">
        <div class="container mx-auto px-6 text-center">
            <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em]">&copy; <?= date('Y') ?> E-BK Digital. Komunikasi Aman & Terpercaya.</p>
        </div>
    </footer>

    <!-- Bottom Navigation for Mobile -->
    <?= view('components/bottom_nav') ?>

</body>
</html>