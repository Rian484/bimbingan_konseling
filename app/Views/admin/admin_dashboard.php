<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ringkasan Dashboard - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .animate-subtle {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .animate-subtle:hover {
            transform: translateY(-4px);
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-700 overflow-hidden">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <?= view('admin/components/sidebar') ?>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            <?= view('admin/components/header', ['pageTitle' => 'Ringkasan Dashboard', 'pageSubtitle' => 'Monitor aktivitas E-BK secara real-time']) ?>

            <!-- Scrollable Content -->
            <main class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <!-- Welcome Section -->
                <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Wawasan <span class="text-indigo-600">E-BK</span></h2>
                        <p class="text-slate-500 mt-1 font-medium text-sm">Monitor seluruh aktivitas bimbingan konseling secara real-time.</p>
                    </div>
                    <div class="flex items-center space-x-3">
                       
                        <a href="/admin/pengumuman/tambah" class="px-5 py-2.5 bg-indigo-600 rounded-xl text-sm font-bold text-white hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                            <i class="fas fa-plus"></i> Buat Pengumuman
                        </a>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                    <!-- Total Siswa -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm animate-subtle group">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                                <i class="fas fa-user-group text-2xl"></i>
                            </div>
                            <span class="flex items-center text-emerald-500 text-xs font-bold bg-emerald-50 px-2 py-1 rounded-lg">
                                <i class="fas fa-arrow-trend-up mr-1 text-[10px]"></i> Aktif
                            </span>
                        </div>
                        <h3 class="text-slate-500 font-bold text-xs uppercase tracking-wider mb-1">Total Siswa Terdaftar</h3>
                        <p class="text-3xl font-black text-slate-900"><?= number_format($total_siswa) ?></p>
                        <div class="mt-4 pt-4 border-t border-slate-50 flex items-center text-xs text-slate-400">
                            <i class="fas fa-info-circle mr-1.5"></i> Seluruh siswa di database
                        </div>
                    </div>

                    <!-- Bimbingan Aktif -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm animate-subtle group">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                                <i class="fas fa-comments text-2xl"></i>
                            </div>
                            <span class="flex items-center text-indigo-500 text-xs font-bold bg-indigo-50 px-2 py-1 rounded-lg">
                                <i class="fas fa-bolt mr-1 text-[10px]"></i> Prioritas
                            </span>
                        </div>
                        <h3 class="text-slate-500 font-bold text-xs uppercase tracking-wider mb-1">Total Sesi Konseling</h3>
                        <p class="text-3xl font-black text-slate-900"><?= number_format($total_konseling) ?></p>
                        <div class="mt-4 pt-4 border-t border-slate-50 flex items-center text-xs text-slate-400">
                            <i class="fas fa-clock mr-1.5"></i> Terhitung sejak awal semester
                        </div>
                    </div>

                    <!-- Pesan Masuk -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm animate-subtle group">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-14 h-14 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600 group-hover:bg-rose-600 group-hover:text-white transition-all duration-300">
                                <i class="fas fa-inbox text-2xl"></i>
                            </div>
                            <span class="flex items-center text-rose-500 text-xs font-bold bg-rose-50 px-2 py-1 rounded-lg">
                                <i class="fas fa-bell mr-1 text-[10px]"></i> Baru
                            </span>
                        </div>
                        <h3 class="text-slate-500 font-bold text-xs uppercase tracking-wider mb-1">Pesan Masuk (Kontak)</h3>
                        <p class="text-3xl font-black text-slate-900"><?= number_format($total_pesan) ?></p>
                        <div class="mt-4 pt-4 border-t border-slate-50 flex items-center text-xs text-slate-400">
                            <i class="fas fa-check-double mr-1.5"></i> Pesan dari formulir kontak
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    <!-- Recent Activity Table -->
                    <div class="lg:col-span-2 space-y-4">
                        <div class="flex items-center justify-between px-2">
                            <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Pesan Masuk Terbaru</h3>
                            <a href="/admin/pesan" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Semua Pesan <i class="fas fa-arrow-right text-xs ml-1"></i></a>
                        </div>
                        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead>
                                        <tr class="bg-slate-50/50 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">
                                            <th class="px-8 py-4">Data Pengirim</th>
                                            <th class="px-8 py-4">Subjek & Pesan</th>
                                            <th class="px-8 py-4">Tgl. Terkirim</th>
                                            <th class="px-8 py-4 text-center">Status</th>
                                            <th class="px-8 py-4 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 italic-last">
                                        <?php if(!empty($pesan_terbaru)): ?>
                                            <?php foreach($pesan_terbaru as $p): ?>
                                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                                <td class="px-8 py-5">
                                                    <div class="flex items-center">
                                                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 font-bold text-sm">
                                                            <?= strtoupper(substr($p['nama'] ?? '?', 0, 1)) ?>
                                                        </div>
                                                        <div class="ml-3">
                                                            <div class="text-sm font-bold text-slate-900"><?= esc($p['nama']) ?></div>
                                                            <div class="text-[10px] text-slate-400 font-medium uppercase"><?= esc($p['jurusan']) ?></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-8 py-5">
                                                    <div class="text-sm font-semibold text-slate-800 mb-0.5"><?= esc($p['subject']) ?></div>
                                                    <div class="text-xs text-slate-500 truncate max-w-[200px]"><?= esc($p['pesan'] ?? 'Lihat detail...') ?></div>
                                                </td>
                                                <td class="px-8 py-5 text-xs font-bold text-slate-400">
                                                    <?= date('d M, Y', strtotime($p['created_at'])) ?>
                                                </td>
                                                <td class="px-8 py-5 text-center">
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black bg-indigo-50 text-indigo-600 uppercase">Baru</span>
                                                </td>
                                                <td class="px-8 py-5 text-center">
                                                    <div class="relative group/menu inline-block text-left">
                                                        <button class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-slate-100 hover:text-indigo-600 transition-all">
                                                            <i class="fas fa-ellipsis-v text-xs"></i>
                                                        </button>
                                                        <div class="absolute right-0 top-full mt-1 w-48 bg-white rounded-2xl shadow-2xl border border-slate-100 opacity-0 invisible group-hover/menu:opacity-100 group-hover/menu:visible transition-all duration-300 translate-y-2 group-hover/menu:translate-y-0 z-50 overflow-hidden">
                                                            <div class="p-2">
                                                                <a href="/admin/pesan/detail/<?= $p['id'] ?>" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-xl transition-all">
                                                                    <div class="w-7 h-7 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-500">
                                                                        <i class="fas fa-eye text-[10px]"></i>
                                                                    </div>
                                                                    Lihat Detail
                                                                </a>
                                                                <button onclick="confirmDelete('/admin/pesan/hapus/<?= $p['id'] ?>', 'Hapus pesan dari <?= esc($p['nama']) ?>?')" class="flex items-center gap-3 w-full px-4 py-2.5 text-xs font-bold text-rose-500 hover:bg-rose-50 rounded-xl transition-all text-left">
                                                                    <div class="w-7 h-7 rounded-lg bg-rose-50 flex items-center justify-center text-rose-500">
                                                                        <i class="fas fa-trash-can text-[10px]"></i>
                                                                    </div>
                                                                    Hapus Pesan
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="px-8 py-10 text-center text-slate-400 font-medium text-sm italic">
                                                    <i class="fas fa-folder-open text-2xl mb-2 block opacity-20"></i>
                                                    Belum ada pesan masuk hari ini.
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics / Analytics -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-extrabold text-slate-900 tracking-tight px-2">Statistik Layanan</h3>
                        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8 group">
                            <div class="space-y-6">
                                <?php 
                                $colors = ['bg-indigo-600', 'bg-blue-500', 'bg-emerald-500', 'bg-amber-500', 'bg-slate-400'];
                                $i = 0;
                                foreach($stats_layanan as $stat): 
                                    if($stat['percentage'] == 0 && count($pesan_terbaru) > 0) continue;
                                    $colorClass = $colors[$i % count($colors)];
                                    $i++;
                                ?>
                                <div>
                                    <div class="flex justify-between text-xs font-bold mb-2 uppercase tracking-wide">
                                        <span class="text-slate-400"><?= esc($stat['label']) ?></span>
                                        <span class="text-slate-900"><?= esc($stat['percentage']) ?>%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                                        <div class="<?= $colorClass ?> h-full rounded-full transition-all duration-1000 ease-out" style="width: 0%" data-width="<?= esc($stat['percentage']) ?>%"></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>

                                <?php if(empty($pesan_terbaru)): ?>
                                    <div class="text-center py-10">
                                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <i class="fas fa-chart-pie text-2xl text-slate-200"></i>
                                        </div>
                                        <p class="text-slate-400 font-medium text-xs italic">Analytics belum tersedia.</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mt-10 p-5 bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-2xl text-white shadow-xl shadow-indigo-600/20">
                                <h4 class="font-bold text-sm mb-1 flex items-center gap-2">
                                    <i class="fas fa-lightbulb text-indigo-300"></i> Kode Etik
                                </h4>
                                <p class="text-[10px] text-indigo-100 leading-relaxed font-medium">Privasi siswa adalah prioritas utama. Pastikan seluruh data konseling diakses hanya oleh personil yang berwenang.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script>
        // Animate Progress Bars
        window.addEventListener('load', () => {
            const bars = document.querySelectorAll('[data-width]');
            setTimeout(() => {
                bars.forEach(bar => {
                    bar.style.width = bar.getAttribute('data-width');
                });
            }, 500);
        });
    </script>
</body>
</html>