<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pengumuman - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-700 overflow-hidden">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <?= view('admin/components/sidebar') ?>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            <?= view('admin/components/header', ['pageTitle' => 'Manajemen Pengumuman', 'pageSubtitle' => 'Publikasikan informasi untuk seluruh siswa']) ?>

            <main class="flex-1 overflow-y-auto p-8">

                <!-- Data Table -->
                <div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden text-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">
                                <tr>
                                    <th class="px-8 py-5">Tanggal Terbit</th>
                                    <th class="px-8 py-5">Konten Pengumuman</th>
                                    <th class="px-8 py-5">Status</th>
                                    <th class="px-8 py-5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 italic-last">
                                <?php if(empty($pengumuman)): ?>
                                    <tr>
                                        <td colspan="4" class="px-8 py-16 text-center text-slate-400 font-medium italic">
                                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-bullhorn text-2xl opacity-20"></i>
                                            </div>
                                            Belum ada pengumuman yang diterbitkan.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($pengumuman as $p): ?>
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-8 py-5 text-slate-500 font-bold whitespace-nowrap uppercase text-[10px]">
                                            <?= date('d M Y', strtotime($p['created_at'])) ?>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="max-w-md">
                                                <p class="font-bold text-slate-900 mb-1 group-hover:text-indigo-600 transition-colors"><?= esc($p['judul']) ?></p>
                                                <p class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed italic"><?= esc($p['isi']) ?></p>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <?php if($p['is_active']): ?>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-600 border border-emerald-200">Aktif</span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-slate-100 text-slate-400 border border-slate-200">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="/admin/pengumuman/edit/<?= $p['id'] ?>" class="w-9 h-9 flex items-center justify-center rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Edit Data">
                                                    <i class="fas fa-pen-to-square text-xs"></i>
                                                </a>
                                                <button onclick="confirmDelete('/admin/pengumuman/hapus/<?= $p['id'] ?>', 'Hapus pengumuman ini? Informasi akan hilang dari dashboard siswa.')" class="w-9 h-9 flex items-center justify-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm" title="Hapus Data">
                                                    <i class="fas fa-trash-can text-xs"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>