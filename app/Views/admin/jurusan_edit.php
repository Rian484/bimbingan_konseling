<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jurusan - E-BK Digital</title>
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
            <?= view('admin/components/header', ['pageTitle' => 'Edit Jurusan', 'pageSubtitle' => 'Perbarui konsentrasi keahlian']) ?>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-10 bg-[#f8fafc]">
                <div class="max-w-2xl mx-auto">
                    
                    <!-- Breadcrumb -->
                    <nav class="flex mb-8" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-widest text-slate-400">
                            <li><a href="/admin/dashboard" class="hover:text-indigo-600 transition">Dashboard</a></li>
                            <li><i class="fas fa-chevron-right text-[8px] opacity-50"></i></li>
                            <li><a href="/admin/jurusan" class="hover:text-indigo-600 transition">Jurusan</a></li>
                            <li><i class="fas fa-chevron-right text-[8px] opacity-50"></i></li>
                            <li class="text-indigo-600 italic">Edit Data</li>
                        </ol>
                    </nav>

                    <div class="bg-white rounded-[40px] shadow-2xl shadow-indigo-600/5 border border-slate-100 overflow-hidden relative">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-indigo-50/10 rounded-bl-[100px] -mr-10 -mt-10"></div>
                        
                        <div class="p-12 relative z-10">
                            <form action="/admin/jurusan/update/<?= $jurusan['id'] ?>" method="post" class="space-y-8">
                                <?= csrf_field() ?>
                                
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Nama Jurusan / Keahlian</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                                            <i class="fas fa-graduation-cap"></i>
                                        </div>
                                        <input type="text" name="nama_jurusan" value="<?= esc($jurusan['nama_jurusan']) ?>" required class="w-full pl-14 pr-6 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none" placeholder="Contoh: Rekayasa Perangkat Lunak">
                                    </div>
                                    <p class="mt-4 text-[10px] text-slate-400 font-bold italic flex items-center gap-2">
                                        <i class="fas fa-info-circle text-indigo-400"></i> Perubahan nama jurusan akan langsung berdampak pada profil siswa terkait.
                                    </p>
                                </div>

                                <div class="pt-8 flex items-center justify-end gap-6 border-t border-slate-50">
                                    <a href="/admin/jurusan" class="text-slate-400 hover:text-slate-600 text-xs font-black uppercase tracking-widest transition">Batal</a>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-5 px-10 rounded-[24px] shadow-2xl shadow-indigo-600/30 transition-all active:scale-[0.98] uppercase tracking-widest text-xs">
                                        Perbarui Jurusan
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
