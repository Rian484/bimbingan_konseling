<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Impor Anggota - Admin E-BK</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans text-gray-800">
    <div class="flex h-screen overflow-hidden">
        <?= view('admin/components/sidebar') ?>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            <?= view('admin/components/header', ['pageTitle' => 'Import CSV', 'pageSubtitle' => 'Impor data siswa secara massal']) ?>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                
                <div class="max-w-4xl mx-auto">
                    <!-- Panduan -->
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mb-8 rounded-r-lg shadow-sm">
                        <h3 class="text-lg font-bold text-blue-800 mb-2"><i class="fas fa-info-circle mr-2"></i>Panduan Impor Data</h3>
                        <ol class="list-decimal list-inside text-blue-700 space-y-2">
                            <li>Unduh <strong>Template Excel (CSV)</strong> yang telah disediakan di bawah.</li>
                            <li>Isi data anggota sesuai kolom yang tersedia (Nama Lengkap, Password, NISN, Kelas, Jurusan).</li>
                            <li><strong>Jangan mengubah urutan kolom</strong> pada file template.</li>
                            <li>Pastikan <strong>NISN unik</strong> (tidak ada yang sama dengan data yang sudah ada).</li>
                            <li>Simpan file dalam format <strong>.csv</strong> (Comma Separated Values).</li>
                            <li>Upload file tersebut pada form di bawah ini.</li>
                        </ol>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Card Download Template -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 flex flex-col items-center text-center">
                            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-4 text-2xl">
                                <i class="fas fa-file-excel"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Langkah 1: Unduh Template</h3>
                            <p class="text-gray-500 mb-6">Gunakan template ini agar format data sesuai dengan sistem.</p>
                            <a href="/admin/anggota/template" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow transition w-full">
                                <i class="fas fa-download mr-2"></i> Unduh Template CSV
                            </a>
                        </div>

                        <!-- Card Upload File -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 flex flex-col items-center text-center">
                            <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mb-4 text-2xl">
                                <i class="fas fa-upload"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Langkah 2: Unggah File</h3>
                            <p class="text-gray-500 mb-6">Pilih file CSV yang sudah Anda isi datanya.</p>
                            
                            <form action="/admin/anggota/import" method="post" enctype="multipart/form-data" class="w-full">
                                <?= csrf_field() ?>
                                <div class="mb-4">
                                    <input type="file" name="file_csv" accept=".csv" class="block w-full text-sm text-gray-500
                                        file:mr-4 file:py-3 file:px-6
                                        file:rounded-lg file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-indigo-50 file:text-indigo-700
                                        hover:file:bg-indigo-100
                                        border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none
                                    " required>
                                </div>
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg shadow transition w-full">
                                    <i class="fas fa-cloud-upload-alt mr-2"></i> Proses Impor
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
</body>
</html>