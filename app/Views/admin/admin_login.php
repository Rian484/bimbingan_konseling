<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }
    </style>
</head>
<body class="bg-[#0a0c10] text-gray-200 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- background Blobs -->
    <div class="absolute top-0 -left-4 w-72 h-72 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
    <div class="absolute top-0 -right-4 w-72 h-72 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-8 left-20 w-72 h-72 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>

    <div class="w-full max-w-[440px] relative z-10">
        <!-- Brand -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-tr from-indigo-600 to-violet-500 rounded-3xl shadow-2xl shadow-indigo-500/20 mb-6 group transition-all duration-500 hover:rotate-6">
                <i class="fas fa-shield-halved text-4xl text-white"></i>
            </div>
            <h1 class="text-4xl font-extrabold text-white tracking-tight mb-2">E-BK <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-violet-400">Admin</span></h1>
            <p class="text-gray-400 font-medium">Sistem Bimbingan Konseling Digital</p>
        </div>

        <!-- Login Card -->
        <div class="glass rounded-[32px] p-8 md:p-10 shadow-2xl">
            <?php if(session()->getFlashdata('error')):?>
                <div class="flex items-center gap-3 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-2xl mb-8 text-sm animate-pulse">
                    <i class="fas fa-circle-exclamation text-base"></i>
                    <span><?= session()->getFlashdata('error') ?></span>
                </div>
            <?php endif;?>

            <form action="/admin/login/auth" method="POST" class="space-y-6">
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-gray-300 ml-1">Username Admin</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-indigo-500 text-gray-500">
                            <i class="fas fa-user-gear"></i>
                        </div>
                        <input type="text" name="username" class="w-full pl-11 pr-4 py-4 bg-white/5 border border-white/10 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500/50 focus:bg-white/10 transition-all placeholder:text-gray-600" placeholder="admin@ebk.com" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-gray-300 ml-1">Kata Sandi</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-indigo-500 text-gray-500">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" id="password" name="password" class="w-full pl-11 pr-12 py-4 bg-white/5 border border-white/10 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500/50 focus:bg-white/10 transition-all placeholder:text-gray-600" placeholder="••••••••" required>
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-white transition-colors">
                            <i id="toggleIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-violet-600 text-white font-bold py-4 rounded-2xl hover:from-indigo-500 hover:to-violet-500 focus:ring-4 focus:ring-indigo-500/20 transition-all shadow-xl shadow-indigo-600/20 flex items-center justify-center gap-3 active:scale-[0.98]">
                        <span>Masuk ke Panel Kontrol</span>
                        <i class="fas fa-arrow-right-long transition-transform group-hover:translate-x-1"></i>
                    </button>
                </div>
            </form>

            <div class="mt-10 text-center">
                <a href="/" class="text-gray-500 hover:text-indigo-400 text-sm font-medium transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-house-chimney text-xs"></i>
                    Kembali ke Beranda Sekolah
                </a>
            </div>
        </div>

        <div class="text-center mt-10 text-gray-600 text-xs">
            <p>&copy; <?= date('Y') ?> E-BK Digital. Crafted with <i class="fas fa-heart text-red-500/50 mx-0.5"></i> for Educators.</p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>