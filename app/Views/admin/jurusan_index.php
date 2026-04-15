<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Jurusan - E-BK Digital</title>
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
            <?= view('admin/components/header', ['pageTitle' => 'Manajemen Jurusan', 'pageSubtitle' => 'Kelola kategori jurusan sekolah']) ?>

            <main class="flex-1 overflow-y-auto p-8">

                <!-- Action Header -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                    <a href="/admin/jurusan/tambah" class="px-6 py-3 bg-indigo-600 rounded-2xl text-sm font-bold text-white hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                        <i class="fas fa-plus"></i> Tambah Jurusan
                    </a>
                </div>

                <!-- Data Table -->
                <div class="max-w-4xl bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden text-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">
                                <tr>
                                    <th class="px-8 py-5"># ID</th>
                                    <th class="px-8 py-5">Nama Jurusan</th>
                                    <th class="px-8 py-5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 italic-last">
                                <?php if(!empty($jurusan)): foreach($jurusan as $j): ?>
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-8 py-5 text-xs font-bold text-slate-400 uppercase">#<?= $j['id'] ?></td>
                                    <td class="px-8 py-5">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                                <i class="fas fa-graduation-cap"></i>
                                            </div>
                                            <span class="ml-3 font-bold text-slate-900 group-hover:text-indigo-600 transition-colors"><?= esc($j['nama_jurusan']) ?></span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="/admin/jurusan/edit/<?= $j['id'] ?>" class="w-9 h-9 flex items-center justify-center rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Edit Data">
                                                <i class="fas fa-pen-to-square text-xs"></i>
                                            </a>
                                            <button onclick="confirmDelete('/admin/jurusan/hapus/<?= $j['id'] ?>', 'Hapus data jurusan ini? Data siswa yang terkait mungkin kehilangan data jurusan.')" class="w-9 h-9 flex items-center justify-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm" title="Hapus Data">
                                                <i class="fas fa-trash-can text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="3" class="px-8 py-16 text-center text-slate-400 font-medium italic">
                                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <i class="fas fa-tags text-2xl opacity-20"></i>
                                        </div>
                                        Belum ada data jurusan.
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