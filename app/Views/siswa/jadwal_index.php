<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Konseling - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e0; }
        
        .premium-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.5);
            box-shadow: 0 20px 40px -10px rgba(79, 70, 229, 0.05);
        }

        .status-badge {
            @apply px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest italic;
        }
    </style>
</head>
<body class="bg-[#fcfdfe] text-slate-900 min-h-screen">

    <!-- Premium Navbar -->
    <?= view('components/navbar', ['transparent' => false]) ?>

    <main class="container mx-auto px-6 py-12 pt-32 max-w-7xl">
        
        <!-- Page Header -->
        <div class="mb-12">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <li><a href="/" class="hover:text-indigo-600 transition">Beranda</a></li>
                    <li><i class="fas fa-chevron-right text-[8px] opacity-50"></i></li>
                    <li class="text-indigo-600 italic">Jadwal Konseling</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">Manajemen <span class="text-indigo-600 italic">Jadwal</span></h1>
            <p class="text-slate-500 font-medium mt-1">Atur waktu konsultasimu dengan Guru BK pilihan secara digital.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- Left Side: Booking Form -->
            <div class="lg:col-span-4">
                <div class="premium-card rounded-[40px] p-10 sticky top-32">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center shadow-sm">
                            <i class="fas fa-calendar-check text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Booking <span class="text-indigo-600">Sesi</span></h2>
                    </div>
                    
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 p-4 rounded-2xl mb-6 text-xs font-bold animate-fade-in flex items-center gap-3">
                            <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="bg-rose-50 border border-rose-100 text-rose-600 p-4 rounded-2xl mb-6 text-xs font-bold animate-fade-in flex items-center gap-3">
                            <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form action="/konseling/jadwal/simpan" method="POST" class="space-y-6">
                        <?= csrf_field() ?>
                        
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Pilih Slot Waktu</label>
                            <?php if(empty($jadwal_tersedia)): ?>
                                <div class="text-center p-8 bg-slate-50 rounded-[32px] border border-dashed border-slate-200 text-slate-400">
                                    <i class="far fa-clock text-2xl mb-3 opacity-30"></i>
                                    <p class="text-[10px] font-black uppercase tracking-widest italic">Belum ada slot tersedia</p>
                                </div>
                            <?php else: ?>
                                <div class="space-y-3 max-h-64 overflow-y-auto pr-3 custom-scrollbar">
                                    <?php foreach($jadwal_tersedia as $t): ?>
                                        <label class="group relative flex items-center p-4 bg-white border border-slate-100 rounded-2xl cursor-pointer hover:border-indigo-500 hover:shadow-xl hover:shadow-indigo-600/5 transition-all active:scale-95">
                                            <input type="radio" name="jadwal_id" value="<?= $t['id'] ?>" class="peer hidden" required>
                                            <div class="w-5 h-5 border-2 border-slate-200 rounded-full flex items-center justify-center peer-checked:border-indigo-600 peer-checked:bg-indigo-600 transition-all">
                                                <div class="w-2 h-2 bg-white rounded-full opacity-0 peer-checked:opacity-100"></div>
                                            </div>
                                            <div class="ml-4 flex-1">
                                                <p class="text-sm font-black text-slate-700 leading-none mb-1"><?= date('l, d M', strtotime($t['tanggal'])) ?></p>
                                                <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest"><?= date('H:i', strtotime($t['jam'])) ?> WIB</p>
                                            </div>
                                            <i class="fas fa-chevron-right text-[10px] text-slate-200 group-hover:text-indigo-600 transition-colors"></i>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Area Konseling</label>
                            <select name="topik" class="w-full px-6 py-4 bg-white border border-slate-100 rounded-2xl text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:border-indigo-300 transition-all outline-none appearance-none cursor-pointer">
                                <option>Pribadi</option>
                                <option>Sosial</option>
                                <option>Belajar</option>
                                <option>Karir</option>
                                <option>Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 italic">Catatan Singkat</label>
                            <textarea name="keluhan" rows="3" class="w-full px-6 py-4 bg-white border border-slate-100 rounded-2xl text-sm font-bold focus:ring-4 focus:ring-indigo-100 focus:border-indigo-300 transition-all outline-none resize-none" placeholder="Apa yang ingin kamu bahas?"></textarea>
                        </div>
                        
                        <?php if(!empty($jadwal_tersedia)): ?>
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-5 rounded-[24px] transition-all shadow-2xl shadow-indigo-600/30 active:scale-95 uppercase tracking-widest text-xs">
                                Konfirmasi Booking
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Right Side: History -->
            <div class="lg:col-span-8">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Riwayat <span class="text-indigo-600">Pengajuan</span></h2>
                    <div class="flex gap-2">
                        <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 text-[10px] font-black flex items-center justify-center shadow-sm"><?= count($riwayat_jadwal) ?></span>
                    </div>
                </div>
                
                <?php if(empty($riwayat_jadwal)): ?>
                    <div class="bg-white rounded-[40px] border border-slate-100 p-20 text-center">
                        <div class="w-20 h-20 bg-slate-50 rounded-[32px] flex items-center justify-center text-slate-200 mx-auto mb-6">
                            <i class="far fa-calendar-times text-3xl"></i>
                        </div>
                        <h4 class="text-slate-400 font-black uppercase tracking-widest text-[10px]">Belum ada data</h4>
                        <p class="text-slate-300 text-xs mt-2 italic">Daftar pengajuan jadwalmu akan muncul di sini</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php foreach($riwayat_jadwal as $j): ?>
                            <div class="group bg-white rounded-[32px] p-8 border border-slate-100 hover:border-indigo-200 transition-all duration-500 hover:shadow-2xl hover:shadow-indigo-600/5 relative overflow-hidden flex flex-col h-full">
                                
                                <!-- Background Accent -->
                                <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50/20 rounded-bl-[100px] -mr-10 -mt-10 group-hover:scale-110 transition-transform"></div>

                                <div class="relative z-10 flex flex-col h-full">
                                    <div class="flex justify-between items-start mb-6">
                                        <div class="flex flex-col">
                                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-1 flex items-center gap-1">
                                                <i class="far fa-clock text-[8px]"></i> Diajukan: <?= date('d M', strtotime($j['created_at'])) ?>
                                            </span>
                                            <div class="inline-flex">
                                                <?php
                                                    if($j['status'] == 'cancel_pending') echo '<span class="px-3 py-1 bg-amber-50 text-amber-600 text-[9px] font-black uppercase tracking-widest italic rounded-lg border border-amber-100">Batal Pending</span>';
                                                    elseif($j['status'] == 'disetujui') echo '<span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[9px] font-black uppercase tracking-widest italic rounded-lg border border-emerald-100">Disetujui</span>';
                                                    elseif($j['status'] == 'ditolak') echo '<span class="px-3 py-1 bg-rose-50 text-rose-600 text-[9px] font-black uppercase tracking-widest italic rounded-lg border border-rose-100">Ditolak</span>';
                                                    elseif($j['status'] == 'selesai') echo '<span class="px-3 py-1 bg-slate-100 text-slate-500 text-[9px] font-black uppercase tracking-widest italic rounded-lg">Selesai/Batal</span>';
                                                    else echo '<span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-[9px] font-black uppercase tracking-widest italic rounded-lg border border-indigo-100 animate-pulse">Menunggu</span>';
                                                ?>
                                            </div>
                                        </div>
                                        
                                        <?php if(in_array($j['status'], ['pending', 'disetujui'])): ?>
                                            <button onclick="toggleCancelForm(<?= $j['id'] ?>)" class="w-8 h-8 rounded-xl bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-all duration-300 flex items-center justify-center active:scale-90" title="Batalkan">
                                                <i class="fas fa-times text-[10px]"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>

                                    <h3 class="text-xl font-black text-slate-900 mb-4 tracking-tight">Konseling <?= esc($j['topik']) ?></h3>
                                    
                                    <div class="flex flex-col gap-2 mb-6">
                                        <div class="flex items-center gap-3 text-[11px] font-bold text-slate-500 italic">
                                            <div class="w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center text-indigo-500"><i class="fas fa-calendar-alt"></i></div>
                                            <?= date('D, d F Y', strtotime($j['tanggal'])) ?>
                                        </div>
                                        <div class="flex items-center gap-3 text-[11px] font-bold text-slate-500 italic">
                                            <div class="w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center text-indigo-500"><i class="fas fa-clock"></i></div>
                                            Pukul <?= date('H:i', strtotime($j['jam'])) ?> WIB
                                        </div>
                                    </div>

                                    <?php if($j['status'] == 'selesai' || $j['status'] == 'cancel_pending'): ?>
                                        <div class="mt-4 p-4 bg-rose-50 rounded-2xl border border-rose-100/50">
                                            <p class="text-[9px] font-black text-rose-600 uppercase tracking-widest italic mb-1">Alasan Pembatalan:</p>
                                            <p class="text-xs font-bold text-rose-700 italic">"<?= esc($j['alasan_batal'] ?: '-') ?>"</p>
                                        </div>
                                    <?php endif; ?>

                                    <?php if($j['pesan_guru']): ?>
                                        <div class="mt-auto pt-6 border-t border-slate-50">
                                            <div class="flex items-start gap-3 bg-indigo-50/30 p-4 rounded-2xl">
                                                <div class="w-6 h-6 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 flex-shrink-0 mt-1">
                                                    <i class="fas fa-quote-left text-[8px]"></i>
                                                </div>
                                                <div class="flex-1">
                                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic mb-1">Pesan dari Guru:</p>
                                                    <p class="text-xs font-bold text-slate-700 leading-relaxed italic">"<?= esc($j['pesan_guru']) ?>"</p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Hidden Cancel Form -->
                                    <div id="cancel-form-<?= $j['id'] ?>" class="hidden absolute inset-0 z-30 bg-white/95 backdrop-blur-md p-8 flex flex-col items-center justify-center text-center animate-fade-in">
                                        <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-[20px] flex items-center justify-center mb-4">
                                            <i class="fas fa-exclamation-triangle text-2xl"></i>
                                        </div>
                                        <h4 class="text-lg font-black text-slate-900 mb-2">Batalkan Jadwal?</h4>
                                        <form action="/konseling/jadwal/cancel/<?= $j['id'] ?>" method="POST" class="w-full max-w-[200px]">
                                            <?= csrf_field() ?>
                                            <textarea name="alasan_batal" required class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold focus:ring-4 focus:ring-rose-100 focus:border-rose-300 transition-all outline-none resize-none mb-4" rows="2" placeholder="Berikan alasan..."></textarea>
                                            <div class="flex gap-2">
                                                <button type="button" onclick="toggleCancelForm(<?= $j['id'] ?>)" class="flex-1 bg-slate-100 text-slate-500 text-[10px] font-black uppercase py-3 rounded-xl hover:bg-slate-200 transition">Kembali</button>
                                                <button type="submit" class="flex-1 bg-rose-500 text-white text-[10px] font-black uppercase py-3 rounded-xl hover:bg-rose-600 transition shadow-lg shadow-rose-500/20">Ya, Batal</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script>
        function toggleCancelForm(id) {
            const form = document.getElementById('cancel-form-' + id);
            if (form.classList.contains('hidden')) {
                form.classList.remove('hidden');
                form.classList.add('flex');
            } else {
                form.classList.add('hidden');
                form.classList.remove('flex');
            }
        }
    </script>

    <!-- Bottom Navigation for Mobile -->
    <?= view('components/bottom_nav') ?>

</body>
</html>