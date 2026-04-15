<header class="h-20 bg-white/70 backdrop-blur-md border-b border-slate-200/60 sticky top-0 z-40 flex items-center justify-between px-8">
    <div class="flex items-center gap-4">
        <!-- Sidebar Toggle (Mobile) -->
        <button id="sidebarToggle" class="w-10 h-10 flex md:hidden items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 transition-all active:scale-95">
            <i class="fas fa-bars-staggered"></i>
        </button>

        <div class="hidden sm:block">
            <h1 class="text-xl font-black text-slate-900 tracking-tight transition-all"><?= $pageTitle ?? 'Dashboard' ?></h1>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5"><?= $pageSubtitle ?? 'Kelola sistem bimbingan konseling' ?></p>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <!-- Quick Search -->
        

        
        <div class="h-8 w-[1px] bg-slate-200 mx-2 hidden md:block"></div>

        <!-- User Profile Dropdown -->
        <div class="relative group">
            <button class="flex items-center gap-3 p-1 pr-3 rounded-2xl hover:bg-white transition-all border border-transparent hover:border-slate-200 group-hover:border-slate-200 group-hover:bg-white">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-indigo-400 flex items-center justify-center text-white text-sm font-black shadow-lg shadow-indigo-600/20 transform group-hover:rotate-6 transition-transform">
                    <?= strtoupper(substr(session()->get('admin_name') ?? 'A', 0, 1)) ?>
                </div>
                <div class="text-left hidden md:block">
                    <p class="text-xs font-bold text-slate-900 leading-none mb-1"><?= session()->get('admin_name') ?? 'Administrator' ?></p>
                    <p class="text-[9px] font-black text-indigo-500 uppercase tracking-widest italic opacity-70">Super Admin</p>
                </div>
                <i class="fas fa-chevron-down text-[10px] text-slate-400 ml-1 group-hover:rotate-180 transition-transform duration-300"></i>
            </button>
            
            <!-- Context Menu -->
            <div class="absolute top-full right-0 mt-3 w-56 bg-white rounded-[24px] shadow-2xl border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-4 group-hover:translate-y-0 z-50">
                <div class="p-3">
                    <div class="px-4 py-3 mb-2 bg-slate-50 rounded-2xl md:hidden">
                        <p class="text-xs font-bold text-slate-900"><?= session()->get('admin_name') ?? 'Administrator' ?></p>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Super Admin</p>
                    </div>
                    <a href="/admin/profil" class="flex items-center gap-3 px-4 py-3 text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-indigo-600 rounded-xl transition-all group/item">
                        <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center group-hover/item:bg-indigo-100 group-hover/item:text-indigo-600 transition-colors">
                            <i class="fas fa-user-gear"></i>
                        </div>
                        Pengaturan Profil
                    </a>
                    
                    <div class="h-[1px] bg-slate-100 my-2 mx-2"></div>
                    <a href="/admin/logout" class="flex items-center gap-3 px-4 py-3 text-xs font-bold text-rose-500 hover:bg-rose-50 rounded-xl transition-all group/logout">
                        <div class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center group-hover/logout:bg-rose-500 group-hover/logout:text-white transition-colors">
                            <i class="fas fa-power-off"></i>
                        </div>
                        Keluar
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Global Notification System -->
<?= view('components/notification_script') ?>
