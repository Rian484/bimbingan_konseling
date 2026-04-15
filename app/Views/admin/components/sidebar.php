<aside id="sidebar" class="bg-[#0f172a] text-slate-300 w-72 flex-shrink-0 fixed -left-72 md:relative md:left-0 flex-col transition-all duration-500 z-50 h-full border-r border-slate-800 shadow-2xl md:shadow-none">
    <!-- Logo Section -->
    <div class="h-20 flex items-center px-8 border-b border-slate-800 bg-[#0f172a]/50 backdrop-blur-md sticky top-0">
        <a href="/admin/dashboard" class="flex items-center space-x-3 group">
            <div class="w-10 h-10 bg-gradient-to-tr from-indigo-600 to-indigo-400 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20 transition-transform group-hover:scale-110">
                <i class="fas fa-shield-halved text-white text-xl"></i>
            </div>
            <div class="flex flex-col">
                <span class="font-bold text-lg text-white leading-none tracking-tight">E-BK Admin</span>
            </div>
        </a>
    </div>

    <!-- Nav Links Section -->
    <div class="flex-1 overflow-y-auto py-6 px-4 scrollbar-hide">
        <div class="space-y-1">
            <?php $currentPath = service('uri')->getPath(); ?>
            <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest px-4 mb-4">Navigasi Utama</p>

            <a href="/admin/dashboard" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 group <?= strpos($currentPath, 'admin/dashboard') !== false ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' ?>">
                <div class="w-8 flex justify-center">
                    <i class="fas fa-layer-group text-lg <?= strpos($currentPath, 'admin/dashboard') !== false ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' ?>"></i>
                </div>
                <span class="font-semibold text-sm">Ringkasan Dashboard</span>
            </a>

            <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest px-4 pt-6 mb-4">Data Master</p>

            <a href="/admin/anggota" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 group <?= strpos($currentPath, 'admin/anggota') !== false ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' ?>">
                <div class="w-8 flex justify-center">
                    <i class="fas fa-user-group text-lg <?= strpos($currentPath, 'admin/anggota') !== false ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' ?>"></i>
                </div>
                <span class="font-semibold text-sm">Data Siswa</span>
            </a>

            <a href="/admin/jurusan" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 group <?= strpos($currentPath, 'admin/jurusan') !== false ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' ?>">
                <div class="w-8 flex justify-center">
                    <i class="fas fa-tags text-lg <?= strpos($currentPath, 'admin/jurusan') !== false ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' ?>"></i>
                </div>
                <span class="font-semibold text-sm">Manajemen Jurusan</span>
            </a>

            <a href="/admin/guru" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 group <?= strpos($currentPath, 'admin/guru') !== false ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' ?>">
                <div class="w-8 flex justify-center">
                    <i class="fas fa-chalkboard-user text-lg <?= strpos($currentPath, 'admin/guru') !== false ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' ?>"></i>
                </div>
                <span class="font-semibold text-sm">Manajemen Guru BK</span>
            </a>

            <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest px-4 pt-6 mb-4">Komunikasi</p>

            <a href="/admin/pengumuman" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 group <?= strpos($currentPath, 'admin/pengumuman') !== false ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' ?>">
                <div class="w-8 flex justify-center">
                    <i class="fas fa-bullhorn text-lg <?= strpos($currentPath, 'admin/pengumuman') !== false ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' ?>"></i>
                </div>
                <span class="font-semibold text-sm">Pengumuman</span>
            </a>

            <a href="/admin/pesan" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 group <?= strpos($currentPath, 'admin/pesan') !== false ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' ?>">
                <div class="w-8 flex justify-center">
                    <i class="fas fa-comment-dots text-lg <?= strpos($currentPath, 'admin/pesan') !== false ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' ?>"></i>
                </div>
                <span class="font-semibold text-sm">Pesan Masuk</span>
            </a>

            <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest px-4 pt-6 mb-4">Sistem</p>

            <a href="/admin/profil" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 group <?= strpos($currentPath, 'admin/profil') !== false ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' ?>">
                <div class="w-8 flex justify-center">
                    <i class="fas fa-user-gear text-lg <?= strpos($currentPath, 'admin/profil') !== false ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' ?>"></i>
                </div>
                <span class="font-semibold text-sm">Pengaturan Profil</span>
            </a>
        </div>
    </div>

    <!-- User Section -->
    <div class="p-6 border-t border-slate-800 bg-[#0f172a]/50">
        <a href="/admin/logout" class="flex items-center justify-center space-x-2 w-full py-3 bg-red-500/10 hover:bg-red-500/20 text-red-500 rounded-xl transition-all duration-300 font-bold text-sm">
            <i class="fas fa-power-off"></i>
            <span>Keluar</span>
        </a>
    </div>
</aside>

<div id="sidebar-overlay" class="fixed inset-0 bg-[#020617]/80 backdrop-blur-sm z-40 hidden md:hidden"></div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebar-overlay');

        const toggleSidebar = () => {
            if(sidebar) {
                sidebar.classList.toggle('-left-72');
                sidebar.classList.toggle('left-0');
            }
            if(overlay) overlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        };

        if (sidebarToggle) sidebarToggle.addEventListener('click', toggleSidebar);
        if (overlay) overlay.addEventListener('click', toggleSidebar);

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                if(sidebar) {
                    sidebar.classList.remove('-left-72', 'left-0');
                    sidebar.classList.add('relative');
                }
                if(overlay) overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            } else {
                if(sidebar) {
                    sidebar.classList.remove('relative');
                    sidebar.classList.add('fixed', '-left-72');
                }
            }
        });

        if (window.innerWidth < 768) {
            if(sidebar) {
                sidebar.classList.add('fixed', '-left-72');
                sidebar.classList.remove('md:relative', 'md:left-0');
            }
        }
    });

    // Global SweetAlert Helper
    const SwalCustom = Swal.mixin({
        customClass: {
            confirmButton: 'px-6 py-3 rounded-2xl bg-indigo-600 text-white font-bold mx-2 shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all duration-300',
            cancelButton: 'px-6 py-3 rounded-2xl bg-slate-100 text-slate-600 font-bold mx-2 hover:bg-slate-200 transition-all duration-300',
            popup: 'rounded-[32px] border-none shadow-2xl'
        },
        buttonsStyling: false
    });

    function confirmDelete(url, message = 'Data yang dihapus tidak dapat dikembalikan!') {
        SwalCustom.fire({
            title: 'Apakah anda yakin?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                Swal.fire({
                    title: 'Memproses...',
                    didOpen: () => { Swal.showLoading() },
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    customClass: { popup: 'rounded-3xl' }
                });
                window.location.href = url;
            }
        });
    }

    // Handle Flash Messages with SweetAlert2
    document.addEventListener('DOMContentLoaded', function() {
        <?php if(session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= session()->getFlashdata('success') ?>',
                timer: 3000,
                showConfirmButton: false,
                timerProgressBar: true,
                customClass: { popup: 'rounded-[32px]' }
            });
        <?php endif; ?>

        <?php if(session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '<?= session()->getFlashdata('error') ?>',
                timer: 4000,
                showConfirmButton: false,
                timerProgressBar: true,
                customClass: { popup: 'rounded-[32px]' }
            });
        <?php endif; ?>
    });
</script>