<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Guru BK - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 transition-all">
    <div class="flex h-screen overflow-hidden">
        <?= view('admin/components/sidebar') ?>

        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            <?= view('admin/components/header', ['pageTitle' => 'Edit Guru BK', 'pageSubtitle' => 'Perbarui informasi tenaga ahli']) ?>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-10 bg-[#f8fafc]">
                <div class="max-w-4xl mx-auto">
                    
                    <!-- Breadcrumb -->
                    <nav class="flex mb-8" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-widest text-slate-400">
                            <li><a href="/admin/dashboard" class="hover:text-indigo-600 transition">Dashboard</a></li>
                            <li><i class="fas fa-chevron-right text-[8px] opacity-50"></i></li>
                            <li><a href="/admin/guru" class="hover:text-indigo-600 transition">Guru BK</a></li>
                            <li><i class="fas fa-chevron-right text-[8px] opacity-50"></i></li>
                            <li class="text-indigo-600 italic">Edit Data</li>
                        </ol>
                    </nav>

                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="bg-rose-50 border border-rose-100 text-rose-600 p-6 rounded-3xl mb-8 animate-fade-in flex items-center gap-4">
                            <div class="w-10 h-10 bg-rose-500 text-white rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-rose-500/20">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <p class="text-sm font-bold"><?= session()->getFlashdata('error') ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="bg-white rounded-[40px] shadow-2xl shadow-indigo-600/5 border border-slate-100 overflow-hidden relative">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-indigo-50/10 rounded-bl-[100px] -mr-10 -mt-10"></div>
                        
                        <div class="p-12 relative z-10">
                            <form action="/admin/guru/update/<?= $guru['id'] ?>" method="post" class="space-y-8">
                                <?= csrf_field() ?>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="md:col-span-2">
                                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Nama Lengkap & Gelar</label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                                                <i class="fas fa-user-tie"></i>
                                            </div>
                                            <input type="text" name="nama" value="<?= esc($guru['nama']) ?>" required class="w-full pl-14 pr-6 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none" placeholder="Contoh: Dr. Sarah Wijaya, M.Psi">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Alamat Email (Username)</label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                                                <i class="fas fa-envelope"></i>
                                            </div>
                                            <input type="email" name="username" value="<?= esc($guru['username']) ?>" required class="w-full pl-14 pr-6 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none" placeholder="guru@sekolah.com">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Password (Baru)</label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                                                <i class="fas fa-lock-open"></i>
                                            </div>
                                            <input type="text" name="password" class="w-full pl-14 pr-6 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none" placeholder="Biarkan kosong jika tidak ingin ganti">
                                        </div>
                                        <p class="mt-2 text-[9px] text-slate-400 font-bold italic ml-2">Kosongkan jika ingin mempertahankan password lama.</p>
                                    </div>
                                </div>

                                <?php 
                                $kelasBinaanArr = [];
                                if(!empty($guru['kelas_binaan'])) {
                                    $kelasBinaanArr = array_map('trim', explode(',', $guru['kelas_binaan']));
                                }
                                ?>

                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4 italic">Alokasi Kelas Binaan</label>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <?php foreach(['10', '11', '12'] as $k): ?>
                                            <label class="relative flex items-center p-6 bg-slate-50 border border-slate-100 rounded-[24px] cursor-pointer hover:border-indigo-500 hover:bg-white transition-all group active:scale-95 shadow-sm">
                                                <input type="checkbox" name="kelas_binaan[]" value="<?= $k ?>" <?= in_array($k, $kelasBinaanArr) ? 'checked' : '' ?> class="peer hidden">
                                                <div class="w-6 h-6 border-2 border-slate-200 rounded-lg flex items-center justify-center peer-checked:border-indigo-600 peer-checked:bg-indigo-600 transition-all focus:ring-0">
                                                    <i class="fas fa-check text-white text-[10px] opacity-0 peer-checked:opacity-100"></i>
                                                </div>
                                                <div class="ml-4">
                                                    <p class="text-sm font-black text-slate-700 leading-none mb-1">Kelas <?= $k ?></p>
                                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Siswa Tingkat Lanjut</p>
                                                </div>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <div class="pt-8 flex items-center justify-end gap-6 border-t border-slate-50">
                                    <a href="/admin/guru" class="text-slate-400 hover:text-slate-600 text-xs font-black uppercase tracking-widest transition">Batal</a>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-5 px-10 rounded-[24px] shadow-2xl shadow-indigo-600/30 transition-all active:scale-95 uppercase tracking-widest text-xs">
                                        Update Data Guru
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>