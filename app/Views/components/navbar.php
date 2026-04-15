<?php
helper('url');
$is_transparent = isset($transparent) && $transparent;
?>

<nav id="navbar" class="fixed w-full z-[100] transition-all duration-500 <?= $is_transparent ? 'bg-transparent text-white py-6' : 'bg-white/80 backdrop-blur-xl border-b border-slate-200/50 text-slate-900 py-4 shadow-sm' ?>">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Branding -->
            <div class="flex items-center">
                <a href="/" class="flex items-center group gap-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-600/30 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                        <i class="fas fa-graduation-cap text-lg"></i>
                    </div>
                    <span class="font-black text-2xl tracking-tighter uppercase tracking-[2px] <?= $is_transparent ? 'text-white' : 'text-slate-900' ?>" id="nav-brand">
                        E-BK <span class="text-indigo-500 italic">Digital</span>
                    </span>
                </a>
            </div>

            <!-- desktop Navigation -->
            <div class="hidden md:flex items-center gap-8">
                <div class="flex items-center gap-8 mr-4">
                    <a href="/" class="nav-link relative font-bold text-sm tracking-wide transition-all group <?= url_is('/') ? 'text-indigo-600' : ($is_transparent ? 'text-white/80 hover:text-white' : 'text-slate-500 hover:text-slate-900') ?>">
                        Beranda
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-indigo-500 transition-all duration-300 group-hover:w-full <?= url_is('/') ? 'w-full' : '' ?>"></span>
                    </a>
                    
                    <!-- Dropdown: Informasi -->
                    <div class="relative group/dropdown">
                        <button id="info-menu-btn" class="nav-link flex items-center gap-2 font-bold text-sm tracking-wide transition-all <?= $is_transparent ? 'text-white/80 hover:text-white' : 'text-slate-500 hover:text-slate-900' ?>">
                            Pusat Informasi
                            <i class="fas fa-chevron-down text-[10px] group-hover/dropdown:rotate-180 transition-transform duration-300"></i>
                        </button>
                        <div id="info-dropdown" class="absolute top-full left-1/2 -translate-x-1/2 pt-4 w-56 opacity-0 invisible group-hover/dropdown:opacity-100 group-hover/dropdown:visible transition-all duration-300 translate-y-2 group-hover/dropdown:translate-y-0 z-[110]">
                            <div class="bg-white rounded-3xl p-3 shadow-2xl border border-slate-100">
                                <a href="/about" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-2xl transition-all">
                                    <div class="w-8 h-8 bg-indigo-50 text-indigo-500 rounded-lg flex items-center justify-center"><i class="fas fa-info-circle text-xs"></i></div>
                                    Tentang Kami
                                </a>
                                <a href="/contact" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-2xl transition-all">
                                    <div class="w-8 h-8 bg-emerald-50 text-emerald-500 rounded-lg flex items-center justify-center"><i class="fas fa-phone-alt text-xs"></i></div>
                                    Hubungi Kami
                                </a>
                            </div>
                        </div>
                    </div>

                    <?php if(session()->get('is_student_logged_in')): ?>
                        <a href="/konseling/chat" class="nav-link relative font-bold text-sm tracking-wide transition-all group <?= url_is('konseling/chat*') ? 'text-indigo-600' : ($is_transparent ? 'text-white/80 hover:text-white' : 'text-slate-500 hover:text-slate-900') ?>">
                            Ruang Chat
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-indigo-500 transition-all duration-300 group-hover:w-full <?= url_is('konseling/chat*') ? 'w-full' : '' ?>"></span>
                        </a>
                        <a href="/konseling/jadwal" class="nav-link relative font-bold text-sm tracking-wide transition-all group <?= url_is('konseling/jadwal*') ? 'text-indigo-600' : ($is_transparent ? 'text-white/80 hover:text-white' : 'text-slate-500 hover:text-slate-900') ?>">
                            Jadwal
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-indigo-500 transition-all duration-300 group-hover:w-full <?= url_is('konseling/jadwal*') ? 'w-full' : '' ?>"></span>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Auth/Profile Section (Desktop) -->
                <?php if(session()->get('is_student_logged_in')): ?>
                    <div class="h-8 w-[1px] bg-slate-200/50 mx-2"></div>
                    
                    <!-- Desktop Notif Button -->
                    <button id="notif-btn" class="w-10 h-10 rounded-xl flex items-center justify-center transition-all relative focus:outline-none <?= $is_transparent ? 'bg-white/10 text-white hover:bg-white/20' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 hover:text-indigo-600' ?>">
                        <i class="fas fa-bell"></i>
                        <span id="notif-badge" class="absolute -top-1 -right-1 w-4 h-4 bg-rose-500 rounded-full border-2 border-white hidden animate-pulse"></span>
                    </button>

                    <div class="relative group/user">
                        <button id="user-menu-btn" class="flex items-center gap-4 bg-white/10 backdrop-blur-md p-1.5 pr-5 rounded-2xl border border-white/20 hover:bg-white/20 transition-all duration-300">
                            <img class="h-10 w-10 rounded-xl object-cover shadow-lg" src="https://ui-avatars.com/api/?name=<?= urlencode(session()->get('student_name')) ?>&background=4f46e5&color=fff&bold=true" alt="User">
                            <div class="text-left hidden lg:block">
                                <p class="text-[9px] font-black uppercase tracking-[2px] leading-none text-indigo-400 mb-1">E-BK Siswa</p>
                                <p class="text-[11px] font-bold line-clamp-1 <?= $is_transparent ? 'text-white' : 'text-slate-900' ?>"><?= explode(' ', session()->get('student_name'))[0] ?></p>
                            </div>
                            <i class="fas fa-chevron-down text-[8px] <?= $is_transparent ? 'text-white/50' : 'text-slate-400' ?> group-hover/user:rotate-180 transition-transform"></i>
                        </button>

                        <div id="user-dropdown" class="absolute top-full right-0 pt-4 w-60 opacity-0 invisible group-hover/user:opacity-100 group-hover/user:visible transition-all duration-300 translate-y-2 group-hover/user:translate-y-0 z-[110]">
                            <div class="bg-white rounded-[32px] p-3 shadow-2xl border border-slate-100">
                                <div class="px-4 py-4 mb-2 border-b border-slate-50 bg-slate-50/50 rounded-t-[24px]">
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-[2px] leading-none mb-2 text-center italic">Profil Aktif</p>
                                    <p class="text-xs font-black text-slate-900 line-clamp-1 text-center"><?= session()->get('student_name') ?></p>
                                </div>
                                <a href="/profil" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-2xl transition-all">
                                    <i class="fas fa-user-circle w-5"></i> Profil
                                </a>
                                <a href="/riwayat" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-2xl transition-all">
                                    <i class="fas fa-history w-5"></i> Riwayat Chat
                                </a>
                                <a href="/profil/balasan-admin" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-2xl transition-all">
                                    <i class="fas fa-reply-all w-5"></i> Kotak Masalah
                                </a>
                                <div class="h-[1px] bg-slate-50 my-2 mx-4"></div>
                                <a href="/logout" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-rose-500 hover:bg-rose-50 rounded-2xl transition-all">
                                    <i class="fas fa-sign-out-alt w-5"></i> Logout
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/login" class="bg-indigo-600 hover:bg-white text-white hover:text-indigo-900 border border-transparent hover:border-indigo-600 px-8 py-3 rounded-2xl text-sm font-black transition-all shadow-xl shadow-indigo-600/20 active:scale-95">
                        Portal Siswa
                    </a>
                <?php endif; ?>
            </div>

            <!-- Global Notification Component (Logic & Dropdown) -->
            <?= view('components/notification_script', ['transparent' => $is_transparent]) ?>
            
            <!-- Global Toast System -->
            <?= view('components/toast') ?>

            <!-- Mobile Actions (Replaced hamburger as per user request) -->
            <div class="flex items-center md:hidden gap-3">
                <?php if(session()->get('is_student_logged_in')): ?>
                    <button id="notif-btn-mobile" class="w-12 h-12 flex items-center justify-center rounded-2xl transition-all relative <?= $is_transparent ? 'bg-white/10 text-white border border-white/20' : 'bg-slate-100 text-slate-600' ?>">
                        <i class="fas fa-bell text-xl"></i>
                        <span id="notif-badge-mobile" class="absolute top-3 right-3 w-3 h-3 bg-rose-500 rounded-full border-2 border-white hidden animate-pulse"></span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.getElementById('navbar');
        const navBrand = document.getElementById('nav-brand');
        const isTransparent = <?= json_encode($is_transparent) ?>;

        // Handle Scroll
        if (isTransparent && navbar) {
            window.addEventListener('scroll', () => {
                const notifBtn = document.getElementById('notif-btn');
                const notifBtnMobile = document.getElementById('notif-btn-mobile');
                const userBtn = document.getElementById('user-menu-btn');

                if (window.scrollY > 80) {
                    navbar.classList.add('bg-white/80', 'backdrop-blur-xl', 'border-b', 'border-slate-200/50', 'text-slate-900', 'py-4', 'shadow-sm');
                    navbar.classList.remove('bg-transparent', 'text-white', 'py-6');
                    
                    if (navBrand) {
                        navBrand.classList.add('text-slate-900');
                        navBrand.classList.remove('text-white');
                    }

                    if (notifBtn) {
                        notifBtn.classList.add('bg-slate-50', 'text-slate-600');
                        notifBtn.classList.remove('bg-white/10', 'text-white');
                    }

                    if (notifBtnMobile) {
                        notifBtnMobile.classList.add('bg-slate-50', 'text-slate-600');
                        notifBtnMobile.classList.remove('bg-white/10', 'text-white');
                    }

                    // Update main navigation links
                    document.querySelectorAll('.nav-link').forEach(el => {
                        if (!el.classList.contains('text-indigo-600')) {
                            el.classList.add('text-slate-500');
                            el.classList.remove('text-white', 'text-white/80');
                        }
                    });

                    // Update User Button
                    if (userBtn) {
                        userBtn.classList.add('bg-slate-50', 'border-slate-100');
                        userBtn.classList.remove('bg-white/10', 'border-white/20');
                        const userName = userBtn.querySelector('p.text-\\[11px\\]');
                        if (userName) {
                            userName.classList.add('text-slate-900');
                            userName.classList.remove('text-white');
                        }
                    }
                } else {
                    navbar.classList.remove('bg-white/80', 'backdrop-blur-xl', 'border-b', 'border-slate-200/50', 'text-slate-900', 'py-4', 'shadow-sm');
                    navbar.classList.add('bg-transparent', 'text-white', 'py-6');
                    
                    if (navBrand) {
                        navBrand.classList.remove('text-slate-900');
                        navBrand.classList.add('text-white');
                    }

                    if (notifBtn) {
                        notifBtn.classList.remove('bg-slate-50', 'text-slate-600');
                        notifBtn.classList.add('bg-white/10', 'text-white');
                    }

                    if (notifBtnMobile) {
                        notifBtnMobile.classList.remove('bg-slate-50', 'text-slate-600');
                        notifBtnMobile.classList.add('bg-white/10', 'text-white');
                    }

                    // Update main navigation links
                    document.querySelectorAll('.nav-link').forEach(el => {
                        if (!el.classList.contains('text-indigo-600')) {
                            el.classList.remove('text-slate-500');
                            el.classList.add('text-white/80');
                        }
                    });

                    // Update User Button
                    if (userBtn) {
                        userBtn.classList.remove('bg-slate-50', 'border-slate-100');
                        userBtn.classList.add('bg-white/10', 'border-white/20');
                        const userName = userBtn.querySelector('p.text-\\[11px\\]');
                        if (userName) {
                            userName.classList.remove('text-slate-900');
                            userName.classList.add('text-white');
                        }
                    }
                }
            });
        }
    });
</script>
</nav>