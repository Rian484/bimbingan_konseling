<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Balas Pesan - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Balas Pesan Masuk</h1>
            <a href="/admin/pesan" class="text-gray-500 hover:text-indigo-600"><i class="fas fa-times"></i></a>
        </div>

        <div class="mb-6 p-4 bg-gray-50 rounded-lg border">
            <p class="text-xs text-gray-500 mb-1">Dari: <span class="font-bold"><?= esc($p['nama']) ?></span> (<?= esc($p['jurusan']) ?>)
                <?php if ($anggota): ?>
                    <br>
                    <span class="font-bold text-gray-700">NISN:</span> <?= esc($anggota['nisn']) ?>
                    <span class="font-bold text-gray-700 ml-4">Jurusan:</span> <?= esc($anggota['jurusan']) ?>
                <?php endif; ?>
            </p>
            <p class="text-xs text-gray-500 mb-3">Subjek: <?= esc($p['subject']) ?></p>
            <div class="text-gray-700 text-sm">
                <?= nl2br(esc($p['message'])) ?>
            </div>
        </div>

        <form action="/admin/pesan/reply/<?= $p['id'] ?>" method="POST">
            <?= csrf_field() ?>
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Pesan Balasan</label>
                <textarea name="reply" rows="6" class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Tulis jawaban Anda di sini..." required><?= esc($p['reply_message'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-lg hover:bg-indigo-700 transition">
                Kirim Balasan
            </button>
        </form>
    </div>
</body>
</html>