<?php
helper('url');
?>

<!-- Bottom Sheet Overlay -->
<div id="bottom-sheet" class="fixed inset-0 z-[150] invisible opacity-0 transition-all duration-500 md:hidden">
    <!-- Backdrop -->
    <div id="sheet-backdrop" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
    
    <!-- Sheet Content -->
    <div id="sheet-content" class="absolute bottom-0 left-0 right-0 bg-white rounded-t-[40px] transform translate-y-full transition-transform duration-500 shadow-[0_-20px_50px_rgba(79,70,229,0.1)]">
        <div class="px-8 pt-4 pb-12">
            <!-- Handle & Close -->
            <div class="relative flex items-center justify-center mb-8">
                <div class="w-12 h-1.5 bg-slate-100 rounded-full"></div>
                <button id="close-sheet-abs" class="absolute right-0 w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-all">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-8 text-center">Menu Navigasi</h3>
            
            <div class="grid grid-cols-1 gap-4">
                <a href="/about" class="flex items-center gap-6 p-5 rounded-[28px] bg-slate-50 border border-slate-100 hover:bg-indigo-50 hover:border-indigo-100 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-sm flex items-center justify-center text-indigo-500 group-hover:scale-110 transition-transform">
                        <i class="fas fa-info-circle text-lg"></i>
                    </div>
                    <div>
                        <p class="font-black text-slate-900 leading-none mb-1">Tentang Kami</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Informasi Platform</p>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-slate-200 text-xs group-hover:text-indigo-600 transition-colors"></i>
                </a>

                <a href="/konseling/jadwal" class="flex items-center gap-6 p-5 rounded-[28px] bg-slate-50 border border-slate-100 hover:bg-indigo-50 hover:border-indigo-100 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-sm flex items-center justify-center text-indigo-500 group-hover:scale-110 transition-transform">
                        <i class="fas fa-calendar-alt text-lg"></i>
                    </div>
                    <div>
                        <p class="font-black text-slate-900 leading-none mb-1">Jadwal Konseling</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Atur Pertemuan</p>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-slate-200 text-xs group-hover:text-indigo-600 transition-colors"></i>
                </a>

                <a href="/contact" class="flex items-center gap-6 p-5 rounded-[28px] bg-slate-50 border border-slate-100 hover:bg-indigo-50 hover:border-indigo-100 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-sm flex items-center justify-center text-emerald-500 group-hover:scale-110 transition-transform">
                        <i class="fas fa-phone-alt text-lg"></i>
                    </div>
                    <div>
                        <p class="font-black text-slate-900 leading-none mb-1">Hubungi Kami</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Bantuan & Support</p>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-slate-200 text-xs group-hover:text-indigo-600 transition-colors"></i>
                </a>

                <a href="/profil/balasan-admin" class="flex items-center gap-6 p-5 rounded-[28px] bg-slate-50 border border-slate-100 hover:bg-indigo-50 hover:border-indigo-100 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-sm flex items-center justify-center text-amber-500 group-hover:scale-110 transition-transform">
                        <i class="fas fa-reply-all text-lg"></i>
                    </div>
                    <div>
                        <p class="font-black text-slate-900 leading-none mb-1">Kotak Masalah</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Cek Balasan Admin</p>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-slate-200 text-xs group-hover:text-indigo-600 transition-colors"></i>
                </a>

                <div class="h-[1px] bg-slate-100 my-2"></div>

                <a href="/logout" class="flex items-center gap-6 p-5 rounded-[28px] bg-rose-50 border border-rose-100 hover:bg-rose-100 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-sm flex items-center justify-center text-rose-500 group-hover:rotate-12 transition-transform">
                        <i class="fas fa-sign-out-alt text-lg"></i>
                    </div>
                    <div>
                        <p class="font-black text-rose-600 leading-none mb-1">Keluar Sesi</p>
                        <p class="text-[10px] font-bold text-rose-400 uppercase tracking-widest italic">Logout Aman</p>
                    </div>
                    <i class="fas fa-power-off ml-auto text-rose-200 text-xs group-hover:text-rose-600 transition-colors"></i>
                </a>
            </div>
            
            <button id="close-sheet" class="mt-8 w-full py-4 text-slate-400 font-black text-xs uppercase tracking-[0.3em] hover:text-slate-600 transition-colors">
                Tutup Menu
            </button>
        </div>
    </div>
</div>

<!-- Bottom Navigation for Mobile -->
<div class="md:hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-[100] w-[92%] max-w-md">
    <div class="bg-white/90 backdrop-blur-2xl border border-white/20 rounded-[32px] shadow-[0_25px_60px_-15px_rgba(79,70,229,0.25)] px-3 py-3 flex items-center justify-between">
        
        <!-- Home -->
        <a href="/" class="flex-1 flex flex-col items-center gap-1 group relative">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center transition-all duration-300 <?= url_is('/') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 group-hover:bg-slate-50' ?>">
                <i class="fas fa-home text-lg"></i>
            </div>
            <span class="text-[8px] font-black uppercase tracking-widest <?= url_is('/') ? 'text-indigo-600' : 'text-slate-400' ?>">Beranda</span>
        </a>

        <!-- Histori -->
        <a href="/riwayat" class="flex-1 flex flex-col items-center gap-1 group relative">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center transition-all duration-300 <?= url_is('riwayat*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 group-hover:bg-slate-50' ?>">
                <i class="fas fa-history text-lg"></i>
            </div>
            <span class="text-[8px] font-black uppercase tracking-widest <?= url_is('riwayat*') ? 'text-indigo-600' : 'text-slate-400' ?>">Riwayat</span>
        </a>

        <!-- Chat -->
        <a href="/konseling/chat" class="flex-1 flex flex-col items-center gap-1 group relative">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center transition-all duration-300 <?= url_is('konseling/chat*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 group-hover:bg-slate-50' ?>">
                <i class="fas fa-comments text-lg"></i>
            </div>
            <span class="text-[8px] font-black uppercase tracking-widest <?= url_is('konseling/chat*') ? 'text-indigo-600' : 'text-slate-400' ?>">Chat</span>
        </a>

        <!-- Profil -->
        <a href="/profil" class="flex-1 flex flex-col items-center gap-1 group relative">
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center transition-all duration-300 <?= url_is('profil*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 group-hover:bg-slate-50' ?>">
                <i class="fas fa-user-circle text-lg"></i>
            </div>
            <span class="text-[8px] font-black uppercase tracking-widest <?= url_is('profil*') ? 'text-indigo-600' : 'text-slate-400' ?>">Profil</span>
        </a>

        <!-- More / Menu Toggle -->
        <button id="open-sheet" class="flex-1 flex flex-col items-center gap-1 group relative">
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
    .animate-sheet-up { transform: translateY(0) !important; }
    .animate-sheet-visible { visibility: visible !important; opacity: 1 !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sheet = document.getElementById('bottom-sheet');
    const content = document.getElementById('sheet-content');
    const backdrop = document.getElementById('sheet-backdrop');
    const openBtn = document.getElementById('open-sheet');
    const closeBtn = document.getElementById('close-sheet');
    const closeBtnAbs = document.getElementById('close-sheet-abs');

    function toggleSheet(show) {
        if (show) {
            sheet.classList.add('animate-sheet-visible');
            content.classList.add('animate-sheet-up');
        } else {
            content.classList.remove('animate-sheet-up');
            setTimeout(() => {
                sheet.classList.remove('animate-sheet-visible');
            }, 300);
        }
    }

    openBtn.onclick = () => toggleSheet(true);
    closeBtn.onclick = () => toggleSheet(false);
    closeBtnAbs.onclick = () => toggleSheet(false);
    backdrop.onclick = () => toggleSheet(false);
});
</script>
