<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa - E-BK Digital</title>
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
            <?= view('admin/components/header', ['pageTitle' => 'Edit Siswa', 'pageSubtitle' => 'Perbarui informasi siswa']) ?>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-10 bg-[#f8fafc]">
                <div class="max-w-4xl mx-auto">
                    
                    <!-- Breadcrumb -->
                    <nav class="flex mb-8" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-widest text-slate-400">
                            <li><a href="/admin/dashboard" class="hover:text-indigo-600 transition">Dashboard</a></li>
                            <li><i class="fas fa-chevron-right text-[8px] opacity-50"></i></li>
                            <li><a href="/admin/anggota" class="hover:text-indigo-600 transition">Data Siswa</a></li>
                            <li><i class="fas fa-chevron-right text-[8px] opacity-50"></i></li>
                            <li class="text-indigo-600 italic">Edit Siswa</li>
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
                            <form action="/admin/anggota/update/<?= $anggota['id'] ?>" method="post" class="space-y-8">
                                <?= csrf_field() ?>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="md:col-span-2">
                                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Nama Lengkap Siswa</label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                                                <i class="fas fa-user-graduate"></i>
                                            </div>
                                            <input type="text" name="nama_lengkap" value="<?= esc($anggota['nama_lengkap']) ?>" required class="w-full pl-14 pr-6 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none" placeholder="Masukkan nama lengkap sesuai ijazah">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Nomor Induk (NISN)</label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                                                <i class="fas fa-id-card"></i>
                                            </div>
                                            <input type="number" name="nisn" value="<?= esc($anggota['nisn']) ?>" required class="w-full pl-14 pr-6 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none" placeholder="Contoh: 0012345678">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Kata Sandi (Baru)</label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                                                <i class="fas fa-lock-open"></i>
                                            </div>
                                            <input type="text" name="password" class="w-full pl-14 pr-6 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none" placeholder="Kosongkan jika tetap">
                                        </div>
                                        <p class="mt-2 text-[9px] text-slate-400 font-bold italic ml-2">Abaikan jika tidak ingin mengubah kata sandi.</p>
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Tingkat Kelas</label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                                                <i class="fas fa-layer-group"></i>
                                            </div>
                                            <select name="kelas" class="w-full pl-14 pr-6 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none appearance-none cursor-pointer">
                                                <option value="10" <?= ($anggota['kelas'] == '10') ? 'selected' : '' ?>>Kelas 10</option>
                                                <option value="11" <?= ($anggota['kelas'] == '11') ? 'selected' : '' ?>>Kelas 11</option>
                                                <option value="12" <?= ($anggota['kelas'] == '12') ? 'selected' : '' ?>>Kelas 12</option>
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none text-slate-400">
                                                <i class="fas fa-chevron-down text-xs"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Konsentrasi Keahlian (Jurusan)</label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                                                <i class="fas fa-tags"></i>
                                            </div>
                                            <select name="jurusan" required class="w-full pl-14 pr-6 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none appearance-none cursor-pointer">
                                                <?php foreach($jurusan as $j): ?>
                                                    <option value="<?= esc($j['nama_jurusan']) ?>" <?= ($anggota['jurusan'] == $j['nama_jurusan']) ? 'selected' : '' ?>><?= esc($j['nama_jurusan']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none text-slate-400">
                                                <i class="fas fa-chevron-down text-xs"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-8 flex items-center justify-end gap-6 border-t border-slate-50">
                                    <a href="/admin/anggota" class="text-slate-400 hover:text-slate-600 text-xs font-black uppercase tracking-widest transition">Batal</a>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-5 px-10 rounded-[24px] shadow-2xl shadow-indigo-600/30 transition-all active:scale-95 uppercase tracking-widest text-xs">
                                        Update Data Siswa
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