<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Kami - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Tailwind CSS CDN with Typography Plugin -->
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
        }

        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .minimal-btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .minimal-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px -15px rgba(99, 102, 241, 0.3);
        }
    </style>
</head>
<body class="text-slate-800">

    <!-- Navbar -->
    <?= view('components/navbar', ['transparent' => true]) ?>

    <!-- Main Content -->
    <main class="relative pb-32">
        
        <!-- Synchronized Hero Section -->
        <section class="hero-gradient min-h-[500px] flex items-center justify-center text-center relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-5"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-[#f8fafc] z-10"></div>
            
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-indigo-600 rounded-full blur-[120px] opacity-20"></div>
            <div class="absolute top-12 right-12 w-64 h-64 bg-purple-600 rounded-full blur-[100px] opacity-10"></div>

            <div class="container mx-auto px-8 relative z-20 animate-fade-in">
                <span class="inline-flex items-center gap-3 py-2 px-5 rounded-full bg-indigo-500/20 text-indigo-300 text-[10px] font-black uppercase tracking-[3px] mb-8 border border-indigo-500/30">
                    <span class="flex h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
                    Identity & Excellence
                </span>
                <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-8 tracking-tighter leading-tight">
                    Membangun Generasi <br>
                    <span class="text-indigo-400 italic font-black">Unggul Masa Depan.</span>
                </h1>
                <p class="text-lg text-slate-300 max-w-2xl mx-auto font-medium leading-relaxed opacity-80">
                    E-BK Digital adalah wujud komitmen kami dalam mendampingi setiap langkah siswa menuju potensi terbaiknya dengan cara yang modern dan manusiawi.
                </p>
            </div>
        </section>

        <!-- Main Container Content -->
        <div class="container mx-auto px-8 max-w-6xl -mt-24 relative z-30 space-y-20">
            
            <!-- Sambutan Card (Editorial Style) -->
            <article class="glass-card rounded-[48px] shadow-2xl shadow-slate-200/50 overflow-hidden flex flex-col lg:flex-row animate-fade-in">
                <div class="lg:w-2/5 relative h-96 lg:h-auto overflow-hidden bg-slate-900 flex items-center justify-center">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                         class="w-full h-full object-cover opacity-80" alt="Kepala Sekolah">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
                    <div class="absolute bottom-10 left-10 right-10">
                        <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-2 italic">Kepala Sekolah</p>
                        <h3 class="text-2xl font-black text-white leading-tight">Raden Uung Syarif Kurnia, <br> S.Pd., M.T.</h3>
                    </div>
                </div>
                <div class="lg:w-3/5 p-12 md:p-20 flex flex-col justify-center">
                    <div class="w-16 h-1 bg-indigo-600 rounded-full mb-10"></div>
                    <h2 class="text-3xl font-black text-slate-900 mb-8 tracking-tight italic">"Pendidikan bukan hanya tentang mengisi wadah, tetapi menyalakan api."</h2>
                    <div class="prose prose-slate prose-lg max-w-none text-slate-500 leading-relaxed font-medium mb-12">
                        <p>Selamat datang di portal E-BK Digital. Kami percaya bahwa setiap anak memiliki potensi unik yang perlu digali dan dikembangkan dengan penuh perhatian.</p>
                        <p>Melalui inovasi digital ini, kami hadir untuk memastikan setiap siswa merasa didengar, dihargai, dan dibimbing dengan cara yang paling nyaman bagi mereka di era modern ini.</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full border border-slate-100 flex items-center justify-center grayscale opacity-30">
                            <i class="fas fa-signature text-xl"></i>
                        </div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Digital Verified Signature</span>
                    </div>
                </div>
            </article>

            <!-- Stats Bar -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php 
                $stats = [
                    ['1000+', 'Siswa Aktif', 'fa-user-graduate', 'text-blue-500'],
                    ['50+', 'Guru Guru', 'fa-chalkboard-teacher', 'text-indigo-500'],
                    ['20+', 'Ekstrakurikuler', 'fa-star', 'text-amber-500'],
                    ['A', 'Akreditasi', 'fa-award', 'text-emerald-500']
                ];
                foreach($stats as $s):
                ?>
                <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm flex flex-col items-center text-center group hover:border-indigo-100 transition-all duration-500">
                    <div class="w-12 h-12 mb-5 rounded-2xl bg-slate-50 flex items-center justify-center <?= $s[3] ?> group-hover:scale-110 group-hover:rotate-6 transition-transform">
                        <i class="fas <?= $s[2] ?> text-xl"></i>
                    </div>
                    <h4 class="text-3xl font-black text-slate-900 mb-1 tracking-tight"><?= $s[0] ?></h4>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest"><?= $s[1] ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Visi & Misi Grid -->
            <div class="grid md:grid-cols-2 gap-8 pt-10">
                <div class="glass-card p-12 md:p-16 rounded-[48px] shadow-sm border border-slate-200/50">
                    <div class="w-16 h-16 bg-indigo-600 text-white rounded-2xl flex items-center justify-center mb-10 shadow-xl shadow-indigo-600/30">
                        <i class="fas fa-eye text-2xl"></i>
                    </div>
                    <h3 class="text-[10px] font-black text-indigo-600 uppercase tracking-widest mb-6 italic">Visi Masa Depan</h3>
                    <p class="text-2xl font-black text-slate-900 leading-tight tracking-tight">
                        "Terwujudnya insan yang beriman, bertaqwa, berprestasi, berkarakter, dan berwawasan lingkungan dalam persaingan global."
                    </p>
                </div>

                <div class="glass-card p-12 md:p-16 rounded-[48px] shadow-sm border border-slate-200/50">
                    <div class="w-16 h-16 bg-slate-900 text-white rounded-2xl flex items-center justify-center mb-10 shadow-xl shadow-slate-900/30">
                        <i class="fas fa-paper-plane text-2xl"></i>
                    </div>
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6 italic">Misi Strategis</h3>
                    <ul class="space-y-6">
                        <li class="flex gap-5">
                            <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full mt-2 flex-shrink-0"></span>
                            <p class="text-sm font-bold text-slate-600 leading-relaxed uppercase tracking-wide">Menyelenggarakan pendidikan yang berkualitas dan berkarakter.</p>
                        </li>
                        <li class="flex gap-5">
                            <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full mt-2 flex-shrink-0"></span>
                            <p class="text-sm font-bold text-slate-600 leading-relaxed uppercase tracking-wide">Mengembangkan potensi peserta didik melalui kegiatan akademik dan non-akademik.</p>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Values Section -->
            <div class="py-10">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Kultur & Nilai <span class="text-indigo-600 italic">Sekolah</span></h2>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-2 italic">Pedoman perilaku civitas E-BK Digital</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php 
                    $vals = [
                        ['Integritas', 'Kejujuran dalam setiap langkah.', 'fa-heart', 'text-rose-500'],
                        ['Inovasi', 'Terus maju dengan teknologi.', 'fa-lightbulb', 'text-amber-500'],
                        ['Kolaborasi', 'Sinergi untuk hasil terbaik.', 'fa-hands-helping', 'text-emerald-500']
                    ];
                    foreach($vals as $v):
                    ?>
                    <div class="p-10 rounded-[40px] border border-slate-100 bg-white shadow-sm text-center group hover:bg-slate-900 hover:text-white transition-all duration-500">
                        <div class="w-16 h-16 mx-auto mb-8 bg-slate-50 group-hover:bg-white/10 rounded-2xl flex items-center justify-center transition-colors">
                            <i class="fas <?= $v[2] ?> text-2xl <?= $v[3] ?> group-hover:text-white transition-colors"></i>
                        </div>
                        <h4 class="text-xl font-black mb-3 tracking-tight"><?= $v[0] ?></h4>
                        <p class="text-slate-400 group-hover:text-slate-500 text-sm font-medium leading-relaxed"><?= $v[1] ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Unified Call to Action -->
            <div class="glass-card rounded-[56px] p-16 md:p-24 text-center border-indigo-100 overflow-hidden relative">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-indigo-100 rounded-full blur-[100px] opacity-50"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-purple-100 rounded-full blur-[100px] opacity-50"></div>
                
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-8 tracking-tighter leading-tight relative z-10">
                    Mulai Masa Depanmu <br> <span class="text-indigo-600">Bersama Kami Hari Ini.</span>
                </h2>
                <div class="flex flex-col sm:flex-row justify-center gap-6 relative z-10">
                    <a href="/konseling/chat" class="minimal-btn bg-indigo-600 text-white px-12 py-5 rounded-[22px] font-black text-xs uppercase tracking-widest shadow-2xl shadow-indigo-600/30">Mulai Cerita</a>
                    <a href="/contact" class="minimal-btn bg-white border border-slate-200 text-slate-600 px-12 py-5 rounded-[22px] font-black text-xs uppercase tracking-widest">Hubungi Kami</a>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-20 mb-16">
        <div class="container mx-auto px-8 text-center">
            <div class="flex items-center justify-center gap-3 mb-8">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white text-xs">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="text-lg font-black tracking-widest uppercase text-slate-900">E-BK Digital</span>
            </div>
            <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.4em]">&copy; <?= date('Y') ?> Membangun Masa Depan Gemilang.</p>
        </div>
    </footer>

    <!-- Bottom Navigation -->
    <?= view('components/bottom_nav') ?>

</body>
</html>