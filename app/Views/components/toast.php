<!-- Global Toast System Container -->
<div id="toast-container" class="fixed top-8 left-1/2 -translate-x-1/2 z-[200] flex flex-col gap-3 pointer-events-none"></div>

<style>
    .toast-animate-in {
        animation: toastIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    
    .toast-animate-out {
        animation: toastOut 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes toastIn {
        from { opacity: 0; transform: translateY(-20px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes toastOut {
        from { opacity: 1; transform: translateY(0) scale(1); }
        to { opacity: 0; transform: translateY(-20px) scale(0.95); }
    }
</style>

<script>
    const Toast = {
        show: function(message, type = 'success', duration = 3000) {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            
            // Icon and colors based on type
            let icon = 'fa-check-circle';
            let bgColor = 'bg-white';
            let textColor = 'text-slate-900';
            let iconColor = 'text-indigo-600';

            if (type === 'error') {
                icon = 'fa-exclamation-circle';
                iconColor = 'text-rose-500';
            } else if (type === 'info') {
                icon = 'fa-info-circle';
                iconColor = 'text-blue-500';
            }

            toast.className = `toast-animate-in pointer-events-auto flex items-center gap-4 px-6 py-4 rounded-[28px] ${bgColor} ${textColor} shadow-2xl border border-slate-100 min-w-[300px] backdrop-blur-xl bg-white/90`;
            
            toast.innerHTML = `
                <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center ${iconColor} flex-shrink-0">
                    <i class="fas ${icon} text-lg"></i>
                </div>
                <div class="flex-1">
                    <p class="text-[11px] font-black uppercase tracking-widest text-slate-400 mb-0.5 leading-none">${type === 'success' ? 'Berhasil' : (type === 'error' ? 'Gagal' : 'Informasi')}</p>
                    <p class="text-[13px] font-bold tracking-tight">${message}</p>
                </div>
                <button class="text-slate-300 hover:text-slate-500 transition-colors ml-2">
                    <i class="fas fa-times text-xs"></i>
                </button>
            `;

            // Close button logic
            const closeBtn = toast.querySelector('button');
            closeBtn.onclick = () => this.hide(toast);

            container.appendChild(toast);

            // Auto hide after duration
            setTimeout(() => {
                this.hide(toast);
            }, duration);
        },

        hide: function(toast) {
            if (toast.parentElement) {
                toast.classList.remove('toast-animate-in');
                toast.classList.add('toast-animate-out');
                setTimeout(() => {
                    if (toast.parentElement) {
                        toast.remove();
                    }
                }, 400);
            }
        }
    };
</script>
