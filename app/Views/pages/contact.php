<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hubungi Kami - E-BK Digital</title>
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
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        
        .pattern-dots {
            background-image: radial-gradient(rgba(79, 70, 229, 0.2) 1px, transparent 1px);
            background-size: 30px 30px;
        }

        .gradient-border {
            position: relative;
            background: #fff;
            background-clip: padding-box;
            border: 2px solid transparent;
        }
        .gradient-border::before {
            content: '';
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 0;
            z-index: -1;
            margin: -2px;
            border-radius: inherit;
            background: linear-gradient(to right, #4f46e5, #9333ea);
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#1E293B]">

    <!-- Navbar -->
    <?= view('components/navbar', ['transparent' => false]) ?>

    <!-- Main Content -->
    <main class="pt-20 pb-32">
        
        <!-- Hero Section -->
        <div class="relative bg-indigo-950 py-24 overflow-hidden">
            <div class="absolute inset-0 pattern-dots opacity-20"></div>
            <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-indigo-600 rounded-full blur-[150px] opacity-20"></div>
            <div class="absolute -bottom-32 -left-32 w-[500px] h-[500px] bg-purple-600 rounded-full blur-[150px] opacity-20"></div>
            
            <div class="container mx-auto px-6 relative z-10">
                <nav class="flex mb-8 animate-fade-in-up" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-2 text-indigo-200/50 text-[10px] font-black uppercase tracking-[0.2em]">
                        <li><a href="/" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><i class="fas fa-chevron-right text-[8px] mx-1"></i></li>
                        <li class="text-white">Hubungi Kami</li>
                    </ol>
                </nav>
                
                <div class="max-w-3xl animate-fade-in-up">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-400 text-[10px] font-black uppercase tracking-widest mb-6 italic">Support Center</span>
                    <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-[1.1] tracking-tight">Kami Siap <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Mendengarkan</span> Suara Anda</h1>
                    <p class="text-lg text-indigo-200/80 leading-relaxed font-medium">Bimbingan Konseling Digital hadir untuk memastikan setiap siswa merasa didengar, dibantu, dan didukung setiap saat.</p>
                </div>
            </div>
        </div>

        <div class="container mx-auto px-6 -mt-16 relative z-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Left: Contact Cards -->
                <div class="lg:col-span-4 space-y-6">
                    <div class="glass-card p-8 rounded-[40px] shadow-sm animate-fade-in-up hover:shadow-xl hover:shadow-indigo-600/5 transition-all duration-500 group" style="animation-delay:0.1s">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                            <i class="fas fa-map-marker-alt text-2xl"></i>
                        </div>
                        <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-3">Lokasi Kami</h3>
                        <p class="text-xs font-bold text-slate-500 leading-relaxed">Jl. Pendidikan No. 1, Jakarta Selatan,<br>DKI Jakarta 12345</p>
                    </div>

                    <div class="glass-card p-8 rounded-[40px] shadow-sm animate-fade-in-up hover:shadow-xl hover:shadow-indigo-600/5 transition-all duration-500 group" style="animation-delay:0.2s">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                            <i class="fas fa-phone-alt text-2xl"></i>
                        </div>
                        <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-3">Telepon & WhatsApp</h3>
                        <p class="text-xs font-bold text-slate-500 mb-1 leading-relaxed">(021) 1234-5678</p>
                        <p class="text-[10px] font-bold text-slate-400 tracking-wider">Senin - Jumat, 07:00 - 15:00 WIB</p>
                    </div>

                    <div class="glass-card p-8 rounded-[40px] shadow-sm animate-fade-in-up hover:shadow-xl hover:shadow-indigo-600/5 transition-all duration-500 group" style="animation-delay:0.3s">
                        <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                            <i class="fas fa-envelope text-2xl"></i>
                        </div>
                        <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-3">Email Resmi</h3>
                        <p class="text-xs font-bold text-slate-500 mb-1 leading-relaxed">bk@sekolah.sch.id</p>
                        <p class="text-[10px] font-bold text-slate-400 tracking-wider italic">Respon cepat dalam 24 jam</p>
                    </div>
                </div>

                <!-- Right: Form -->
                <div class="lg:col-span-8">
                    <div class="glass-card p-8 md:p-12 rounded-[48px] shadow-2xl shadow-indigo-600/5 animate-fade-in-up" style="animation-delay:0.4s">
                        <h2 class="text-2xl font-black text-slate-800 mb-2">Kirim Pesan Langsung</h2>
                        <p class="text-slate-400 text-sm font-bold mb-10">Ceritakan kendala atau pertanyaan Anda, admin kami akan segera menjawab.</p>
                        
                        <!-- Alert Messages -->
                        <?php if($success = session()->getFlashdata('success')): ?>
                            <div class="bg-emerald-50 border border-emerald-100 p-6 rounded-[28px] mb-10 flex items-center gap-4 text-emerald-700 animate-fade-in-up">
                                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div>
                                    <p class="font-black text-xs uppercase tracking-widest leading-none mb-1">Berhasil!</p>
                                    <p class="text-xs font-bold opacity-80"><?= $success ?></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if($errors = session()->getFlashdata('errors')): ?>
                            <div class="bg-rose-50 border border-rose-100 p-6 rounded-[28px] mb-10 flex items-center gap-4 text-rose-700 animate-fade-in-up">
                                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm">
                                    <i class="fas fa-exclamation"></i>
                                </div>
                                <div>
                                    <p class="font-black text-xs uppercase tracking-widest leading-none mb-1">Terjadi Kesalahan!</p>
                                    <ul class="text-xs font-bold opacity-80">
                                        <?php foreach($errors as $error): ?>
                                            <li>- <?= esc($error) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form action="/contact/send" method="POST" class="space-y-6">
                            <?= csrf_field() ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Nama Lengkap</label>
                                    <input type="text" name="nama" value="<?= esc($student['nama_lengkap'] ?? old('nama')) ?>" class="w-full px-6 py-4 rounded-3xl bg-slate-50 border border-slate-100 text-sm font-bold focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 outline-none transition-all" readonly>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Jurusan</label>
                                    <input type="text" name="jurusan" value="<?= esc($student['jurusan'] ?? old('jurusan')) ?>" class="w-full px-6 py-4 rounded-3xl bg-slate-50 border border-slate-100 text-sm font-bold focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 outline-none transition-all" readonly>
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Subjek / Judul Pesan</label>
                                <input type="text" name="subject" value="<?= old('subject') ?>" class="w-full px-6 py-4 rounded-3xl bg-slate-50 border border-slate-100 text-sm font-bold focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 outline-none transition-all shadow-sm" placeholder="Contoh: Pertanyaan seputar jadwal konseling..." required>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Pesan Lengkap</label>
                                <textarea name="message" rows="5" class="w-full px-6 py-5 rounded-[32px] bg-slate-50 border border-slate-100 text-sm font-bold focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 outline-none transition-all shadow-sm resize-none" placeholder="Tuliskan pesan atau ulasan Anda di sini..." required><?= old('message') ?></textarea>
                            </div>

                            <div class="pt-4">
                                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-black text-xs uppercase tracking-widest py-5 rounded-3xl shadow-xl shadow-indigo-600/25 hover:scale-[1.02] transform transition-all active:scale-[0.98]">
                                    Kirim Pesan Sekarang <i class="fas fa-paper-plane ml-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="mt-12 glass-card p-4 rounded-[48px] shadow-sm animate-fade-in-up" style="animation-delay:0.5s">
                <div class="w-full h-[400px] rounded-[36px] overflow-hidden grayscale-[0.2] hover:grayscale-0 transition-all duration-700 border border-slate-100">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.05123456789!2d106.827153314769!3d-6.175392395496123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fbd2f0f4f8c5%3A0x2d84f6f9f9f9f9f9!2sMonumen%20Nasional!5e0!3m2!1sid!2sid!4v1620000000000!5m2!1sid!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Area -->
    <footer class="bg-white border-t border-slate-100 py-12 mb-16">
        <div class="container mx-auto px-6 text-center">
            <div class="flex justify-center space-x-6 mb-8">
                <a href="#" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-indigo-600 hover:text-white transition-all"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-indigo-600 hover:text-white transition-all"><i class="fab fa-instagram"></i></a>
                <a href="#" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-indigo-600 hover:text-white transition-all"><i class="fab fa-youtube"></i></a>
            </div>
            <p class="text-xs font-black text-slate-300 uppercase tracking-[0.2em]">&copy; <?= date('Y') ?> E-BK Digital. Suara Anda adalah prioritas kami.</p>
        </div>
    </footer>

    <!-- Bottom Navigation for Mobile -->
    <?= view('components/bottom_nav') ?>

</body>
</html>