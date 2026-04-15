<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($p['judul']) ?> - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Tailwind CSS CDN with Typography Plugin -->
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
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

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="text-[#1E293B]">

    <!-- Navbar -->
    <?= view('components/navbar', ['transparent' => false]) ?>

    <!-- Main Content -->
    <main class="min-h-screen pb-32">
        
        <!-- Synchronized Hero Section -->
        <div class="hero-gradient h-[280px] w-full relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-5"></div>
            <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-b from-transparent to-[#F8FAFC]"></div>
            
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-indigo-600 rounded-full blur-[120px] opacity-20"></div>
            <div class="absolute top-12 right-12 w-64 h-64 bg-purple-600 rounded-full blur-[100px] opacity-10"></div>
        </div>

        <!-- Unified Content Container -->
        <div class="container mx-auto px-6 -mt-40 relative z-20 max-w-5xl">
            
            <!-- Main Unified Card -->
            <article class="glass-card rounded-[48px] shadow-2xl shadow-slate-200/50 overflow-hidden animate-fade-in">
                
                <!-- 1. Header Section: Image & Breadcrumb -->
                <?php if(!empty($p['gambar'])): ?>
                <div class="relative group cursor-zoom-in overflow-hidden bg-slate-100 flex items-center justify-center border-b border-white/50" onclick="openModal('/uploads/pengumuman/<?= $p['gambar'] ?>')">
                    <img src="/uploads/pengumuman/<?= $p['gambar'] ?>" alt="Cover" class="w-full h-auto max-h-[550px] object-cover transition-transform duration-1000 group-hover:scale-105">
                    <div class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/20 transition-all duration-500 flex items-center justify-center">
                        <span class="bg-white/90 backdrop-blur-md px-6 py-3 rounded-2xl text-[10px] font-black text-slate-900 opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all shadow-xl uppercase tracking-widest">
                            <i class="fas fa-search-plus mr-2"></i> Perbesar Gambar
                        </span>
                    </div>
                </div>
                <?php endif; ?>

                <!-- 2. Body Section: Title & Content -->
                <div class="p-10 md:p-16 lg:p-20">
                    
                    <!-- Metadata Tags -->
                    <div class="flex flex-wrap items-center gap-3 mb-10">
                        <span class="px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-[0.2em] border border-indigo-100/50 italic">Pengumuman</span>
                        <span class="px-4 py-1.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-[0.2em]"><i class="far fa-calendar-alt mr-2"></i><?= date('d F Y', strtotime($p['created_at'])) ?></span>
                    </div>

                    <h1 class="text-3xl md:text-5xl font-black text-slate-900 mb-12 leading-[1.1] tracking-tight">
                        <?= esc($p['judul']) ?>
                    </h1>

                    <div class="prose prose-slate prose-lg max-w-none text-slate-600 leading-relaxed font-medium">
                        <?= nl2br(esc($p['isi'])) ?>
                    </div>

                    <!-- Footer Section: Back & Share -->
                    <div class="mt-20 pt-12 border-t border-slate-100/60 flex flex-col md:flex-row items-center justify-between gap-8">
                        <a href="/" class="group flex items-center gap-4 text-slate-400 hover:text-indigo-600 transition-all">
                            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white group-hover:-translate-x-1 transition-all duration-300">
                                <i class="fas fa-arrow-left"></i>
                            </div>
                            <span class="text-xs font-black uppercase tracking-widest">Kembali Ke Beranda</span>
                        </a>

                        <div class="flex items-center gap-4">
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest mr-2 uppercase">Bagikan</span>
                            <button onclick="window.open('https://api.whatsapp.com/send?text=' + encodeURIComponent(window.location.href + ' - ' + '<?= esc($p['judul']) ?>'))" 
                                    class="w-12 h-12 rounded-2xl bg-white border border-slate-100 text-emerald-500 flex items-center justify-center hover:bg-emerald-500 hover:text-white hover:-translate-y-1 transition-all duration-300 shadow-sm">
                                <i class="fab fa-whatsapp text-lg"></i>
                            </button>
                             <button onclick="navigator.clipboard.writeText(window.location.href); Toast.show('Tautan berhasil disalin!', 'success')" 
                                    class="w-12 h-12 rounded-2xl bg-white border border-slate-100 text-indigo-500 flex items-center justify-center hover:bg-indigo-600 hover:text-white hover:-translate-y-1 transition-all duration-300 shadow-sm">
                                <i class="fas fa-link text-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </article>

            <p class="text-center mt-12 text-[10px] font-black text-slate-300 uppercase tracking-[0.3em]">&copy; <?= date('Y') ?> E-BK Digital &bull; Informasi Terverifikasi</p>
        </div>
    </main>

    <!-- Modal Full Image -->
    <div id="imageModal" class="fixed inset-0 z-[100] hidden bg-slate-900/98 flex items-center justify-center p-4 backdrop-blur-md transition-all duration-300 opacity-0">
        <button onclick="closeModal()" class="absolute top-8 right-8 text-white/50 hover:text-white text-3xl transition-colors w-14 h-14 flex items-center justify-center bg-white/5 rounded-2xl hover:bg-rose-500 transition-all">
            <i class="fas fa-times"></i>
        </button>
        <div class="max-w-6xl w-full flex items-center justify-center">
            <img id="modalImg" src="" class="max-w-full max-h-[90vh] rounded-3xl shadow-2xl object-contain transform scale-95 transition-transform duration-300">
        </div>
    </div>

    <!-- Bottom Navigation -->
    <?= view('components/bottom_nav') ?>

    <script>
        function openModal(src) {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('modalImg');
            img.src = src;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('modal-active');
            setTimeout(() => {
                modal.classList.add('opacity-100');
                img.classList.remove('scale-95');
                img.classList.add('scale-100');
            }, 10);
        }

        function closeModal() {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('modalImg');
            modal.classList.remove('opacity-100');
            img.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('modal-active');
            }, 300);
        }

        document.getElementById('imageModal').addEventListener('click', function(e) {
            if(e.target === this) closeModal();
        });
    </script>
</body>
</html>