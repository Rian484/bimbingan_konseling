<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Konseling - E-BK Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans text-gray-800">

    <!-- Navbar -->
    <?= view('components/navbar', ['transparent' => false]) ?>

    <div class="container mx-auto px-6 py-12 pt-24">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Form Pengajuan -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100 sticky top-24">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-calendar-plus text-indigo-600 mr-3"></i> Ajukan Jadwal
                    </h2>
                    
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 text-sm">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <form action="/konseling/jadwal/simpan" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal</label>
                            <input type="date" name="tanggal" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Jam</label>
                            <input type="time" name="jam" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Topik</label>
                            <select name="topik" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                                <option>Pribadi</option>
                                <option>Sosial</option>
                                <option>Belajar</option>
                                <option>Karir</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Keluhan Singkat</label>
                            <textarea name="keluhan" rows="3" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500" placeholder="Ceritakan sedikit masalahmu..."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-lg hover:bg-indigo-700 transition shadow-lg">
                            Kirim Pengajuan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Riwayat Jadwal -->
            <div class="lg:col-span-2">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Riwayat Pengajuan</h2>
                
                <?php if(empty($riwayat_jadwal)): ?>
                    <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500">
                        <i class="far fa-calendar-times text-4xl mb-3"></i>
                        <p>Belum ada riwayat pengajuan jadwal.</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach($riwayat_jadwal as $j): ?>
                            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 
                                <?= $j['status'] == 'disetujui' ? 'border-green-500' : ($j['status'] == 'ditolak' ? 'border-red-500' : ($j['status'] == 'selesai' ? 'border-blue-500' : 'border-yellow-500')) ?> 
                                hover:shadow-md transition">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-xs font-bold uppercase px-2 py-1 rounded 
                                                <?= $j['status'] == 'disetujui' ? 'bg-green-100 text-green-700' : ($j['status'] == 'ditolak' ? 'bg-red-100 text-red-700' : ($j['status'] == 'selesai' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700')) ?>">
                                                <?= ucfirst($j['status']) ?>
                                            </span>
                                            <span class="text-gray-500 text-sm"><i class="far fa-clock mr-1"></i> <?= date('d M Y', strtotime($j['created_at'])) ?></span>
                                        </div>
                                        <h3 class="text-lg font-bold text-gray-800">Konseling <?= esc($j['topik']) ?></h3>
                                        <p class="text-gray-600 mt-1">
                                            <i class="fas fa-calendar-day mr-1 text-indigo-400"></i> <?= date('d F Y', strtotime($j['tanggal'])) ?> 
                                            <span class="mx-2">|</span> 
                                            <i class="fas fa-clock mr-1 text-indigo-400"></i> <?= date('H:i', strtotime($j['jam'])) ?>
                                        </p>
                                        <?php if($j['pesan_guru']): ?>
                                            <div class="mt-3 bg-gray-50 p-3 rounded-lg text-sm text-gray-700 border border-gray-200">
                                                <span class="font-bold text-gray-900">Catatan Guru:</span> <?= esc($j['pesan_guru']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Notification Script (Inject Bell) -->
    <div id="notif-container" class="fixed top-4 right-4 z-50">
        <div class="relative group">
            <button id="notif-btn" class="bg-white p-3 rounded-full shadow-lg text-gray-600 hover:text-indigo-600 transition relative">
                <i class="fas fa-bell text-xl"></i>
                <span id="notif-badge" class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full border-2 border-white hidden"></span>
            </button>
            <!-- Dropdown -->
            <div id="notif-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-2xl border border-gray-100 hidden overflow-hidden">
                <div class="p-3 border-b bg-gray-50 font-bold text-gray-700">Notifikasi</div>
                <div id="notif-list" class="max-h-64 overflow-y-auto">
                    <!-- Items injected via JS -->
                    <div class="p-4 text-center text-gray-500 text-sm">Tidak ada notifikasi baru</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Script Notifikasi sama seperti di welcome_message.php (lihat di bawah)
        // Anda bisa memisahkan script ini ke file terpisah agar lebih rapi
    </script>
    
    <!-- Load Script Notifikasi dari welcome_message -->
    <?php include(APPPATH . 'Views/components/notification_script.php'); ?>

</body>
</html>