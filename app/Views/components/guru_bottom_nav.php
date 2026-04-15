<?php
helper('url');
?>

<!-- Bottom Sheet Overlay (Guru) -->
<div id="guru-bottom-sheet" class="fixed inset-0 z-[150] invisible opacity-0 transition-all duration-500 md:hidden">
    <!-- Backdrop -->
    <div id="guru-sheet-backdrop" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
    
    <!-- Sheet Content -->
    <div id="guru-sheet-content" class="absolute bottom-0 left-0 right-0 bg-white rounded-t-[40px] transform translate-y-full transition-transform duration-500 shadow-[0_-20px_50px_rgba(79,70,229,0.1)]">
        <div class="px-8 pt-4 pb-12">
            <!-- Handle & Close -->
            <div class="relative flex items-center justify-center mb-6">
                <div class="w-12 h-1.5 bg-slate-100 rounded-full"></div>
                <button id="guru-close-sheet-abs" class="absolute right-0 w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-all">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <!-- Guru Profile Info -->
            <div class="flex items-center gap-4 p-5 bg-indigo-50 rounded-[24px] border border-indigo-100 mb-6">
                <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white font-black text-lg shadow-lg shadow-indigo-600/20">
                    <?= substr(session()->get('guru_name') ?? 'G', 0, 1) ?>
                </div>
                <div class="min-w-0">
                    <p class="font-black text-slate-900 leading-none truncate"><?= esc(session()->get('guru_name') ?? 'Guru BK') ?></p>
                    <p class="text-[10px] font-black text-indigo-500 uppercase tracking-widest mt-1">Konselor Utama</p>
                </div>
            </div>

            <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-5 text-center">Menu Navigasi</h3>
            
            <div class="grid grid-cols-1 gap-3">
                <a href="/guru/dashboard" class="flex items-center gap-5 p-4 rounded-[22px] <?= url_is('guru/dashboard') ? 'bg-indigo-600 border border-indigo-600' : 'bg-slate-50 border border-slate-100 hover:bg-indigo-50 hover:border-indigo-100' ?> transition-all group">
                    <div class="w-11 h-11 rounded-xl <?= url_is('guru/dashboard') ? 'bg-white/20' : 'bg-white shadow-sm' ?> flex items-center justify-center <?= url_is('guru/dashboard') ? 'text-white' : 'text-indigo-500' ?> group-hover:scale-110 transition-transform">
                        <i class="fas fa-chart-line text-base"></i>
                    </div>
                    <div>
                        <p class="font-black <?= url_is('guru/dashboard') ? 'text-white' : 'text-slate-900' ?> leading-none mb-0.5">Dashboard</p>
                        <p class="text-[10px] font-bold <?= url_is('guru/dashboard') ? 'text-indigo-200' : 'text-slate-400' ?> uppercase tracking-widest">Ringkasan Aktivitas</p>
                    </div>
                    <i class="fas fa-chevron-right ml-auto <?= url_is('guru/dashboard') ? 'text-white/40' : 'text-slate-200' ?> text-xs"></i>
                </a>

                <a href="/guru/jadwal" class="flex items-center gap-5 p-4 rounded-[22px] <?= url_is('guru/jadwal*') ? 'bg-indigo-600 border border-indigo-600' : 'bg-slate-50 border border-slate-100 hover:bg-indigo-50 hover:border-indigo-100' ?> transition-all group">
                    <div class="w-11 h-11 rounded-xl <?= url_is('guru/jadwal*') ? 'bg-white/20' : 'bg-white shadow-sm' ?> flex items-center justify-center <?= url_is('guru/jadwal*') ? 'text-white' : 'text-emerald-500' ?> group-hover:scale-110 transition-transform">
                        <i class="fas fa-calendar-check text-base"></i>
                    </div>
                    <div>
                        <p class="font-black <?= url_is('guru/jadwal*') ? 'text-white' : 'text-slate-900' ?> leading-none mb-0.5">Manajemen Jadwal</p>
                        <p class="text-[10px] font-bold <?= url_is('guru/jadwal*') ? 'text-indigo-200' : 'text-slate-400' ?> uppercase tracking-widest">Atur & Setujui Jadwal</p>
                    </div>
                    <i class="fas fa-chevron-right ml-auto <?= url_is('guru/jadwal*') ? 'text-white/40' : 'text-slate-200' ?> text-xs"></i>
                </a>

                <a href="/guru/profil" class="flex items-center gap-5 p-4 rounded-[22px] <?= url_is('guru/profil') ? 'bg-indigo-600 border border-indigo-600' : 'bg-slate-50 border border-slate-100 hover:bg-indigo-50 hover:border-indigo-100' ?> transition-all group">
                    <div class="w-11 h-11 rounded-xl <?= url_is('guru/profil') ? 'bg-white/20' : 'bg-white shadow-sm' ?> flex items-center justify-center <?= url_is('guru/profil') ? 'text-white' : 'text-indigo-500' ?> group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-circle text-base"></i>
                    </div>
                    <div>
                        <p class="font-black <?= url_is('guru/profil') ? 'text-white' : 'text-slate-900' ?> leading-none mb-0.5">Profil Saya</p>
                        <p class="text-[10px] font-bold <?= url_is('guru/profil') ? 'text-indigo-200' : 'text-slate-400' ?> uppercase tracking-widest italic">Detail Akun & Info</p>
                    </div>
                    <i class="fas fa-chevron-right ml-auto <?= url_is('guru/profil') ? 'text-white/40' : 'text-slate-200' ?> text-xs"></i>
                </a>

                <div class="h-[1px] bg-slate-100 my-1"></div>

                <a href="/guru/logout" class="flex items-center gap-5 p-4 rounded-[22px] bg-rose-50 border border-rose-100 hover:bg-rose-100 transition-all group">
                    <div class="w-11 h-11 rounded-xl bg-white shadow-sm flex items-center justify-center text-rose-500 group-hover:rotate-12 transition-transform">
                        <i class="fas fa-power-off text-base"></i>
                    </div>
                    <div>
                        <p class="font-black text-rose-600 leading-none mb-0.5">Keluar Sesi</p>
                        <p class="text-[10px] font-bold text-rose-400 uppercase tracking-widest italic">Logout Aman</p>
                    </div>
                    <i class="fas fa-power-off ml-auto text-rose-200 text-xs"></i>
                </a>
            </div>
            
            <button id="guru-close-sheet" class="mt-6 w-full py-4 text-slate-400 font-black text-xs uppercase tracking-[0.3em] hover:text-slate-600 transition-colors">
                Tutup Menu
            </button>
        </div>
    </div>
</div>

<!-- Bottom Navigation Bar (Guru) - Mobile Only -->
<div class="md:hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-[100] w-[92%] max-w-sm">
    <div class="bg-white/90 backdrop-blur-2xl border border-white/20 rounded-[32px] shadow-[0_25px_60px_-15px_rgba(79,70,229,0.25)] px-3 py-3 flex items-center justify-between">
        
        <!-- Dashboard -->
        <a href="/guru/dashboard" class="flex-1 flex flex-col items-center gap-1 group">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center transition-all duration-300 <?= url_is('guru/dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 group-hover:bg-slate-50' ?>">
                <i class="fas fa-home text-lg"></i>
            </div>
            <span class="text-[8px] font-black uppercase tracking-widest <?= url_is('guru/dashboard') ? 'text-indigo-600' : 'text-slate-400' ?>">Beranda</span>
        </a>

        <!-- Chat -->
        <a href="/guru/dashboard" class="flex-1 flex flex-col items-center gap-1 group">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center transition-all duration-300 <?= url_is('guru/chat*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 group-hover:bg-slate-50' ?>">
                <i class="fas fa-comments text-lg"></i>
            </div>
            <span class="text-[8px] font-black uppercase tracking-widest <?= url_is('guru/chat*') ? 'text-indigo-600' : 'text-slate-400' ?>">Chat</span>
        </a>

        <!-- Jadwal -->
        <a href="/guru/jadwal" class="flex-1 flex flex-col items-center gap-1 group">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center transition-all duration-300 <?= url_is('guru/jadwal*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 group-hover:bg-slate-50' ?>">
                <i class="fas fa-calendar-check text-lg"></i>
            </div>
            <span class="text-[8px] font-black uppercase tracking-widest <?= url_is('guru/jadwal*') ? 'text-indigo-600' : 'text-slate-400' ?>">Jadwal</span>
        </a>

        <!-- More Menu -->
        <button id="guru-open-sheet" class="flex-1 flex flex-col items-center gap-1 group">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-slate-400 group-hover:bg-slate-50 transition-all duration-300">
                <i class="fas fa-th-large text-lg"></i>
            </div>
            <span class="text-[8px] font-black uppercase tracking-widest text-slate-400">Menu</span>
        </button>

    </div>
</div>

<style>
    @media (max-width: 767px) {
        body { padding-bottom: 7rem !important; }
    }
    .guru-sheet-up { transform: translateY(0) !important; }
    .guru-sheet-visible { visibility: visible !important; opacity: 1 !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sheet = document.getElementById('guru-bottom-sheet');
    const content = document.getElementById('guru-sheet-content');
    const backdrop = document.getElementById('guru-sheet-backdrop');
    const openBtn = document.getElementById('guru-open-sheet');
    const closeBtn = document.getElementById('guru-close-sheet');
    const closeBtnAbs = document.getElementById('guru-close-sheet-abs');

    if (!openBtn) return;

    function toggleSheet(show) {
        if (show) {
            sheet.classList.add('guru-sheet-visible');
            content.classList.add('guru-sheet-up');
        } else {
            content.classList.remove('guru-sheet-up');
            setTimeout(() => {
                sheet.classList.remove('guru-sheet-visible');
            }, 300);
        }
    }

    openBtn.onclick = () => toggleSheet(true);
    if (closeBtn) closeBtn.onclick = () => toggleSheet(false);
    if (closeBtnAbs) closeBtnAbs.onclick = () => toggleSheet(false);
    if (backdrop) backdrop.onclick = () => toggleSheet(false);
});
</script>
