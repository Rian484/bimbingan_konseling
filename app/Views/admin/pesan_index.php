<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kotak Masuk - E-BK Digital</title>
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
            <?= view('admin/components/header', ['pageTitle' => 'Kotak Masuk', 'pageSubtitle' => 'Bantu siswa dengan membalas pesan bantuan']) ?>

            <main class="flex-1 overflow-y-auto p-8">

                <!-- Data Table -->
                <div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden text-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">
                                <tr>
                                    <th class="px-8 py-5">Waktu Masuk</th>
                                    <th class="px-8 py-5">Identitas Siswa</th>
                                    <th class="px-8 py-5">Subjek & Pesan</th>
                                    <th class="px-8 py-5">Status</th>
                                    <th class="px-8 py-5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 italic-last">
                                <?php if(empty($pesan)): ?>
                                    <tr>
                                        <td colspan="5" class="px-8 py-16 text-center text-slate-400 font-medium italic">
                                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-envelope-open text-2xl opacity-20"></i>
                                            </div>
                                            Belum ada pesan masuk dari siswa.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($pesan as $p): ?>
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-8 py-5 text-slate-400 font-bold whitespace-nowrap text-[10px] uppercase">
                                            <?= date('d M Y', strtotime($p['created_at'])) ?><br>
                                            <span class="text-slate-300"><?= date('H:i', strtotime($p['created_at'])) ?> WIB</span>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div>
                                                <p class="font-bold text-slate-900 leading-tight"><?= esc($p['nama']) ?></p>
                                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-0.5"><?= esc($p['jurusan']) ?></p>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="max-w-xs">
                                                <p class="text-xs font-black text-indigo-600 uppercase tracking-widest mb-1"><?= esc($p['subject']) ?></p>
                                                <p class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed italic">"<?= esc($p['message']) ?>"</p>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <?php if(!empty($p['reply_message'])): ?>
                                                <div class="flex items-center gap-1.5 text-emerald-600">
                                                    <i class="fas fa-circle-check text-[10px]"></i>
                                                    <span class="text-[9px] font-black uppercase tracking-wider">Dibalas</span>
                                                </div>
                                            <?php else: ?>
                                                <div class="flex items-center gap-1.5 text-amber-500 animate-pulse">
                                                    <i class="fas fa-clock text-[10px]"></i>
                                                    <span class="text-[9px] font-black uppercase tracking-wider">Menunggu</span>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="flex items-center justify-center">
                                                <div class="relative group/menu inline-block text-left">
                                                    <button class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:bg-slate-100 hover:text-indigo-600 transition-all shadow-sm">
                                                        <i class="fas fa-ellipsis-v text-[10px]"></i>
                                                    </button>
                                                    <div class="absolute right-0 top-full mt-1 w-44 bg-white rounded-2xl shadow-2xl border border-slate-100 opacity-0 invisible group-hover/menu:opacity-100 group-hover/menu:visible transition-all duration-300 translate-y-2 group-hover/menu:translate-y-0 z-50 overflow-hidden">
                                                        <div class="p-2">
                                                            <a href="/admin/pesan/detail/<?= $p['id'] ?>" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-xl transition-all group/item">
                                                                <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-500 group-hover/item:bg-indigo-500 group-hover/item:text-white transition-all">
                                                                    <i class="fas fa-reply text-[10px]"></i>
                                                                </div>
                                                                Balas Pesan
                                                            </a>
                                                            <div class="h-[1px] bg-slate-50 my-1"></div>
                                                            <button onclick="confirmDelete('/admin/pesan/hapus/<?= $p['id'] ?>', 'Hapus pesan ini dari riwayat bantuan?')" class="flex items-center gap-3 w-full px-4 py-2.5 text-xs font-bold text-rose-500 hover:bg-rose-50 rounded-xl transition-all text-left group/item">
                                                                <div class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center text-rose-500 group-hover/item:bg-rose-500 group-hover/item:text-white transition-all">
                                                                    <i class="fas fa-trash-can text-[10px]"></i>
                                                                </div>
                                                                Hapus Pesan
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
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