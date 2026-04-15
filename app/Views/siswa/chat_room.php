<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Chat Konseling - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .chat-bubble-me {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.4);
        }

        .chat-container-bg {
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .glass-header {
            background: rgba(79, 70, 229, 0.9);
            backdrop-filter: blur(12px);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message-animate {
            animation: slideIn 0.3s ease-out forwards;
        }
    </style>
</head>

<body class="bg-[#fcfdfe] h-screen flex flex-col overflow-hidden text-slate-900">

    <!-- Global Navbar (Transparent version for consistency) -->
    <?= view('components/navbar', ['transparent' => false]) ?>

    <!-- Main Container -->
    <div class="flex-1 mt-16 md:mt-24 mb-28 md:mb-6 container mx-auto px-4 md:px-8 max-w-6xl flex flex-col min-h-0">

        <!-- Header & Breadcrumb -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <nav class="hidden md:flex mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-widest text-slate-400">
                        <li><a href="/" class="hover:text-indigo-600 transition">Beranda</a></li>
                        <li><i class="fas fa-chevron-right text-[8px] opacity-50"></i></li>
                        <li class="text-indigo-600 italic">Ruang Konseling</li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Chat <span class="text-indigo-600 italic">Konseling</span></h1>
            </div>

            <div id="bulk-delete-actions" class="hidden animate-fade-in">
                <div class="bg-rose-50 border border-rose-100 p-2 rounded-2xl flex items-center gap-3">
                    <span id="selected-count" class="w-6 h-6 bg-rose-500 text-white rounded-lg flex items-center justify-center text-[10px] font-black">0</span>
                    <button type="button" onclick="submitBulkDelete()" class="bg-rose-500 hover:bg-rose-600 text-white text-[10px] font-black uppercase tracking-widest px-4 py-2 rounded-xl transition shadow-lg shadow-rose-500/20">Hapus Terpilih</button>
                </div>
            </div>
        </div>

        <!-- Chat Interface Card -->
        <div class="bg-white rounded-[40px] shadow-2xl shadow-indigo-600/5 border border-slate-100 flex-1 flex flex-col overflow-hidden relative premium-shadow">

            <!-- Chat Header Info -->
            <div class="glass-header px-8 py-5 flex items-center justify-between flex-shrink-0 z-20 shadow-xl">
                <div class="flex items-center gap-4">
                    <div class="relative group">
                        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-indigo-600 shadow-inner group-hover:rotate-3 transition-transform">
                            <i class="fas fa-user-graduate text-xl"></i>
                        </div>
                        <span class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-indigo-600 rounded-full"></span>
                    </div>
                    <div>
                        <h3 class="font-black text-white leading-none tracking-tight"><?= esc($guru['nama'] ?? 'Guru BK Terpercaya') ?></h3>
                        <p class="text-indigo-100 text-[10px] font-bold uppercase tracking-widest mt-1 opacity-80 italic">Guru Bimbingan Konseling</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button class="w-10 h-10 bg-white/10 hover:bg-white/20 text-white rounded-xl flex items-center justify-center transition-all"><i class="fas fa-search text-xs"></i></button>
                    <button class="w-10 h-10 bg-white/10 hover:bg-white/20 text-white rounded-xl flex items-center justify-center transition-all"><i class="fas fa-ellipsis-v text-xs"></i></button>
                </div>
            </div>

            <!-- Messages List -->
            <div id="chat-container" class="flex-1 overflow-y-auto p-4 md:p-8 space-y-6 md:space-y-8 chat-container-bg scrollbar-hide">
                <form id="bulk-delete-form" action="/konseling/chat/delete-bulk" method="POST">
                    <?= csrf_field() ?>

                    <!-- System Alert -->
                    <div class="flex justify-center mb-10">
                        <div class="bg-white/80 backdrop-blur-md border border-slate-100 text-slate-400 text-[9px] px-6 py-2 rounded-full font-black uppercase tracking-[2px] shadow-sm flex items-center gap-2 italic">
                            <i class="fas fa-lock text-[8px] text-indigo-400"></i> Percakapan Terenkripsi & Rahasia
                        </div>
                    </div>

                    <?php if (empty($chats)): ?>
                        <div class="flex flex-col items-center justify-center h-full py-20 animate-fade-in">
                            <div class="w-24 h-24 bg-slate-50 rounded-[32px] flex items-center justify-center text-slate-200 mb-6 border border-slate-100">
                                <i class="far fa-comments text-4xl"></i>
                            </div>
                            <h4 class="text-slate-400 font-black uppercase tracking-widest text-[10px]">Belum ada pesan</h4>
                            <p class="text-slate-300 text-xs mt-2 italic">Mulailah obrolan untuk mendapatkan bimbingan</p>
                        </div>
                    <?php else: ?>
                        <?php $chatMap = [];
                        foreach ($chats as $c) $chatMap[$c['id']] = $c; ?>
                        <?php $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp']; ?>
                        <?php foreach ($chats as $chat): ?>
                            <?php $isMe = ($chat['sender_id'] == session()->get('student_id') && ($chat['sender_role'] ?? 'anggota') == 'anggota'); ?>

                            <?php if ($isMe): ?>
                                <!-- MESSAGE ME -->
                                <div class="flex flex-col items-end group message-animate">
                                    <div class="flex items-center gap-3">
                                        <!-- Actions (Left of bubble for Right bubble) -->
                                        <div class="opacity-0 group-hover:opacity-100 transition-all flex items-center gap-1 -translate-x-2 group-hover:translate-x-0">
                                            <button type="button" onclick="prepareReply(<?= $chat['id'] ?>, this)" data-message="<?= esc($chat['message'], 'attr') ?>" data-sender="Anda" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:text-indigo-600 hover:bg-white hover:shadow-lg transition-all"><i class="fas fa-reply text-[10px]"></i></button>
                                            <button type="button" onclick="prepareEdit(<?= $chat['id'] ?>, this)" data-message="<?= esc($chat['message'], 'attr') ?>" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:text-indigo-600 hover:bg-white hover:shadow-lg transition-all"><i class="fas fa-pen text-[10px]"></i></button>
                                            <button type="button" onclick="confirmAction('/konseling/chat/delete/<?= $chat['id'] ?>', 'Hapus pesan ini?', 'warning', 'Ya, Hapus!')" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:text-rose-600 hover:bg-white hover:shadow-lg transition-all"><i class="fas fa-trash text-[10px]"></i></button>
                                            <input type="checkbox" name="ids[]" value="<?= $chat['id'] ?>" class="chat-checkbox ml-2 rounded border-slate-200 text-indigo-600 focus:ring-indigo-500" onchange="updateSelectionCount()">
                                        </div>

                                        <div class="flex flex-col items-end max-w-[85%] md:max-w-[70%]">
                                            <div class="chat-bubble-me text-white rounded-[28px] rounded-tr-lg px-6 py-4 relative group/bubble">
                                                <!-- Reply Preview in Bubble -->
                                                <?php if (!empty($chat['reply_to']) && isset($chatMap[$chat['reply_to']])): ?>
                                                    <?php $replied = $chatMap[$chat['reply_to']]; ?>
                                                    <div class="bg-indigo-900/40 rounded-2xl p-3 mb-3 border-l-4 border-indigo-300/50 text-[11px] backdrop-blur-sm">
                                                        <p class="font-black text-indigo-200 uppercase tracking-wider mb-1 italic"><?= ($replied['sender_id'] == session()->get('student_id')) ? 'Anda' : (esc($guru['nama'] ?? 'Guru BK')) ?></p>
                                                        <p class="truncate opacity-80"><?= esc($replied['message']) ?></p>
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Attachment -->
                                                <?php if (!empty($chat['attachment_url'])): ?>
                                                    <div class="mb-3 rounded-2xl overflow-hidden shadow-lg shadow-indigo-900/20">
                                                        <?php
                                                        $fileUrl = $chat['attachment_url'];
                                                        $fileName = $chat['attachment_name'] ?? basename($fileUrl);
                                                        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                                        $imgSrc = (filter_var($fileUrl, FILTER_VALIDATE_URL) ? $fileUrl : base_url($fileUrl));
                                                        ?>
                                                        <?php if (in_array($extension, $imageExtensions)): ?>
                                                            <img src="<?= esc($imgSrc, 'attr') ?>" class="w-full max-h-72 object-cover cursor-zoom-in transition-transform duration-500 hover:scale-110" onclick="window.open(this.src)">
                                                        <?php else: ?>
                                                            <a href="<?= esc($imgSrc, 'attr') ?>" target="_blank" class="flex items-center gap-3 bg-white/10 p-4 hover:bg-white/20 transition-all rounded-xl">
                                                                <div class="w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center text-white"><i class="fas fa-file-invoice"></i></div>
                                                                <span class="text-xs font-bold truncate pr-4 text-white"><?= esc($fileName) ?></span>
                                                                <i class="fas fa-download ml-auto opacity-50"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if (!empty($chat['message'])): ?>
                                                    <p class="text-sm font-medium leading-relaxed"><?= nl2br(esc((string)($chat['message'] ?? ''))) ?></p>
                                                <?php endif; ?>

                                                <div class="flex items-center justify-end gap-2 text-[9px] text-indigo-200 font-black uppercase tracking-widest mt-2">
                                                    <?php if (!empty($chat['updated_at']) && $chat['updated_at'] != $chat['created_at']): ?><i class="fas fa-pen text-[7px] italic"></i><?php endif; ?>
                                                    <?= date('H:i', strtotime($chat['created_at'])) ?>
                                                    <i class="fas <?= $chat['is_read'] ? 'fa-check-double text-emerald-300' : 'fa-check opacity-40' ?>"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- MESSAGE GURU -->
                                <div class="flex flex-col items-start group message-animate">
                                    <div class="flex items-end gap-3 max-w-[85%] md:max-w-[70%]">
                                        <div class="w-10 h-10 bg-white border border-slate-100 shadow-sm rounded-xl flex items-center justify-center text-indigo-600 flex-shrink-0 mb-1 group-hover:rotate-6 transition-transform">
                                            <i class="fas fa-user-graduate text-xs"></i>
                                        </div>
                                        <div class="bg-white border border-slate-100 text-slate-700 rounded-[28px] rounded-tl-lg px-6 py-4 shadow-xl shadow-slate-200/20 relative group/bubble">

                                            <!-- Reply Preview -->
                                            <?php if (!empty($chat['reply_to']) && isset($chatMap[$chat['reply_to']])): ?>
                                                <?php $replied = $chatMap[$chat['reply_to']]; ?>
                                                <div class="bg-slate-50 rounded-2xl p-3 mb-3 border-l-4 border-indigo-500 text-[11px]">
                                                    <p class="font-black text-indigo-600 uppercase tracking-wider mb-1 italic"><?= ($replied['sender_id'] == session()->get('student_id')) ? 'Anda' : (esc($guru['nama'] ?? 'Guru BK')) ?></p>
                                                    <p class="truncate text-slate-400"><?= esc($replied['message']) ?></p>
                                                </div>
                                            <?php endif; ?>

                                            <!-- Attachment -->
                                            <?php if (!empty($chat['attachment_url'])): ?>
                                                <div class="mb-3 rounded-2xl overflow-hidden shadow-lg shadow-slate-200/50">
                                                    <?php
                                                    $fileUrl = $chat['attachment_url'];
                                                    $fileName = $chat['attachment_name'] ?? basename($fileUrl);
                                                    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                                    $imgSrc = (filter_var($fileUrl, FILTER_VALIDATE_URL) ? $fileUrl : base_url($fileUrl));
                                                    ?>
                                                    <?php if (in_array($extension, $imageExtensions)): ?>
                                                        <img src="<?= esc($imgSrc, 'attr') ?>" class="w-full max-h-72 object-cover cursor-zoom-in" onclick="window.open(this.src)">
                                                    <?php else: ?>
                                                        <a href="<?= esc($imgSrc, 'attr') ?>" target="_blank" class="flex items-center gap-3 bg-slate-50 p-4 hover:bg-slate-100 transition-all rounded-xl border border-slate-100">
                                                            <div class="w-10 h-10 bg-white shadow-sm border border-slate-100 rounded-lg flex items-center justify-center text-indigo-600"><i class="fas fa-file-invoice"></i></div>
                                                            <span class="text-xs font-bold truncate pr-4 text-slate-600"><?= esc($fileName) ?></span>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($chat['message'])): ?>
                                                <p class="text-sm font-medium leading-relaxed text-slate-600"><?= nl2br(esc((string)($chat['message'] ?? ''))) ?></p>
                                            <?php endif; ?>

                                            <div class="flex items-center gap-2 text-[9px] text-slate-400 font-black uppercase tracking-widest mt-2 italic">
                                                <?= date('H:i', strtotime($chat['created_at'])) ?>
                                            </div>
                                        </div>

                                        <!-- Actions (Right of bubble for Left bubble) -->
                                        <div class="opacity-0 group-hover:opacity-100 transition-all flex items-center gap-1 translate-x-2 group-hover:translate-x-0">
                                            <button type="button" onclick="prepareReply(<?= $chat['id'] ?>, this)" data-message="<?= esc($chat['message'], 'attr') ?>" data-sender="<?= esc($guru['nama'] ?? 'Guru BK') ?>" class="w-8 h-8 rounded-lg bg-white border border-slate-100 text-slate-400 hover:text-indigo-600 hover:shadow-lg transition-all"><i class="fas fa-reply text-[10px]"></i></button>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    <?php endif; ?>
                </form>
                <div id="scroll-anchor" class="h-4"></div>
            </div>

            <!-- Input Area -->
            <div class="bg-white border-t border-slate-50 p-4 md:p-8 flex-shrink-0">
                <!-- Recommendations -->
                <div class="max-w-4xl mx-auto">
                    <div class="flex gap-2 overflow-x-auto pb-4 scrollbar-hide mb-2">
                        <?php
                        $topics = [
                            ['Pribadi', 'fa-user', 'bg-blue-50', 'text-blue-600'],
                            ['Sosial', 'fa-users', 'bg-emerald-50', 'text-emerald-600'],
                            ['Belajar', 'fa-brain', 'bg-purple-50', 'text-purple-600'],
                            ['Karir', 'fa-briefcase', 'bg-amber-50', 'text-amber-600'],
                            ['Keluarga', 'fa-home', 'bg-rose-50', 'text-rose-600']
                        ];
                        foreach ($topics as $t): ?>
                            <button type="button" onclick="fillMessage('Assalamualaikum Pak/Bu, saya ingin berkonsultasi mengenai masalah <?= $t[0] ?> saya.', '<?= $t[0] ?>')"
                                class="flex-shrink-0 inline-flex items-center gap-2 px-4 py-2 <?= $t[2] ?> <?= $t[3] ?> rounded-xl text-[10px] font-black uppercase tracking-widest hover:scale-105 active:scale-95 transition-all shadow-sm">
                                <i class="fas <?= $t[1] ?>"></i> <?= $t[0] ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <form action="/konseling/chat/send" method="POST" id="chat-form" enctype="multipart/form-data" class="max-w-4xl mx-auto">
                    <?= csrf_field() ?>
                    <input type="hidden" name="reply_to" id="reply-to-input" value="">
                    <input type="hidden" name="category" id="category-input" value="<?= esc($kategori_aktif ?? '') ?>">
                    <input type="file" name="attachment" id="file-input" class="hidden" />

                    <!-- Floating Indicators -->
                    <div id="edit-indicator" class="hidden items-center bg-amber-50 border border-amber-100 rounded-2xl p-3 mb-3 animate-slide-up">
                        <div class="flex-1 text-[10px] font-black uppercase tracking-widest text-amber-600 italic flex items-center gap-2">
                            <span class="w-6 h-6 bg-amber-200 rounded-lg flex items-center justify-center"><i class="fas fa-pen text-[8px]"></i></span> Sedang Mengedit Pesan
                        </div>
                        <button type="button" onclick="cancelEdit()" class="w-8 h-8 rounded-full hover:bg-amber-100 text-amber-600 transition-colors"><i class="fas fa-times text-xs"></i></button>
                    </div>

                    <div id="reply-indicator" class="hidden items-center bg-indigo-50 border border-indigo-100 rounded-2xl p-4 mb-3 border-l-8 border-l-indigo-500 animate-slide-up">
                        <div class="flex-1">
                            <p class="text-[9px] font-black text-indigo-600 uppercase tracking-[2px] mb-1 italic" id="reply-sender"></p>
                            <p class="text-xs text-slate-500 font-medium truncate italic" id="reply-text"></p>
                        </div>
                        <button type="button" onclick="cancelReply()" class="w-8 h-8 rounded-full hover:bg-indigo-100 text-indigo-600 transition-colors"><i class="fas fa-times text-xs"></i></button>
                    </div>

                    <div id="attachment-preview" class="hidden items-center bg-slate-50 border border-slate-100 rounded-2xl p-3 mb-3 animate-slide-up">
                        <div class="flex-1 flex items-center gap-3">
                            <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center text-white"><i class="fas fa-file-alt"></i></div>
                            <div>
                                <p class="text-[10px] font-black text-indigo-600 tracking-wider uppercase mb-1">Lampiran Siap Dikirim</p>
                                <p class="text-xs font-bold text-slate-400 truncate max-w-xs italic" id="attachment-filename"></p>
                            </div>
                        </div>
                        <button type="button" id="remove-attachment" class="w-8 h-8 rounded-full hover:bg-rose-50 text-rose-500 transition-colors"><i class="fas fa-trash-alt text-xs"></i></button>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="button" id="attachment-button" class="w-14 h-14 bg-slate-50 hover:bg-indigo-50 text-slate-400 hover:text-indigo-600 rounded-2xl transition-all flex items-center justify-center border border-slate-100 group">
                            <i class="fas fa-paperclip text-lg group-hover:rotate-12 transition-transform"></i>
                        </button>
                        <div class="flex-1 relative">
                            <textarea name="message" id="message-input" rows="1" class="w-full bg-slate-50 border border-slate-100 rounded-3xl py-4 px-6 text-sm font-medium focus:ring-4 focus:ring-indigo-100 focus:bg-white focus:border-indigo-300 transition-all resize-none shadow-sm scrollbar-hide max-h-32" placeholder="Tanyakan sesuatu atau ceritakan keluh kesahmu..."><?= esc($pesan_otomatis ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="w-14 h-14 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl shadow-xl shadow-indigo-600/30 transition-all hover:scale-110 active:scale-95 flex items-center justify-center">
                            <i class="fas fa-paper-plane text-lg shadow-inner"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Global SweetAlert Helper
        const SwalCustom = Swal.mixin({
            customClass: {
                confirmButton: 'px-6 py-3 rounded-2xl bg-indigo-600 text-white font-bold mx-2 shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all duration-300',
                cancelButton: 'px-6 py-3 rounded-2xl bg-slate-100 text-slate-600 font-bold mx-2 hover:bg-slate-200 transition-all duration-300',
                popup: 'rounded-[16px] md:rounded-[32px] border-none shadow-2xl'
            },
            buttonsStyling: false
        });

        function confirmAction(url, message, icon = 'warning', confirmText = 'Ya, Lanjutkan!') {
            SwalCustom.fire({
                title: 'Konfirmasi',
                text: message,
                icon: icon,
                showCancelButton: true,
                confirmButtonText: confirmText,
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        didOpen: () => {
                            Swal.showLoading()
                        },
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        customClass: {
                            popup: 'rounded-3xl'
                        }
                    });
                    window.location.href = url;
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            <?php if (session()->getFlashdata('success')): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '<?= session()->getFlashdata('success') ?>',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    customClass: {
                        popup: 'rounded-[32px]'
                    }
                });
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '<?= session()->getFlashdata('error') ?>',
                    timer: 4000,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    customClass: {
                        popup: 'rounded-[32px]'
                    }
                });
            <?php endif; ?>
        });

        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('chat-container');
            const anchor = document.getElementById('scroll-anchor');
            const messageInput = document.getElementById('message-input');
            const form = document.getElementById('chat-form');
            const fileInput = document.getElementById('file-input');
            const attachBtn = document.getElementById('attachment-button');
            const attachPreview = document.getElementById('attachment-preview');
            const attachName = document.getElementById('attachment-filename');
            const removeAttach = document.getElementById('remove-attachment');

            const scrollToBottom = () => {
                anchor.scrollIntoView({ behavior: 'smooth' });
                // Fallback for some browsers
                container.scrollTop = container.scrollHeight;
            };
            
            // Multiple triggers for reliability (handling image loads)
            window.addEventListener('load', scrollToBottom);
            setTimeout(scrollToBottom, 300);
            setTimeout(scrollToBottom, 800);

            // Auto-resize textarea
            messageInput.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });

            // Attachment Logic
            attachBtn.onclick = () => fileInput.click();
            fileInput.onchange = () => {
                if (fileInput.files.length) {
                    attachName.innerText = fileInput.files[0].name;
                    attachPreview.classList.remove('hidden');
                    attachPreview.classList.add('flex');
                }
            };
            removeAttach.onclick = () => {
                fileInput.value = '';
                attachPreview.classList.add('hidden');
                attachPreview.classList.remove('flex');
            };

            // Global Functions
            window.fillMessage = (msg, cat = '') => {
                messageInput.value = msg;
                if (cat) {
                    document.getElementById('category-input').value = cat;
                }
                messageInput.dispatchEvent(new Event('input'));
                messageInput.focus();
            };

            window.prepareReply = (id, btn) => {
                const text = btn.getAttribute('data-message');
                const sender = btn.getAttribute('data-sender');
                document.getElementById('reply-to-input').value = id;
                document.getElementById('reply-sender').innerText = sender;
                document.getElementById('reply-text').innerText = text;
                document.getElementById('reply-indicator').classList.remove('hidden');
                document.getElementById('reply-indicator').classList.add('flex');
                cancelEdit();
                messageInput.focus();
            };

            window.cancelReply = () => {
                document.getElementById('reply-to-input').value = '';
                document.getElementById('reply-indicator').classList.add('hidden');
                document.getElementById('reply-indicator').classList.remove('flex');
            };

            window.prepareEdit = (id, btn) => {
                const text = btn.getAttribute('data-message');
                form.action = '/konseling/chat/edit/' + id;
                messageInput.value = text;
                document.getElementById('edit-indicator').classList.remove('hidden');
                document.getElementById('edit-indicator').classList.add('flex');
                cancelReply();
                messageInput.focus();
                messageInput.dispatchEvent(new Event('input'));
            };

            window.cancelEdit = () => {
                form.action = '/konseling/chat/send';
                messageInput.value = '';
                document.getElementById('edit-indicator').classList.add('hidden');
                document.getElementById('edit-indicator').classList.remove('flex');
                messageInput.dispatchEvent(new Event('input'));
            };

            window.updateSelectionCount = () => {
                const checked = document.querySelectorAll('.chat-checkbox:checked');
                const bulkActions = document.getElementById('bulk-delete-actions');
                const countLabel = document.getElementById('selected-count');
                if (checked.length > 0) {
                    bulkActions.classList.remove('hidden');
                    bulkActions.classList.add('flex');
                    countLabel.innerText = checked.length;
                } else {
                    bulkActions.classList.add('hidden');
                    bulkActions.classList.remove('flex');
                }
            };

            window.submitBulkDelete = () => {
                const count = document.querySelectorAll('.chat-checkbox:checked').length;
                SwalCustom.fire({
                    title: 'Konfirmasi Masal',
                    text: 'Hapus ' + count + ' pesan yang Anda pilih secara permanen?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Menghapus...',
                            didOpen: () => {
                                Swal.showLoading()
                            },
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            customClass: {
                                popup: 'rounded-3xl'
                            }
                        });
                        document.getElementById('bulk-delete-form').submit();
                    }
                });
            };
        });
    </script>
    <!-- Bottom Navigation for Mobile -->
    <?= view('components/bottom_nav') ?>

</body>

</html>