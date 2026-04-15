<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Konseling - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .pattern-bg {
            background-image: radial-gradient(#4f46e5 0.5px, transparent 0.5px);
            background-size: 24px 24px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-[#1E293B]">

    <!-- Navbar -->
    <?= view('components/navbar', ['transparent' => false]) ?>

    <!-- Main Content wrapper -->
    <main class="pt-20 pb-32">

        <!-- Hero Section -->
        <div class="relative bg-indigo-900 py-16 overflow-hidden">
            <div class="absolute inset-0 pattern-bg opacity-10"></div>
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-indigo-500 rounded-full blur-[120px] opacity-20"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-purple-500 rounded-full blur-[120px] opacity-20"></div>

            <div class="container mx-auto px-6 relative z-10">
                <!-- Breadcrumb -->
                <nav class="flex mb-6" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-2 text-indigo-200/60 text-xs font-bold uppercase tracking-widest">
                        <li>
                            <a href="/" class="hover:text-white transition-colors">Beranda</a>
                        </li>
                        <li>
                            <i class="fas fa-chevron-right text-[8px] mx-1"></i>
                        </li>
                        <li class="text-white">Riwayat Konseling</li>
                    </ol>
                </nav>

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-2 uppercase tracking-tight">Riwayat Konseling</h1>
                        <p class="text-indigo-200 font-medium">Pantau perkembangan dan jadwal bimbingan Anda di satu tempat.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="container mx-auto px-6 -mt-10">

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
                <?php
                $total = count($riwayat);
                $pending = array_filter($riwayat, function ($i) {
                    return in_array($i['status'], ['pending', 'disetujui']);
                });
                $completed = array_filter($riwayat, function ($i) {
                    return $i['status'] == 'selesai';
                });
                $canceled = array_filter($riwayat, function ($i) {
                    return $i['status'] == 'ditolak';
                });
                ?>
                <div class="glass-card p-5 rounded-[24px] shadow-sm animate-fade-in-up" style="animation-delay: 0.1s">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Sesi</p>
                    <p class="text-2xl font-black text-slate-800"><?= $total ?></p>
                </div>
                <div class="glass-card p-5 rounded-[24px] shadow-sm animate-fade-in-up" style="animation-delay: 0.2s">
                    <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-1">Aktif</p>
                    <p class="text-2xl font-black text-indigo-600"><?= count($pending) ?></p>
                </div>
                <div class="glass-card p-5 rounded-[24px] shadow-sm animate-fade-in-up" style="animation-delay: 0.3s">
                    <p class="text-[10px] font-black text-emerald-400 uppercase tracking-widest mb-1">Selesai</p>
                    <p class="text-2xl font-black text-emerald-600"><?= count($completed) ?></p>
                </div>
                <div class="glass-card p-5 rounded-[24px] shadow-sm animate-fade-in-up" style="animation-delay: 0.4s">
                    <p class="text-[10px] font-black text-rose-400 uppercase tracking-widest mb-1">Ditolak</p>
                    <p class="text-2xl font-black text-rose-600"><?= count($canceled) ?></p>
                </div>
            </div>

            <!-- List Section -->
            <div class="space-y-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em]">Daftar Aktivitas</h2>
                    <span class="text-[10px] font-bold bg-slate-100 text-slate-500 py-1 px-3 rounded-full">Terurut Terbaru</span>
                </div>

                <?php if (empty($riwayat)): ?>
                    <div class="glass-card rounded-[32px] p-16 text-center animate-fade-in-up">
                        <div class="w-20 h-20 bg-slate-50 rounded-[28px] flex items-center justify-center text-slate-200 mx-auto mb-6">
                            <i class="fas fa-calendar-times text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-black text-slate-800 mb-2">Belum Ada Riwayat</h3>
                        <p class="text-slate-500 max-w-sm mx-auto mb-8">Anda belum memiliki jadwal atau riwayat konseling. Silakan ajukan jadwal baru di menu jadwal.</p>
                        <a href="/konseling/jadwal" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black text-sm shadow-xl shadow-indigo-600/20 hover:scale-105 transition-transform">
                            Ajukan Konseling <i class="fas fa-plus"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php foreach ($riwayat as $index => $item): ?>
                            <div class="glass-card rounded-[32px] p-6 shadow-sm border border-white hover:shadow-xl hover:shadow-indigo-600/5 transition-all duration-500 animate-fade-in-up" style="animation-delay: <?= 0.1 * ($index + 1) ?>s">
                                <div class="flex justify-between items-start mb-6">
                                    <div class="flex gap-4">
                                        <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                            <i class="fas <?= in_array($item['status'], ['selesai', 'disetujui']) ? 'fa-check-double' : 'fa-clock' ?> text-xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-black text-slate-800 mb-1 leading-tight">Konseling <?= esc($item['topik']) ?></h3>
                                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">ID Sesi: #<?= $item['id'] ?></p>
                                        </div>
                                    </div>
                                    <?php
                                    $badgeStyles = "bg-yellow-50 text-yellow-600 border-yellow-100";
                                    $dotColor = "bg-yellow-400";
                                    $statusLabel = esc($item['status']);

                                    if ($item['status'] == 'disetujui') {
                                        $badgeStyles = "bg-emerald-50 text-emerald-600 border-emerald-100";
                                        $dotColor = "bg-emerald-400";
                                    } elseif ($item['status'] == 'ditolak') {
                                        $badgeStyles = "bg-rose-50 text-rose-600 border-rose-100";
                                        $dotColor = "bg-rose-400";
                                    } elseif ($item['status'] == 'selesai') {
                                        $badgeStyles = "bg-indigo-50 text-indigo-600 border-indigo-100";
                                        $dotColor = "bg-indigo-400";
                                    } elseif ($item['status'] == 'cancel_pending') {
                                        $badgeStyles = "bg-orange-50 text-orange-600 border-orange-100";
                                        $dotColor = "bg-orange-400";
                                        $statusLabel = "Dibatalkan";
                                    }
                                    ?>
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-xl border <?= $badgeStyles ?> text-[10px] font-black uppercase tracking-wider">
                                        <span class="status-dot <?= $dotColor ?> shadow-[0_0_8px_currentColor]"></span>
                                        <?= $statusLabel ?>
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mb-6">
                                    <div class="bg-slate-50/50 p-4 rounded-2xl border border-slate-100">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Tanggal</p>
                                        <p class="text-xs font-bold text-slate-700"><?= date('d M Y', strtotime($item['tanggal'])) ?></p>
                                    </div>
                                    <div class="bg-slate-50/50 p-4 rounded-2xl border border-slate-100">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Waktu</p>
                                        <p class="text-xs font-bold text-slate-700"><?= date('H:i', strtotime($item['jam'])) ?> WIB</p>
                                    </div>
                                </div>

                                <div class="relative pt-4 border-t border-slate-100/50">
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                                        Catatan Guru <i class="fas fa-quote-right text-[8px] opacity-30"></i>
                                    </p>
                                    <div class="bg-slate-100/30 p-4 rounded-2xl border border-dashed border-slate-200">
                                        <p class="text-xs text-slate-500 italic leading-relaxed">
                                            <?= $item['pesan_guru'] ? esc($item['pesan_guru']) : 'Belum ada catatan khusus dari konselor untuk sesi ini.' ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-10 mb-16">
        <div class="container mx-auto px-6 text-center">
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">&copy; <?= date('Y') ?> E-BK Digital. Inovasi untuk masa depan siswa.</p>
        </div>
    </footer>

    <!-- Bottom Navigation for Mobile -->
    <?= view('components/bottom_nav') ?>

</body>

</html>