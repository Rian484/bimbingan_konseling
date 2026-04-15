<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Guru BK - E-BK Digital</title>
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
            <?= view('admin/components/header', ['pageTitle' => 'Manajemen Guru BK', 'pageSubtitle' => 'Atur data konselor dan pembagian kelas']) ?>

            <main class="flex-1 overflow-y-auto p-8">

                <!-- Action Header -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                    <a href="/admin/guru/tambah" class="px-6 py-3 bg-indigo-600 rounded-2xl text-sm font-bold text-white hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                        <i class="fas fa-plus"></i> Tambah Guru BK
                    </a>
                    
                    <form action="/admin/guru" method="GET" class="relative w-full md:w-64">
                        <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" placeholder="Cari nama guru..." class="w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-all shadow-sm">
                        <button type="submit" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600 transition-colors">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Data Table -->
                <div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">
                                <tr>
                                    <th class="px-8 py-5"># ID</th>
                                    <th class="px-8 py-5">Informasi Guru</th>
                                    <th class="px-8 py-5">Username</th>
                                    <th class="px-8 py-5">Kelas Binaan</th>
                                    <th class="px-8 py-5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 italic-last">
                                <?php if(!empty($guru)): ?>
                                    <?php foreach($guru as $a): ?>
                                    <tr class="hover:bg-slate-50/50 transition-colors group">
                                        <td class="px-8 py-5 text-xs font-bold text-slate-400 uppercase">#<?= $a['id'] ?></td>
                                        <td class="px-8 py-5">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm">
                                                    <i class="fas fa-user-tie"></i>
                                                </div>
                                                <span class="ml-3 font-bold text-slate-900"><?= esc($a['nama']) ?></span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5 text-sm font-semibold text-slate-600 italic">@<?= esc($a['username']) ?></td>
                                        <td class="px-8 py-5">
                                            <?php if(!empty($a['kelas_binaan'])): ?>
                                                <div class="flex flex-wrap gap-1">
                                                    <?php 
                                                        $kelas = explode(',', $a['kelas_binaan']);
                                                        foreach($kelas as $k):
                                                    ?>
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black bg-indigo-50 text-indigo-600 border border-indigo-100 uppercase"><?= trim($k) ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-400 uppercase">Global</span>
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
                                                            <a href="/admin/guru/edit/<?= $a['id'] ?>" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-xl transition-all group/item">
                                                                <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-500 group-hover/item:bg-blue-500 group-hover/item:text-white transition-all">
                                                                    <i class="fas fa-pen-to-square text-[10px]"></i>
                                                                </div>
                                                                Edit Data
                                                            </a>
                                                            <div class="h-[1px] bg-slate-50 my-1"></div>
                                                            <button onclick="confirmDelete('/admin/guru/hapus/<?= $a['id'] ?>', 'Hapus data guru BK ini? Penugasan kelas binaan akan terhapus.')" class="flex items-center gap-3 w-full px-4 py-2.5 text-xs font-bold text-rose-500 hover:bg-rose-50 rounded-xl transition-all text-left group/item">
                                                                <div class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center text-rose-500 group-hover/item:bg-rose-500 group-hover/item:text-white transition-all">
                                                                    <i class="fas fa-trash-can text-[10px]"></i>
                                                                </div>
                                                                Hapus Guru BK
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="px-8 py-16 text-center text-slate-400 font-medium text-sm italic">
                                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-user-tie text-2xl opacity-20"></i>
                                            </div>
                                            Belum ada data Guru BK.
                                        </td>
                                    </tr>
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