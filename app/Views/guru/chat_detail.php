<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Chat: <?= esc($student['nama_lengkap']) ?> - E-BK Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .chat-bubble-me {
            border-radius: 24px 24px 4px 24px;
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        }
        .chat-bubble-other {
            border-radius: 24px 24px 24px 4px;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e0; }
    </style>
</head>
<body class="bg-[#f8fafc] h-screen flex flex-col overflow-hidden text-slate-700">

    <!-- Header -->
    <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 px-6 flex items-center justify-between flex-shrink-0 z-20 sticky top-0 shadow-sm">
        <div class="flex items-center space-x-4">
            <a href="/guru/dashboard" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-100 text-slate-500 hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>
            <div class="flex items-center">
                <div class="relative">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($student['nama_lengkap']) ?>&background=4f46e5&color=fff&bold=true" class="w-11 h-11 rounded-2xl shadow-md border-2 border-white">
                    <div class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full"></div>
                </div>
                <div class="ml-4">
                    <h1 class="font-bold text-slate-900 leading-none tracking-tight"><?= esc($student['nama_lengkap']) ?></h1>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest"><?= esc($student['nisn']) ?></span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span class="text-[10px] font-black text-indigo-500 uppercase tracking-widest"><?= esc($student['kelas']) ?></span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span class="text-[9px] font-bold bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-md border border-indigo-100 flex items-center gap-1">
                            <i class="fas fa-tag text-[7px] opacity-70"></i>
                            <?= esc($current_category) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <div id="bulk-delete-actions" class="hidden items-center bg-rose-50 border border-rose-100 px-4 py-2 rounded-2xl transition-all">
                <span id="selected-count" class="text-rose-600 text-xs font-black mr-3">0 Terpilih</span>
                <button type="button" onclick="submitBulkDelete()" class="bg-rose-600 hover:bg-rose-700 text-white text-[10px] font-black uppercase tracking-wider py-1.5 px-3 rounded-lg shadow-sm transition">Hapus</button>
            </div>
            
            <div class="hidden md:flex flex-col items-end">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Ruang Konseling</span>
                <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-lg border border-indigo-100">GURU BK</span>
            </div>
        </div>
    </header>

    <!-- Chat Area -->
    <main id="chat-container" class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6 custom-scrollbar bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] bg-fixed">
        <form id="bulk-delete-form" action="/guru/chat/delete-bulk" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
            
            <?php $chatMap = []; foreach($chats as $c) $chatMap[$c['id']] = $c; ?>
            <?php foreach($chats as $chat): ?>
                <?php $isMe = ($chat['sender_id'] == session()->get('guru_id') && ($chat['sender_role'] ?? 'guru') == 'guru'); ?>
                
                <?php if ($isMe): // Pesan Guru (Kanan) ?>
                    <div class="flex justify-end gap-3 mb-6 group">
                        <div class="flex flex-col items-end space-y-1">
                            <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-all duration-300 scale-90 origin-right">
                                <button type="button" onclick="prepareReply(<?= $chat['id'] ?>, this)" data-message="<?= esc($chat['message'], 'attr') ?>" data-sender="Anda" class="w-8 h-8 flex items-center justify-center bg-white text-slate-400 hover:text-indigo-600 rounded-xl shadow-sm border border-slate-100"><i class="fas fa-reply text-[10px]"></i></button>
                                <button type="button" onclick="prepareEdit(<?= $chat['id'] ?>, this)" data-message="<?= esc($chat['message'], 'attr') ?>" class="w-8 h-8 flex items-center justify-center bg-white text-slate-400 hover:text-indigo-600 rounded-xl shadow-sm border border-slate-100"><i class="fas fa-pen text-[10px]"></i></button> 
                                <button type="button" onclick="confirmAction('/guru/chat/delete/<?= $chat['id'] ?>', 'Hapus pesan ini?', 'warning', 'Ya, Hapus!')" class="w-8 h-8 flex items-center justify-center bg-white text-slate-400 hover:text-rose-600 rounded-xl shadow-sm border border-slate-100"><i class="fas fa-trash text-[10px]"></i></button>
                                <div class="ml-1 w-5 h-5 flex items-center justify-center">
                                    <input type="checkbox" name="ids[]" value="<?= $chat['id'] ?>" class="chat-checkbox w-4 h-4 text-indigo-600 rounded-lg border-slate-300 cursor-pointer focus:ring-indigo-500/20" onchange="updateSelectionCount()">
                                </div>
                            </div>
                            
                            <div class="max-w-[85%] md:max-w-[70%] lg:max-w-[60%]">
                                <div class="chat-bubble-me text-white px-5 py-3 shadow-lg shadow-indigo-600/10 border border-indigo-500/20 relative overflow-hidden">
                                    <!-- Replied Section -->
                                    <?php if (!empty($chat['reply_to']) && isset($chatMap[$chat['reply_to']])): ?>
                                        <?php $replied = $chatMap[$chat['reply_to']]; ?>
                                        <div class="bg-black/10 backdrop-blur-sm rounded-xl p-3 mb-3 border-l-4 border-white/40 text-xs">
                                            <p class="font-black text-[10px] uppercase tracking-wider text-white/60 mb-1"><?= ($replied['sender_id'] == session()->get('guru_id') && ($replied['sender_role'] ?? 'guru') == 'guru') ? 'Anda' : esc($student['nama_lengkap']) ?></p>
                                            <p class="truncate opacity-90 italic">"<?= esc($replied['message']) ?>"</p>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Attachment Section -->
                                    <?php if (!empty($chat['attachment_url'])): ?>
                                        <div class="mb-3">
                                            <?php
                                                $imgSrc = (filter_var($chat['attachment_url'], FILTER_VALIDATE_URL) ? $chat['attachment_url'] : base_url($chat['attachment_url']));
                                                $fileName = $chat['attachment_name'] ?? 'File Lampiran';
                                                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                                $isImg = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                                            ?>
                                            <?php if ($isImg): ?>
                                                <img src="<?= esc($imgSrc, 'attr') ?>" class="rounded-xl max-h-64 md:max-h-80 w-full object-cover border border-white/20 cursor-pointer hover:opacity-90 transition-opacity" onclick="window.open(this.src)">
                                            <?php else: ?>
                                                <a href="<?= esc($imgSrc, 'attr') ?>" target="_blank" class="flex items-center gap-3 bg-white/10 p-3 rounded-xl hover:bg-white/20 transition-all border border-white/10 group/file">
                                                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center group-hover/file:scale-110 transition-transform">
                                                        <i class="fas fa-file-invoice text-lg"></i>
                                                    </div>
                                                    <div class="min-w-0 flex-1">
                                                        <p class="text-[10px] font-black uppercase tracking-wider text-white/60">Unduh Dokumen</p>
                                                        <p class="text-xs truncate font-bold"><?= esc($fileName) ?></p>
                                                    </div>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <p class="text-sm leading-relaxed whitespace-pre-wrap font-medium"><?= esc($chat['message']) ?></p>
                                    
                                    <div class="flex items-center justify-end gap-2 text-[9px] font-black uppercase tracking-tighter text-white/50 mt-2">
                                        <?php if(!empty($chat['updated_at']) && $chat['updated_at'] != $chat['created_at']): ?>
                                            <span class="italic underline decoration-white/20">Diedit</span>
                                            <span class="opacity-30">&bull;</span>
                                        <?php endif; ?>
                                        <?= date('H:i', strtotime($chat['created_at'])) ?>
                                        <?php if($chat['is_read']): ?>
                                            <i class="fas fa-check-double text-blue-300 ml-1"></i>
                                        <?php else: ?>
                                            <i class="fas fa-check ml-1"></i>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: // Pesan Siswa (Kiri) ?>
                    <div class="flex justify-start gap-3 mb-6 group">
                        <div class="flex flex-col items-start space-y-1">
                             <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-all duration-300 scale-90 origin-left">
                                <button type="button" onclick="prepareReply(<?= $chat['id'] ?>, this)" data-message="<?= esc($chat['message'], 'attr') ?>" data-sender="<?= esc($student['nama_lengkap'], 'attr') ?>" class="w-8 h-8 flex items-center justify-center bg-white text-slate-400 hover:text-indigo-600 rounded-xl shadow-sm border border-slate-100"><i class="fas fa-reply text-[10px]"></i></button>
                            </div>

                            <div class="flex items-end gap-3 max-w-[85%] md:max-w-[70%] lg:max-w-[60%]">
                                <div class="chat-bubble-other bg-white text-slate-800 px-5 py-3 shadow-md border border-slate-100 relative">
                                    <p class="text-[9px] font-black text-indigo-500 uppercase tracking-widest mb-1.5"><?= esc($student['nama_lengkap']) ?></p>
                                    
                                    <!-- Replied Section -->
                                    <?php if (!empty($chat['reply_to']) && isset($chatMap[$chat['reply_to']])): ?>
                                        <?php $replied = $chatMap[$chat['reply_to']]; ?>
                                        <div class="bg-slate-50 rounded-xl p-3 mb-3 border-l-4 border-indigo-500 text-xs shadow-inner">
                                            <p class="font-black text-[10px] uppercase tracking-wider text-indigo-600/60 mb-1"><?= ($replied['sender_id'] == session()->get('guru_id') && ($replied['sender_role'] ?? 'guru') == 'guru') ? 'Anda' : esc($student['nama_lengkap']) ?></p>
                                            <p class="truncate text-slate-500 font-medium italic">"<?= esc($replied['message']) ?>"</p>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Attachment Section -->
                                    <?php if (!empty($chat['attachment_url'])): ?>
                                        <div class="mb-3">
                                            <?php
                                                $imgSrc = (filter_var($chat['attachment_url'], FILTER_VALIDATE_URL) ? $chat['attachment_url'] : base_url($chat['attachment_url']));
                                                $fileName = $chat['attachment_name'] ?? 'File Siswa';
                                                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                                $isImg = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                                            ?>
                                            <?php if ($isImg): ?>
                                                <img src="<?= esc($imgSrc, 'attr') ?>" class="rounded-xl max-h-64 md:max-h-80 w-full object-cover border border-slate-100 cursor-pointer hover:opacity-90 transition-opacity" onclick="window.open(this.src)">
                                            <?php else: ?>
                                                <a href="<?= esc($imgSrc, 'attr') ?>" target="_blank" class="flex items-center gap-3 bg-slate-50 p-3 rounded-xl hover:bg-slate-100 transition-all border border-slate-200 group/file">
                                                    <div class="w-10 h-10 bg-indigo-50 text-indigo-500 rounded-lg flex items-center justify-center group-hover/file:scale-110 transition-transform">
                                                        <i class="fas fa-file-arrow-down text-lg"></i>
                                                    </div>
                                                    <div class="min-w-0 flex-1">
                                                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">Unduh Dokumen</p>
                                                        <p class="text-xs truncate font-bold text-slate-700"><?= esc($fileName) ?></p>
                                                    </div>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <p class="text-sm leading-relaxed whitespace-pre-wrap font-medium"><?= esc($chat['message']) ?></p>
                                    <div class="text-right text-[9px] font-black text-slate-300 mt-2 uppercase tracking-tight">
                                        <?= date('H:i', strtotime($chat['created_at'])) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </form>
        <div id="scroll-anchor" class="h-4"></div>
    </main>

    <!-- Input Area -->
    <footer class="bg-white border-t border-slate-200 p-4 md:p-6 shadow-[0_-10px_20px_rgba(0,0,0,0.02)] z-30">
        
        <!-- Reply Indicator -->
        <div id="reply-indicator" class="hidden items-center bg-indigo-50 border-l-4 border-indigo-600 rounded-2xl px-5 py-3 mb-4 shadow-sm animate-in slide-in-from-bottom-2 duration-300">
            <div class="flex-1 min-w-0">
                <p class="text-[10px] font-black text-indigo-600 uppercase tracking-widest mb-0.5" id="reply-sender"></p>
                <p class="text-xs font-medium text-slate-500 truncate" id="reply-text"></p>
            </div>
            <button type="button" onclick="cancelReply()" class="w-8 h-8 flex items-center justify-center bg-white text-rose-500 rounded-xl hover:bg-rose-50 transition-colors ml-3"><i class="fas fa-times"></i></button>
        </div>

        <!-- Edit Indicator -->
        <div id="edit-indicator" class="hidden items-center bg-amber-50 border-l-4 border-amber-500 rounded-2xl px-5 py-3 mb-4 shadow-sm animate-in slide-in-from-bottom-2 duration-300">
            <div class="flex-1">
                <p class="text-[10px] font-black text-amber-600 uppercase tracking-widest mb-0.5"><i class="fas fa-pen mr-1"></i> Mode Perbaikan Pesan</p>
                <p class="text-xs font-medium text-slate-500 text-sm">Silakan ubah pesan yang telah Anda kirim sebelumnya.</p>
            </div>
            <button type="button" onclick="cancelEdit()" class="w-8 h-8 flex items-center justify-center bg-white text-amber-600 rounded-xl hover:bg-amber-100 transition-colors ml-3"><i class="fas fa-times"></i></button>
        </div>

        <form id="chat-form" action="/guru/chat/reply" method="POST" enctype="multipart/form-data" class="max-w-5xl mx-auto flex flex-col gap-3">
            <?= csrf_field() ?>
            <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
            <input type="hidden" name="reply_to" id="reply-to-input" value="">
            <input type="file" name="attachment" id="file-input" class="hidden" />

            <!-- Attachment Preview --> 
            <div id="attachment-preview" class="hidden items-center bg-emerald-50 border border-emerald-100 rounded-2xl px-4 py-2 ring-2 ring-emerald-500/10 mb-1">
                <div class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-file-circle-check text-sm"></i>
                </div>
                <div class="flex-1 mx-3 min-w-0">
                    <p class="text-[10px] font-black text-emerald-600 tracking-wider uppercase leading-none mb-1">Lampiran Terpilih</p>
                    <p class="text-xs font-bold text-slate-700 truncate" id="attachment-filename"></p>
                </div>
                <button type="button" id="remove-attachment" class="w-7 h-7 flex items-center justify-center text-rose-500 hover:bg-rose-50 rounded-lg transition-colors">
                    <i class="fas fa-trash-can text-sm"></i> 
                </button>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" id="attachment-button" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-slate-100 text-slate-500 hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                    <i class="fas fa-paperclip text-lg"></i>
                </button>
                
                <div class="flex-1 bg-slate-50 border border-slate-200 rounded-[24px] px-6 py-1 focus-within:ring-4 focus-within:ring-indigo-500/10 focus-within:bg-white focus-within:border-indigo-500 transition-all duration-300">
                    <textarea name="message" id="message-input" rows="1" class="w-full bg-transparent border-none focus:ring-0 text-slate-800 placeholder-slate-400 font-medium text-sm py-4 resize-none max-h-40 custom-scrollbar" placeholder="Berikan saran atau tanggapan..." autofocus></textarea>
                </div>

                <button type="submit" class="w-14 h-14 flex items-center justify-center rounded-[20px] bg-indigo-600 text-white hover:bg-indigo-700 shadow-lg shadow-indigo-600/30 transition-all active:scale-[0.9] hover:rotate-3 group">
                    <i class="fas fa-paper-plane group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
                </button>
            </div>
            
            <p class="text-[9px] text-center text-slate-400 font-bold uppercase tracking-[2px] mt-2 opacity-50">Sistem Konseling Digital &bull; Privasi Terjamin</p>
        </form>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Global SweetAlert Helper
        const SwalCustom = Swal.mixin({
            customClass: {
                confirmButton: 'px-6 py-3 rounded-2xl bg-indigo-600 text-white font-bold mx-2 shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all duration-300',
                cancelButton: 'px-6 py-3 rounded-2xl bg-slate-100 text-slate-600 font-bold mx-2 hover:bg-slate-200 transition-all duration-300',
                popup: 'rounded-[32px] border-none shadow-2xl'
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
                        didOpen: () => { Swal.showLoading() },
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        customClass: { popup: 'rounded-3xl' }
                    });
                    window.location.href = url;
                }
            });
        }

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

        const chatContainer = document.getElementById('chat-container');
        const scrollAnchor = document.getElementById('scroll-anchor');
        const messageInput = document.getElementById('message-input');
        
        function scrollToBottom() {
            scrollAnchor.scrollIntoView({ behavior: 'smooth' });
        }

        window.onload = scrollToBottom;

        // Auto resize textarea logic
        messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            const newHeight = Math.min(this.scrollHeight, 160);
            this.style.height = newHeight + 'px';
        }, false);

        function prepareEdit(id, btn) {
            const text = btn.getAttribute('data-message');
            const form = document.getElementById('chat-form');
            const indicator = document.getElementById('edit-indicator');
            cancelReply();
            form.action = '/guru/chat/edit/' + id;
            messageInput.value = text;
            indicator.classList.remove('hidden');
            indicator.classList.add('flex');
            messageInput.focus();
            messageInput.dispatchEvent(new Event('input'));
        }

        function cancelEdit() {
            const form = document.getElementById('chat-form');
            const indicator = document.getElementById('edit-indicator');
            form.action = '/guru/chat/reply';
            messageInput.value = '';
            indicator.classList.add('hidden');
            indicator.classList.remove('flex');
            messageInput.style.height = 'auto';
        }

        function prepareReply(id, btn) {
            const text = btn.getAttribute('data-message');
            const senderName = btn.getAttribute('data-sender');
            cancelEdit();
            document.getElementById('reply-to-input').value = id;
            document.getElementById('reply-sender').innerText = 'Balas Ke: ' + senderName;
            document.getElementById('reply-text').innerText = text;
            const ri = document.getElementById('reply-indicator');
            ri.classList.remove('hidden');
            ri.classList.add('flex');
            messageInput.focus();
        }

        function cancelReply() {
            document.getElementById('reply-to-input').value = '';
            const ri = document.getElementById('reply-indicator');
            ri.classList.add('hidden');
            ri.classList.remove('flex');
        }

        function updateSelectionCount() {
            const checkboxes = document.querySelectorAll('.chat-checkbox:checked');
            const count = checkboxes.length;
            const actionContainer = document.getElementById('bulk-delete-actions');
            const countLabel = document.getElementById('selected-count');

            if (count > 0) {
                actionContainer.classList.remove('hidden');
                actionContainer.classList.add('flex');
                countLabel.innerText = count + ' Pesan Terpilih';
            } else {
                actionContainer.classList.add('hidden');
                actionContainer.classList.remove('flex');
            }
        }

        function submitBulkDelete() {
            const count = document.querySelectorAll('.chat-checkbox:checked').length;
            SwalCustom.fire({
                title: 'Konfirmasi Masal',
                text: 'Hapus ' + count + ' pesan yang Anda pilih secara permanen?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus Semua!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menghapus...',
                        didOpen: () => { Swal.showLoading() },
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        customClass: { popup: 'rounded-3xl' }
                    });
                    document.getElementById('bulk-delete-form').submit();
                }
            });
        }

        // Attachment Controls
        const attachmentButton = document.getElementById('attachment-button');
        const fileInput = document.getElementById('file-input');
        const attachmentPreview = document.getElementById('attachment-preview');
        const attachmentFilename = document.getElementById('attachment-filename');
        const removeAttachmentButton = document.getElementById('remove-attachment');

        attachmentButton.addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                attachmentFilename.textContent = fileInput.files[0].name;
                attachmentPreview.classList.remove('hidden');
                attachmentPreview.classList.add('flex');
                messageInput.placeholder = "Tambahkan keterangan file...";
            }
        });

        removeAttachmentButton.addEventListener('click', () => {
            fileInput.value = '';
            attachmentPreview.classList.add('hidden');
            attachmentPreview.classList.remove('flex');
            messageInput.placeholder = "Berikan saran atau tanggapan...";
        });

        document.getElementById('chat-form').addEventListener('submit', function(e) {
            if (messageInput.value.trim() === '' && fileInput.files.length === 0) {
                e.preventDefault();
            }
        });
    </script>

    <!-- Bottom Navigation for Mobile (Guru) -->
    <?= view('components/guru_bottom_nav') ?>

</body>
</html>