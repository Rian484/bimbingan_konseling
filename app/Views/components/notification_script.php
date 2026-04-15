<?php if(session()->get('is_student_logged_in') || session()->get('is_guru_logged_in') || session()->get('is_admin_logged_in')): ?>
    <!-- Dropdown Notifikasi (Global) -->
    <div id="notif-dropdown" class="fixed md:absolute right-6 md:right-0 top-20 md:mt-4 w-[calc(100%-48px)] md:w-80 bg-white rounded-[32px] shadow-2xl border border-slate-100 hidden overflow-hidden transform origin-top-right transition-all z-[120]">
        <div class="p-5 border-b border-slate-50 flex justify-between items-center">
            <span class="text-xs font-black uppercase tracking-wider text-slate-400 italic">Pusat Notifikasi</span>
            <span id="notif-count-text" class="px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded text-[10px] font-black">0 Baru</span>
        </div>
        <div id="notif-list" class="max-h-[350px] overflow-y-auto divide-y divide-slate-50 scrollbar-hide">
            <div class="p-8 text-center flex flex-col items-center gap-3">
                <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center text-slate-300">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>
                <p class="text-xs font-bold text-slate-400">Menyinkronkan data...</p>
            </div>
        </div>
        <div class="p-4 bg-slate-50/50 text-center">
            <a href="<?= base_url('riwayat') ?>" class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-xl transition-all">
                <i class="fas fa-history text-[9px]"></i> Lihat Semua Riwayat
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const notifBtns = [document.getElementById('notif-btn'), document.getElementById('notif-btn-mobile')];
            const notifBadges = [document.getElementById('notif-badge'), document.getElementById('notif-badge-mobile')];
            const notifDropdown = document.getElementById('notif-dropdown');
            const notifList = document.getElementById('notif-list');
            const notifCountText = document.getElementById('notif-count-text');

            notifBtns.forEach(btn => {
                if(btn) {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        
                        // If it's the mobile button, we might want to adjust dropdown position or just show it
                        const isOpening = notifDropdown.classList.contains('hidden');
                        
                        // Toggle logic
                        if (isOpening) {
                            notifDropdown.classList.remove('hidden');
                            notifBadges.forEach(badge => badge?.classList.add('hidden'));
                            fetchNotifs();
                        } else {
                            notifDropdown.classList.add('hidden');
                        }
                    });
                }
            });

            document.addEventListener('click', (e) => {
                if (notifDropdown && !notifDropdown.contains(e.target) && !notifBtns.some(btn => btn?.contains(e.target))) {
                    notifDropdown.classList.add('hidden');
                }
            });

            function fetchNotifs() {
                fetch('<?= base_url('notifikasi/get') ?>').then(r => r.json()).then(data => {
                    if (!notifList) return;
                    notifList.innerHTML = '';
                    
                    if (data.length > 0) {
                        notifCountText.textContent = `${data.length} Baru`;
                        if (notifDropdown.classList.contains('hidden')) {
                            notifBadges.forEach(badge => badge?.classList.remove('hidden'));
                        }
                        
                        data.forEach(n => {
                            const item = document.createElement('div');
                            item.className = 'p-5 hover:bg-indigo-50/50 transition cursor-pointer group';
                            item.innerHTML = `
                                <div class="flex gap-4">
                                    <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center flex-shrink-0 text-indigo-500 group-hover:scale-110 transition-transform">
                                        <i class="fas fa-comment-dots text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-700 leading-relaxed mb-1">${n.message}</p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider italic">${new Date(n.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</p>
                                    </div>
                                </div>
                            `;
                            item.onclick = () => {
                                fetch('<?= base_url('notifikasi/read') ?>/' + n.id, { method: 'POST' })
                                    .then(() => { 
                                        if(n.link) {
                                            const cleanLink = n.link.startsWith('/') ? n.link.substring(1) : n.link;
                                            window.location.href = '<?= base_url() ?>/' + cleanLink;
                                        } else {
                                            fetchNotifs();
                                        }
                                    });
                            };
                            notifList.appendChild(item);
                        });
                    } else { 
                        notifCountText.textContent = '0 Baru';
                        notifBadges.forEach(badge => badge?.classList.add('hidden')); 
                        notifList.innerHTML = `
                            <div class="p-10 text-center flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-slate-50 rounded-[20px] flex items-center justify-center text-slate-200">
                                    <i class="fas fa-bell-slash text-2xl"></i>
                                </div>
                                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">Tidak ada kabar terbaru</p>
                            </div>
                        `; 
                    }
                });
            }
            setInterval(fetchNotifs, 10000); 
            fetchNotifs();
        });
    </script>
<?php endif; ?>