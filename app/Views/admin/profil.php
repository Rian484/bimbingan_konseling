<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Administrator - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }
        .modal-active { overflow: hidden; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 transition-all overflow-hidden">
    <div class="flex h-screen overflow-hidden">
        <?= view('admin/components/sidebar') ?>

        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            <?= view('admin/components/header', ['pageTitle' => 'Profil Saya', 'pageSubtitle' => 'Kelola informasi identitas dan keamanan akun Anda']) ?>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-10 bg-[#f8fafc]">
                <div class="max-w-5xl mx-auto">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                        
                        <!-- Left Panel: Profile Overview -->
                        <div class="lg:col-span-1 space-y-8">
                            <div class="bg-white rounded-[40px] shadow-2xl shadow-indigo-600/5 border border-slate-100 p-10 text-center relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50/50 rounded-bl-full -mr-10 -mt-10"></div>
                                
                                <div class="relative inline-block mb-6">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($admin['nama']) ?>&background=4f46e5&size=150&bold=true&color=fff" 
                                         alt="Avatar" class="w-24 h-24 rounded-3xl object-cover border-4 border-white shadow-xl relative z-10">
                                    <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-indigo-600 text-white rounded-xl flex items-center justify-center border-4 border-white z-20 shadow-lg">
                                        <i class="fas fa-shield-halved text-[10px]"></i>
                                    </div>
                                </div>
                                
                                <h2 class="text-xl font-black text-slate-900 mb-1"><?= esc($admin['nama']) ?></h2>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-8">Administrator Sistem</p>
                                
                                <div class="flex items-center justify-center gap-4 pt-8 border-t border-slate-50">
                                    <div class="text-center px-4">
                                        <p class="text-lg font-black text-slate-900"><?= number_format($total_logs) ?></p>
                                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest italic">Aktivitas</p>
                                    </div>
                                    <div class="w-px h-8 bg-slate-100"></div>
                                    <div class="text-center px-4">
                                        <p class="text-lg font-black text-slate-900">Active</p>
                                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest italic">Status</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Activity Mini Card -->
                            <div class="bg-slate-900 rounded-[32px] p-8 shadow-2xl shadow-slate-900/10 text-white overflow-hidden relative">
                                <i class="fas fa-lock absolute -bottom-4 -right-4 text-7xl opacity-5"></i>
                                <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400 mb-4">Tips Keamanan</h4>
                                <p class="text-xs font-medium text-slate-300 leading-relaxed italic">"Gunakan kombinasi simbol, angka, dan huruf kapital untuk kata sandi yang lebih kuat."</p>
                            </div>
                        </div>

                        <!-- Right Panel: Settings -->
                        <div class="lg:col-span-2 space-y-8">
                            
                            <!-- Personal Info Card -->
                            <div class="bg-white rounded-[40px] shadow-2xl shadow-indigo-600/5 border border-slate-100 overflow-hidden">
                                <div class="p-10">
                                    <div class="flex items-center justify-between mb-10">
                                        <div>
                                            <h3 class="text-lg font-black text-slate-900 mb-1 leading-none">Identitas Pengguna</h3>
                                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest italic leading-none">Informasi Utama Akun Admin</p>
                                        </div>
                                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center">
                                            <i class="fas fa-user-circle text-xl"></i>
                                        </div>
                                    </div>

                                    <form action="/admin/profil/update" method="POST" class="space-y-8">
                                        <?= csrf_field() ?>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                            <div>
                                                <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-4">Nama Lengkap</label>
                                                <input type="text" name="nama" value="<?= esc($admin['nama']) ?>" required 
                                                       class="w-full px-7 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none" 
                                                       placeholder="Masukkan nama lengkap...">
                                            </div>
                                            <div>
                                                <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-4">Username / Email</label>
                                                <input type="text" name="username" value="<?= esc($admin['username']) ?>" required 
                                                       class="w-full px-7 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none" 
                                                       placeholder="Username untuk login...">
                                            </div>
                                        </div>

                                        <div class="flex justify-end pt-4">
                                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-10 rounded-[20px] shadow-xl shadow-indigo-600/20 transition-all active:scale-95 uppercase tracking-widest text-xs flex items-center gap-2">
                                                <i class="fas fa-check-circle text-[10px]"></i> Perbarui Identitas
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Security Card -->
                            <div class="bg-white rounded-[40px] shadow-2xl shadow-indigo-600/5 border border-slate-100 overflow-hidden">
                                <div class="p-10">
                                    <div class="flex items-center justify-between mb-10">
                                        <div>
                                            <h3 class="text-lg font-black text-slate-900 mb-1 leading-none">Keamanan Akun</h3>
                                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest italic leading-none">Ganti Kata Sandi Administrator</p>
                                        </div>
                                        <div class="w-12 h-12 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center">
                                            <i class="fas fa-shield-alt text-xl"></i>
                                        </div>
                                    </div>

                                    <form action="/admin/profil/ubah-sandi" method="POST" class="space-y-8">
                                        <?= csrf_field() ?>
                                        <div class="space-y-6">
                                            <div>
                                                <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-4">Kata Sandi Saat Ini</label>
                                                <input type="password" name="current_password" required 
                                                       class="w-full px-7 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-rose-100 focus:bg-white focus:border-rose-300 transition-all outline-none" 
                                                       placeholder="Konfirmasi password lama...">
                                            </div>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                                <div>
                                                    <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-4">Kata Sandi Baru</label>
                                                    <input type="password" name="new_password" required minlength="8" 
                                                           class="w-full px-7 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none" 
                                                           placeholder="Min. 8 karakter...">
                                                </div>
                                                <div class="flex items-end pb-1">
                                                    <p class="text-[9px] text-slate-400 font-bold italic leading-relaxed uppercase tracking-widest">Sandi baru harus berbeda dari sandi yang digunakan sebelumnya.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex justify-end pt-4">
                                            <button type="submit" class="bg-slate-900 hover:bg-black text-white font-black py-4 px-10 rounded-[20px] shadow-xl shadow-slate-900/10 transition-all active:scale-95 uppercase tracking-widest text-xs flex items-center gap-2">
                                                <i class="fas fa-key text-[10px]"></i> Ganti Kata Sandi
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- Alert Success/Error (Jika Anda menggunakan format flashdata di header, ini mungkin tidak perlu, tapi saya tambahkan untuk redundansi visual) -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="fixed bottom-10 right-10 z-[200] bg-emerald-600 text-white px-8 py-5 rounded-2xl shadow-2xl flex items-center gap-4 animate-bounce">
            <i class="fas fa-check-circle"></i>
            <span class="text-xs font-black uppercase tracking-widest"><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="fixed bottom-10 right-10 z-[200] bg-rose-600 text-white px-8 py-5 rounded-2xl shadow-2xl flex items-center gap-4 animate-bounce">
            <i class="fas fa-exclamation-circle"></i>
            <span class="text-xs font-black uppercase tracking-widest"><?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

</body>
</html>
