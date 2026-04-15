<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-BK Digital - Ruang Aman Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .slider-image { transition: all 1.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        .premium-shadow {
            box-shadow: 0 20px 50px rgba(79, 70, 229, 0.1);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.8s ease-out forwards; }
        .animate-slide-up { animation: slideUp 1s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .delay-300 { animation-delay: 300ms; }
        .delay-500 { animation-delay: 500ms; }
    </style>
</head>
<body class="bg-[#fcfdfe] text-slate-800 transition-colors duration-500">

    <!-- Premium Navbar -->
    <?= view('components/navbar', ['transparent' => true]) ?>

    <div class="relative">
        
        <!-- Hero Section / Slider -->
        <section class="relative w-full h-[90vh] min-h-[700px] overflow-hidden group">
            <!-- Global Overlay Gradient -->
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/60 via-transparent to-[#fcfdfe] z-10"></div>

            <!-- Slide 1 -->
            <div class="slider-image absolute inset-0 w-full h-full bg-cover bg-center scale-105 transition-transform duration-[10000ms] group-hover:scale-110" style="background-image: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');">
                <div class="absolute inset-0 bg-slate-900/40 flex items-center">
                    <div class="max-w-7xl mx-auto px-8 w-full text-white z-20">
                        <?php if(session()->get('is_student_logged_in')): ?>
                            <div class="inline-flex items-center gap-2 py-2 px-5 rounded-full bg-white/10 backdrop-blur-xl border border-white/20 text-white text-[10px] font-black uppercase tracking-[3px] mb-8 animate-fade-in shadow-xl">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                                </span> 
                                Portal Siswa Aktif
                            </div>
                            <h1 class="text-5xl md:text-7xl lg:text-8xl font-black mb-6 leading-[0.9] tracking-tighter animate-slide-up">
                                <span class="block text-white/90 text-4xl md:text-6xl mb-2 font-bold italic opacity-80">Halo,</span>
                                <span class="bg-gradient-to-r from-indigo-300 via-white to-indigo-200 bg-clip-text text-transparent italic drop-shadow-2xl">
                                    <?= explode(' ', session()->get('student_name'))[0] ?>!
                                </span>
                            </h1>
                            <p class="text-lg md:text-xl text-indigo-50/70 mb-12 max-w-xl font-medium leading-relaxed animate-fade-in delay-300">
                                Apa yang sedang kamu pikirkan hari ini? <span class="text-white font-bold italic underline decoration-indigo-500/50 underline-offset-4 decoration-2">Ruang amanmu</span> sudah siap. Ceritakan saja, kami di sini untukmu.
                            </p>
                            <div class="flex flex-wrap gap-6 animate-fade-in delay-500">
                                <a href="/konseling/chat" class="group bg-indigo-600 hover:bg-white text-white hover:text-indigo-900 px-12 py-5 rounded-[24px] font-black transition-all shadow-2xl shadow-indigo-600/40 flex items-center gap-4 active:scale-95">
                                    Mulai Cerita 
                                    <div class="w-8 h-8 bg-white/20 group-hover:bg-indigo-600/10 rounded-xl flex items-center justify-center transition-colors">
                                        <i class="fas fa-comment-dots text-sm"></i>
                                    </div>
                                </a>
                                <a href="/konseling/jadwal" class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-12 py-5 rounded-[24px] font-black hover:bg-white hover:text-indigo-900 transition-all active:scale-95 flex items-center gap-3">
                                    <i class="fas fa-calendar-alt opacity-50"></i> Jadwal Saya
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="inline-flex items-center gap-2 py-1.5 px-4 rounded-full bg-indigo-600/20 backdrop-blur-md border border-indigo-500/30 text-indigo-400 text-xs font-black uppercase tracking-[2px] mb-6">
                                <i class="fas fa-shield-heart"></i> Aman & Terenkripsi
                            </div>
                            <h1 class="text-6xl md:text-8xl font-black mb-8 leading-[1] tracking-tighter">
                                Suaramu <br><span class="text-indigo-500 italic">Penting.</span>
                            </h1>
                            <p class="text-xl text-indigo-50/80 mb-10 max-w-xl font-medium leading-relaxed">
                                Platform bimbingan konseling digital sekolah yang selalu siap mendenngarkan keluh kesahmu tanpa menghakimi.
                            </p>
                            <div class="flex flex-wrap gap-5">
                                <a href="/login" class="bg-indigo-600 hover:bg-white text-white hover:text-indigo-900 px-10 py-5 rounded-2xl font-black transition-all shadow-2xl shadow-indigo-600/30 active:scale-95">
                                    Masuk Ke Portal
                                </a>
                                <a href="#layanan" class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-10 py-5 rounded-2xl font-black hover:bg-white hover:text-indigo-900 transition-all active:scale-95">
                                    Lihat Layanan
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories / Quick Links -->
        <section class="max-w-7xl mx-auto px-8 pt-20 lg:pt-40 pb-20">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
                <div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Apa yang ingin kamu <span class="text-indigo-600 italic">bahas?</span></h2>
                    <p class="text-slate-500 font-medium mt-1">Pilih kategori masalah untuk mulai berkonsultasi secara spesifik.</p>
                </div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                <?php 
                $cats = [
                    ['Pribadi', 'fa-user', 'bg-blue-50', 'text-blue-600'],
                    ['Sosial', 'fa-users', 'bg-emerald-50', 'text-emerald-600'],
                    ['Belajar', 'fa-brain', 'bg-purple-50', 'text-purple-600'],
                    ['Karir', 'fa-briefcase', 'bg-amber-50', 'text-amber-600'],
                    ['Keluarga', 'fa-home', 'bg-rose-50', 'text-rose-600'],
                    ['Lainnya', 'fa-ellipsis-h', 'bg-slate-50', 'text-slate-600']
                ];
                foreach($cats as $cat):
                ?>
                <a href="/konseling/chat?category=<?= $cat[0] ?>&pesan=Assalamualaikum pa bu, saya ingin bercerita tentang masalah <?= $cat[0] ?> saya" 
                   class="group bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-indigo-600/5 transition-all duration-500 text-center flex flex-col items-center active:scale-95">
                    <div class="w-16 h-16 <?= $cat[2] ?> <?= $cat[3] ?> rounded-[22px] flex items-center justify-center mb-5 group-hover:scale-110 group-hover:rotate-6 transition-transform">
                        <i class="fas <?= $cat[1] ?> text-xl"></i>
                    </div>
                    <span class="font-black text-slate-700 text-sm group-hover:text-indigo-600 transition-colors"><?= $cat[0] ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Dynamic Announcement Section -->
        <?php if(!empty($pengumuman)): ?>
        <section class="bg-slate-50 py-24 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-8 relative z-10">
                <div class="flex items-center justify-between mb-16">
                    <div>
                        <h2 class="text-4xl font-black text-slate-900 tracking-tight">Informasi <span class="text-indigo-600">Terbaru</span></h2>
                        <p class="text-slate-500 font-medium mt-2">Berita dan tips terbaru dari tim konselor sekolah.</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    <?php foreach($pengumuman as $p): ?>
                        <div class="group bg-white rounded-[40px] overflow-hidden border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-500 flex flex-col">
                            <div class="relative h-64 overflow-hidden">
                                <?php if(!empty($p['gambar'])): ?>
                                    <img src="/uploads/pengumuman/<?= $p['gambar'] ?>" alt="Cover" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <?php else: ?>
                                    <div class="w-full h-full bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-bullhorn text-5xl text-white/20"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="p-10 flex flex-col flex-1">
                                <h3 class="text-xl font-black text-slate-900 mb-4 group-hover:text-indigo-600 transition-colors"><?= esc($p['judul']) ?></h3>
                                <p class="text-slate-500 text-sm leading-relaxed line-clamp-3 mb-8">
                                    <?= esc($p['isi']) ?>
                                </p>
                                <div class="mt-auto">
                                    <a href="/pengumuman/detail/<?= $p['id'] ?>" class="inline-flex items-center gap-2 text-indigo-600 font-black text-sm group/btn">
                                        Selengkapnya <i class="fas fa-arrow-right text-[10px]"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Detailed Services Section -->
        <section id="layanan" class="max-w-7xl mx-auto px-8 py-32">
            <div class="text-center max-w-2xl mx-auto mb-20">
                <h2 class="text-4xl font-black text-slate-900 tracking-tight mb-4">Layanan <span class="text-indigo-600 italic">Terpadu</span></h2>
                <p class="text-slate-500 font-medium uppercase tracking-[3px] text-xs">Pilih cara yang paling nyaman untukmu</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php 
                $services = [
                    ['Konseling Individu', 'fa-user-friends', 'indigo', 'Layanan tatap muka personal yang aman dan rahasia.'],
                    ['Bimbingan Kelompok', 'fa-users', 'emerald', 'Diskusi topik umum dengan dinamika kelompok positif.'],
                    ['Konsultasi Karir', 'fa-briefcase', 'amber', 'Eksplorasi minat bakat dan perencanaan masa depan.'],
                    ['Kotak Masalah', 'fa-envelope-open-text', 'rose', 'Sampaikan keluh kesah tertulis secara anonim/terbuka.']
                ];
                foreach($services as $s):
                ?>
                <div class="group p-10 bg-white rounded-[40px] border border-slate-100 hover:bg-slate-900 hover:text-white transition-all duration-500 flex flex-col h-full active:scale-[0.98] shadow-sm hover:shadow-2xl">
                    <div class="w-16 h-16 bg-<?= $s[2] ?>-50 text-<?= $s[2] ?>-600 rounded-[22px] flex items-center justify-center mb-8 group-hover:scale-110 group-hover:rotate-12 transition-all">
                        <i class="fas <?= $s[1] ?> text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-black mb-4 tracking-tight"><?= $s[0] ?></h3>
                    <p class="text-slate-500 group-hover:text-slate-400 text-sm leading-relaxed flex-1 mb-8"><?= $s[3] ?></p>
                    <a href="/konseling/jadwal" class="text-<?= $s[2] ?>-600 group-hover:text-white font-black text-sm flex items-center gap-2">
                        Ajukan Sekarang <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-slate-950 text-white pt-24 pb-12 overflow-hidden relative">
            <div class="max-w-7xl mx-auto px-8 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-16 mb-20">
                    <div class="md:col-span-2">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white">
                                <i class="fas fa-graduation-cap text-xl"></i>
                            </div>
                            <span class="text-3xl font-black tracking-tighter uppercase tracking-[3px]">E-BK <span class="text-indigo-500">Digital</span></span>
                        </div>
                        <p class="text-slate-400 text-lg leading-relaxed max-w-sm">
                            Platform bimbingan konseling digital sekolah yang memudahkan siswa mendapatkan layanan yang aman, nyaman, dan rahasia.
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-[3px] text-indigo-500 mb-8 italic">Navigasi</h3>
                        <ul class="space-y-4 text-slate-400 font-bold text-sm">
                            <li><a href="#" class="hover:text-white transition">Dashboard</a></li>
                            <li><a href="#" class="hover:text-white transition">Layanan BK</a></li>
                            <li><a href="#" class="hover:text-white transition">Jadwal Konseling</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-[3px] text-indigo-500 mb-8 italic">Kontak</h3>
                        <p class="text-slate-400 text-sm font-medium italic">Jl. Pendidikan No. 7, DKI Jakarta</p>
                    </div>
                </div>
                <div class="pt-12 border-t border-white/5 text-center">
                    <p class="text-slate-500 text-xs font-black uppercase tracking-widest">
                        &copy; <?= date('Y') ?> E-BK Digital Sekolah.
                    </p>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bottom Navigation for Mobile -->
    <?= view('components/bottom_nav') ?>

    <!-- Page Animations & Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Initializations can go here
        });
    </script>
</body>
</html>