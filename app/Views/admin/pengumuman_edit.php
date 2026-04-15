<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengumuman - E-BK Digital</title>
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
            <?= view('admin/components/header', ['pageTitle' => 'Edit Pengumuman', 'pageSubtitle' => 'Perbarui informasi yang telah dibagikan']) ?>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-10 bg-[#f8fafc]">
                <div class="max-w-4xl mx-auto">
                    
                    <!-- Breadcrumb -->
                    <nav class="flex mb-8" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-widest text-slate-400">
                            <li><a href="/admin/dashboard" class="hover:text-indigo-600 transition">Dashboard</a></li>
                            <li><i class="fas fa-chevron-right text-[8px] opacity-50"></i></li>
                            <li><a href="/admin/pengumuman" class="hover:text-indigo-600 transition">Pengumuman</a></li>
                            <li><i class="fas fa-chevron-right text-[8px] opacity-50"></i></li>
                            <li class="text-indigo-600 italic">Edit</li>
                        </ol>
                    </nav>

                    <div class="bg-white rounded-[40px] shadow-2xl shadow-indigo-600/5 border border-slate-100 overflow-hidden relative">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-indigo-50/10 rounded-bl-[100px] -mr-10 -mt-10"></div>
                        
                        <div class="p-12 relative z-10">
                            <form action="/admin/pengumuman/update/<?= $p['id'] ?>" method="post" enctype="multipart/form-data" class="space-y-8">
                                <?= csrf_field() ?>
                                
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Judul Konten</label>
                                    <input type="text" name="judul" value="<?= esc($p['judul']) ?>" required class="w-full px-6 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none" placeholder="Masukkan judul yang menarik...">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Detail Informasi</label>
                                    <textarea name="isi" rows="8" required class="w-full px-6 py-5 bg-slate-50 border border-slate-100 rounded-[24px] text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all outline-none resize-none" placeholder="Tuliskan isi pengumuman secara mendetail..."><?= esc($p['isi']) ?></textarea>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-end">
                                    <div>
                                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Gambar Sampul (Opsional)</label>
                                        <?php if (!empty($p['gambar'])): ?>
                                            <div class="mb-4">
                                                <img src="<?= base_url('uploads/pengumuman/' . $p['gambar']) ?>" alt="Thumbnail" class="w-32 h-32 object-cover rounded-2xl border border-slate-100 p-1 bg-white">
                                                <p class="text-[9px] text-slate-400 font-bold italic mt-2">Gambar saat ini</p>
                                            </div>
                                        <?php endif; ?>
                                        <div class="relative group">
                                            <input type="file" name="gambar" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                            <div class="flex items-center gap-4 bg-slate-50 border border-slate-100 rounded-[24px] px-6 py-5 group-hover:bg-white group-hover:border-indigo-300 transition-all">
                                                <div class="w-10 h-10 bg-indigo-50 text-indigo-500 rounded-xl flex items-center justify-center"><i class="fas fa-image"></i></div>
                                                <div class="text-left overflow-hidden">
                                                    <p class="text-xs font-black text-slate-700 truncate">Ganti Foto...</p>
                                                    <p class="text-[9px] text-slate-400 font-bold italic uppercase tracking-widest">Max 2MB, JPG/PNG</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="pb-2">
                                        <label class="relative inline-flex items-center cursor-pointer group">
                                            <input type="checkbox" name="is_active" value="1" <?= $p['is_active'] ? 'checked' : '' ?> class="sr-only peer">
                                            <div class="w-14 h-7 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-7 peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600 transition-all"></div>
                                            <div class="ml-4">
                                                <span class="block text-xs font-black text-slate-700 uppercase tracking-widest group-hover:text-indigo-600 transition-colors italic">Status Aktif</span>
                                                <span class="text-[10px] text-slate-400 font-bold italic">Tampilkan di dashboard siswa</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="pt-8 flex items-center justify-end gap-6 border-t border-slate-50">
                                    <a href="/admin/pengumuman" class="text-slate-400 hover:text-slate-600 text-xs font-black uppercase tracking-widest transition">Batal</a>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-5 px-10 rounded-[24px] shadow-2xl shadow-indigo-600/30 transition-all active:scale-95 uppercase tracking-widest text-xs">
                                        <i class="fas fa-save mr-2"></i> Perbarui Pengumuman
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
