import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST || window.location.hostname,
    wsPort: Number(import.meta.env.VITE_REVERB_PORT || 8080),
    wssPort: Number(import.meta.env.VITE_REVERB_PORT || 443),
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME || 'http') === 'https',
    enabledTransports: ['ws', 'wss'],
});

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function decodeHtml(value) {
    const textarea = document.createElement('textarea');
    textarea.innerHTML = String(value ?? '');
    return textarea.value;
}

function initChatRoom() {
    const app = document.getElementById('chat-room-app');
    if (!app) return;

    const chatId = Number(app.dataset.chatId || 0);
    const currentUserId = Number(app.dataset.currentUserId || 0);
    const sendUrl = app.dataset.sendUrl || '';
    const deleteUrlTemplate = app.dataset.deleteUrlTemplate || '';
    const loadOlderUrl = app.dataset.loadOlderUrl || '';
    const readUrl = app.dataset.readUrl || '';
    const csrfToken =
        document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    let oldestLoadedMid = Number(app.dataset.oldestLoadedMid || 0);
    let hasMoreMessages = Number(app.dataset.hasMoreMessages || 0) === 1;

    const chatBox = app.querySelector('#chat-box');
    const chatForm = app.querySelector('#chat-form');
    const messageInput = app.querySelector('#message-input');
    const replyToInput = app.querySelector('#reply-to-mid');
    const replyPreviewBox = app.querySelector('#reply-preview-box');
    const replyPreviewAuthor = app.querySelector('#reply-preview-author');
    const replyPreviewText = app.querySelector('#reply-preview-text');
    const loadOlderBtn = app.querySelector('#load-older-btn');

    if (!chatBox || !chatForm || !messageInput || !replyToInput) return;

    const MAX_REPLY_PREVIEW = 190;
    const MAX_COLLAPSED_MESSAGE = 760;

    let noticeTimer = null;
    let cooldownTimer = null;

    const submitButton = chatForm.querySelector('button[type="submit"]');
    const submitButtonOriginalHtml = submitButton ? submitButton.innerHTML : '';
    const inputOriginalPlaceholder = messageInput.getAttribute('placeholder') || '';

    function getNoticeBox() {
        let box = app.querySelector('#chat-notice-box');

        if (!box) {
            box = document.createElement('div');
            box.id = 'chat-notice-box';
            box.className = 'mb-3 hidden rounded-xl border px-4 py-3 text-sm';

            const formWrapper = chatForm.parentElement;
            if (formWrapper) {
                formWrapper.insertBefore(box, chatForm);
            }
        }

        return box;
    }

    function showTransientNotice(message, type = 'warning', durationMs = 4500) {
        const box = getNoticeBox();
        if (!box) return;

        box.classList.remove('hidden');
        box.textContent = message;
        box.className = 'mb-3 rounded-xl border px-4 py-3 text-sm';

        if (type === 'warning') {
            box.classList.add('border-amber-500/30', 'bg-amber-500/10', 'text-amber-200');
        } else {
            box.classList.add('border-red-500/30', 'bg-red-500/10', 'text-red-200');
        }

        clearTimeout(noticeTimer);
        noticeTimer = setTimeout(() => {
            box.classList.add('hidden');
        }, durationMs);
    }

    function applyComposerCooldown(seconds) {
        if (!submitButton) return;

        clearInterval(cooldownTimer);

        let remaining = Math.max(1, Number(seconds || 0));

        messageInput.disabled = true;
        submitButton.disabled = true;

        const tick = () => {
            if (remaining <= 0) {
                messageInput.disabled = false;
                submitButton.disabled = false;
                submitButton.innerHTML = submitButtonOriginalHtml;
                messageInput.setAttribute('placeholder', inputOriginalPlaceholder);
                clearInterval(cooldownTimer);
                return;
            }

            submitButton.textContent = `Tunggu ${remaining}s`;
            messageInput.setAttribute('placeholder', 'Tunggu sebentar sebelum kirim lagi...');
            remaining -= 1;
        };

        tick();
        cooldownTimer = setInterval(tick, 1000);
    }

    function formatTimeDot(value) {
        const date = value ? new Date(value) : null;
        if (!date || Number.isNaN(date.getTime())) return '';

        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');

        return `${hours}.${minutes}`;
    }

    const fullDateFormatter = new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });

    const weekdayFormatter = new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
    });

    function truncateText(text, limit) {
        const value = String(text ?? '');
        if (value.length <= limit) return value;
        return value.slice(0, limit) + '…';
    }

    function updateLoadOlderButton() {
        if (!loadOlderBtn) return;

        loadOlderBtn.classList.toggle('hidden', !hasMoreMessages || !loadOlderUrl);

        if (hasMoreMessages && loadOlderUrl) {
            loadOlderBtn.disabled = false;
            loadOlderBtn.textContent = 'Muat pesan sebelumnya';
        } else {
            loadOlderBtn.disabled = true;
            loadOlderBtn.textContent = 'Semua pesan sudah dimuat';
        }
    }

    function scrollToBottom() {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function normalizeDate(value) {
        if (!value) return null;
        const date = new Date(value);
        return Number.isNaN(date.getTime()) ? null : date;
    }

    function getDateKey(value) {
        const date = normalizeDate(value);
        if (!date) return '';

        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function getDateLabel(value) {
        const date = normalizeDate(value);
        if (!date) return '';

        const now = new Date();
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        const target = new Date(date.getFullYear(), date.getMonth(), date.getDate());

        const diffMs = today.getTime() - target.getTime();
        const diffDays = Math.round(diffMs / 86400000);

        if (diffDays === 0) return 'Hari ini';
        if (diffDays === 1) return 'Kemarin';
        if (diffDays > 1 && diffDays < 7) {
            const dayName = weekdayFormatter.format(date);
            return dayName.charAt(0).toUpperCase() + dayName.slice(1);
        }

        return fullDateFormatter.format(date);
    }

    function buildDateSeparatorHtml(label, dateKey) {
        return `
            <div
                class="date-separator flex items-center gap-3 py-2"
                data-date-separator
                data-date-key="${dateKey}"
            >
                <div class="h-px flex-1 bg-emerald-900/60"></div>
                <div class="rounded-full border border-emerald-700/40 bg-emerald-950/60 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-emerald-300/80">
                    ${escapeHtml(label)}
                </div>
                <div class="h-px flex-1 bg-emerald-900/60"></div>
            </div>
        `;
    }

    function renderDateSeparators() {
        chatBox.querySelectorAll('[data-date-separator]').forEach((el) => el.remove());

        const rows = [...chatBox.querySelectorAll('[data-message-row]')];
        let previousDateKey = null;

        rows.forEach((row) => {
            const createdAt = row.dataset.messageCreatedAt;
            const currentDateKey = getDateKey(createdAt);

            const timeEl = row.querySelector('[data-message-time]');
            if (timeEl) {
                timeEl.textContent = formatTimeDot(createdAt);
            }

            if (!currentDateKey) return;

            if (currentDateKey !== previousDateKey) {
                row.insertAdjacentHTML(
                    'beforebegin',
                    buildDateSeparatorHtml(getDateLabel(createdAt), currentDateKey)
                );
                previousDateKey = currentDateKey;
            }
        });
    }

    function getSenderName(message, isOwn = false) {
        if (isOwn) return 'Anda';
        return message?.sender?.full_name || 'Lawan bicara';
    }

    function buildReplyPreviewHtml(message) {
        if (!message?.reply_to) return '';

        if (Number(message?.is_delete) === 1) return '';

        const reply = message.reply_to;
        const replyDeleted = Number(reply.is_delete) === 1;
        const replyAuthor =
            Number(reply.sender_id) === currentUserId
                ? 'Anda'
                : (reply?.sender?.full_name || 'Lawan bicara');

        return `
            <div class="mb-2" data-reply-preview-wrapper>
                <button
                    type="button"
                    class="block w-full rounded-xl border-l-4 border-white/50 bg-black/20 px-3 py-2 text-left text-sm transition hover:bg-black/30"
                    data-reply-preview
                    data-reply-to-mid="${reply.mid}"
                >
                    <div class="mb-1 font-semibold text-white/90">
                        ${escapeHtml(replyAuthor)}
                    </div>
                    <p
                        class="${replyDeleted ? 'italic opacity-70' : 'opacity-90'}"
                        data-reply-preview-text
                    >
                        ${
                            replyDeleted
                                ? 'Pesan ini telah dihapus'
                                : escapeHtml(truncateText(reply.message ?? '', MAX_REPLY_PREVIEW))
                        }
                    </p>
                </button>
            </div>
        `;
    }

    function buildExpandableMessageBodyHtml(message, deleted) {
        if (deleted) {
            return `
                <div data-message-body>
                    <span data-message-body-short class="italic opacity-70">
                        Pesan ini telah dihapus
                    </span>
                </div>
            `;
        }

        const fullText = String(message.message ?? '');
        const expandable = fullText.length > MAX_COLLAPSED_MESSAGE;
        const shortText = expandable
            ? truncateText(fullText, MAX_COLLAPSED_MESSAGE)
            : fullText;

        return `
            <div data-message-body>
                <span data-message-body-short>${escapeHtml(shortText)}</span>
                ${expandable ? `<span data-message-body-full class="hidden">${escapeHtml(fullText)}</span>` : ''}
            </div>
            ${
                expandable
                    ? `
                        <div>
                            <button
                                type="button"
                                class="message-expand-btn text-xs font-semibold text-emerald-300 hover:text-emerald-200"
                                data-expand-state="collapsed"
                            >
                                Baca selengkapnya
                            </button>
                        </div>
                    `
                    : ''
            }
        `;
    }

    function buildReadStatusHtml(message, isOwn) {
        if (!isOwn) return '';

        const isRead = Number(message.is_read) === 1;

        return `
            <span
                data-message-read-status
                class="${isRead ? 'text-yellow-200 drop-shadow-[0_0_6px_rgba(253,224,71,0.45)]' : 'text-white/55'}"
            >
                ✓✓
            </span>
        `;
    }

    function buildActionButtons(message, isOwn, deleted) {
        if (deleted) return '';

        let buttons = `
            <button
                type="button"
                class="reply-message-btn text-xs text-cyan-300 hover:text-cyan-200"
                data-reply-mid="${message.mid}"
            >
                Balas
            </button>
        `;

        if (isOwn) {
            buttons += `
                <button
                    type="button"
                    class="delete-message-btn text-xs text-red-300 hover:text-red-200"
                    data-mid="${message.mid}"
                >
                    Hapus
                </button>
            `;
        }

        return `
            <div class="mt-1 flex ${isOwn ? 'justify-end' : 'justify-start'} gap-3 px-1">
                ${buttons}
            </div>
        `;
    }

    function buildMessageHtml(message) {
        const isOwn = Number(message.sender_id) === currentUserId;
        const deleted = Number(message.is_delete) === 1;
        const isRead = Number(message.is_read) === 1;
        const senderName = getSenderName(message, isOwn);
        const createdAt = message.created_at ?? '';

        return `
            <div
                id="message-${message.mid}"
                class="message-row mb-4 flex ${isOwn ? 'justify-end' : 'justify-start'}"
                data-message-row
                data-message-id="${message.mid}"
                data-sender-id="${message.sender_id}"
                data-is-own="${isOwn ? 1 : 0}"
                data-is-read="${isRead ? 1 : 0}"
                data-deleted="${deleted ? 1 : 0}"
                data-replyable="${deleted ? 0 : 1}"
                data-message-author="${escapeHtml(senderName)}"
                data-message-text-raw="${deleted ? '' : escapeHtml(message.message ?? '')}"
                data-message-created-at="${escapeHtml(createdAt)}"
            >
                <div class="max-w-[82%] sm:max-w-[75%]">
                    <div class="message-bubble rounded-2xl px-4 py-3 shadow ${isOwn ? 'bg-cyan-600 text-white' : 'bg-slate-700 text-white'}">
                        ${buildReplyPreviewHtml(message)}

                        <div class="space-y-2">
                            ${buildExpandableMessageBodyHtml(message, deleted)}

                            <div class="flex items-center justify-end gap-2 text-[11px] text-white/50">
                                ${buildReadStatusHtml(message, isOwn)}
                                <span data-message-time>${formatTimeDot(createdAt)}</span>
                            </div>
                        </div>
                    </div>

                    ${buildActionButtons(message, isOwn, deleted)}
                </div>
            </div>
        `;
    }

    function appendMessage(message) {
        chatBox.insertAdjacentHTML('beforeend', buildMessageHtml(message));
        renderDateSeparators();
        scrollToBottom();
    }

    function prependMessages(messages) {
        if (!messages.length) return;

        const previousHeight = chatBox.scrollHeight;
        const previousScrollTop = chatBox.scrollTop;
        const html = messages.map(buildMessageHtml).join('');

        chatBox.insertAdjacentHTML('afterbegin', html);
        renderDateSeparators();

        const newHeight = chatBox.scrollHeight;
        chatBox.scrollTop = previousScrollTop + (newHeight - previousHeight);
    }

    function clearReplyTarget() {
        replyToInput.value = '';
        replyPreviewAuthor.textContent = '';
        replyPreviewText.textContent = '';
        replyPreviewBox.classList.add('hidden');
    }

    function setReplyTarget(row) {
        if (!row) return;
        if (Number(row.dataset.replyable) !== 1) return;

        replyToInput.value = row.dataset.messageId;
        replyPreviewAuthor.textContent = row.dataset.messageAuthor || 'Pesan dibalas';
        replyPreviewText.textContent = truncateText(
            decodeHtml(row.dataset.messageTextRaw || ''),
            MAX_REPLY_PREVIEW
        );
        replyPreviewBox.classList.remove('hidden');

        messageInput.focus();
    }

    function applyDeletedMessage(mid) {
        const row = app.querySelector(`[data-message-id="${mid}"]`);
        if (!row) return;

        row.dataset.deleted = '1';
        row.dataset.replyable = '0';
        row.dataset.messageTextRaw = '';

        const bodyShort = row.querySelector('[data-message-body-short]');
        if (bodyShort) {
            bodyShort.textContent = 'Pesan ini telah dihapus';
            bodyShort.classList.add('italic', 'opacity-70');
        }

        const bodyFull = row.querySelector('[data-message-body-full]');
        if (bodyFull) {
            bodyFull.remove();
        }

        const expandBtn = row.querySelector('.message-expand-btn');
        if (expandBtn) {
            expandBtn.remove();
        }

        const ownReplyPreviewWrapper = row.querySelector('[data-reply-preview-wrapper]');
        if (ownReplyPreviewWrapper) {
            ownReplyPreviewWrapper.remove();
        }

        row.querySelectorAll('.delete-message-btn, .reply-message-btn').forEach((button) => {
            button.remove();
        });

        if (replyToInput.value === String(mid)) {
            clearReplyTarget();
        }

        app.querySelectorAll(`[data-reply-to-mid="${mid}"]`).forEach((el) => {
            const wrapper = el.closest('[data-reply-preview-wrapper]');
            if (!wrapper) return;

            const text = wrapper.querySelector('[data-reply-preview-text]');
            if (text) {
                text.textContent = 'Pesan ini telah dihapus';
                text.classList.add('italic', 'opacity-70');
            }
        });
    }

    function applyReadMessages(messageIds = []) {
        messageIds.forEach((mid) => {
            const row = app.querySelector(`[data-message-id="${mid}"]`);
            if (!row) return;
            if (Number(row.dataset.isOwn) !== 1) return;

            row.dataset.isRead = '1';

            const status = row.querySelector('[data-message-read-status]');
            if (!status) return;

            status.textContent = '✓✓';
            status.classList.remove('text-white/40', 'text-white/55');
            status.classList.add('text-yellow-200', 'drop-shadow-[0_0_6px_rgba(253,224,71,0.45)]');
        });
    }

    async function markRoomRead() {
        if (!readUrl) return [];

        const response = await fetch(readUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            const data = await response.json().catch(() => ({}));
            throw new Error(data.message || 'Gagal menandai pesan sebagai dibaca.');
        }

        const result = await response.json();
        return result.message_ids || [];
    }

    async function sendMessage(text) {
        const payload = {
            message: text,
            reply_to_mid: replyToInput.value || null,
        };

        const response = await fetch(sendUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(payload),
        });

        if (!response.ok) {
            const data = await response.json().catch(() => ({}));
            const error = new Error(data.message || 'Gagal mengirim pesan.');
            error.status = response.status;
            error.retryAfter = Number(data.retry_after || 0);
            error.code = data.code || '';
            throw error;
        }

        const result = await response.json();
        return result.data;
    }

    async function deleteMessage(mid) {
        const response = await fetch(deleteUrlTemplate.replace('__MID__', mid), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            const data = await response.json().catch(() => ({}));
            throw new Error(data.message || 'Gagal menghapus pesan.');
        }

        return response.json();
    }

    async function fetchOlderMessages(beforeMid) {
        if (!loadOlderUrl) {
            throw new Error('Endpoint pesan lama belum tersedia.');
        }

        const response = await fetch(`${loadOlderUrl}?before_mid=${beforeMid}`, {
            method: 'GET',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            const data = await response.json().catch(() => ({}));
            throw new Error(data.message || 'Gagal memuat pesan sebelumnya.');
        }

        const result = await response.json();
        return result.data;
    }

    async function ensureMessageLoaded(targetMid) {
        if (app.querySelector(`[data-message-id="${targetMid}"]`)) {
            return true;
        }

        while (hasMoreMessages && loadOlderUrl) {
            const result = await fetchOlderMessages(oldestLoadedMid);

            prependMessages(result.messages || []);
            oldestLoadedMid = Number(result.oldest_mid || oldestLoadedMid);
            hasMoreMessages = Boolean(result.has_more);
            updateLoadOlderButton();

            if (app.querySelector(`[data-message-id="${targetMid}"]`)) {
                return true;
            }
        }

        return Boolean(app.querySelector(`[data-message-id="${targetMid}"]`));
    }

    function highlightAndScrollToMessage(targetMid) {
        const row = app.querySelector(`[data-message-id="${targetMid}"]`);
        if (!row) return false;

        row.scrollIntoView({
            behavior: 'smooth',
            block: 'center',
        });

        const bubble = row.querySelector('.message-bubble');
        if (bubble) {
            bubble.classList.add('ring-2', 'ring-emerald-400', 'ring-offset-2', 'ring-offset-black');
            setTimeout(() => {
                bubble.classList.remove('ring-2', 'ring-emerald-400', 'ring-offset-2', 'ring-offset-black');
            }, 1800);
        }

        return true;
    }

    chatForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const text = messageInput.value.trim();
        if (!text || !sendUrl) return;

        if (messageInput.disabled) return;

        if (submitButton) submitButton.disabled = true;

        try {
            const message = await sendMessage(text);
            appendMessage(message);
            messageInput.value = '';
            clearReplyTarget();
        } catch (error) {
            if (error.status === 429 && error.code === 'spam_detected') {
                const seconds = Math.max(1, Number(error.retryAfter || 5));

                showTransientNotice(
                    `${error.message} Coba lagi dalam ${seconds} detik.`,
                    'warning',
                    Math.min(Math.max(seconds * 1000, 4000), 8000)
                );

                applyComposerCooldown(seconds);
            } else {
                showTransientNotice(
                    error.message || 'Terjadi kesalahan saat mengirim pesan.',
                    'error',
                    5000
                );
            }
        } finally {
            if (submitButton && !messageInput.disabled) {
                submitButton.disabled = false;
            }
        }
    });

    if (loadOlderBtn) {
        loadOlderBtn.addEventListener('click', async () => {
            if (!hasMoreMessages || !oldestLoadedMid || !loadOlderUrl) return;

            loadOlderBtn.disabled = true;
            loadOlderBtn.textContent = 'Memuat...';

            try {
                const result = await fetchOlderMessages(oldestLoadedMid);
                prependMessages(result.messages || []);
                oldestLoadedMid = Number(result.oldest_mid || oldestLoadedMid);
                hasMoreMessages = Boolean(result.has_more);
                updateLoadOlderButton();
            } catch (error) {
                showTransientNotice(
                    error.message || 'Terjadi kesalahan saat memuat pesan sebelumnya.',
                    'error',
                    5000
                );

                loadOlderBtn.disabled = false;
                loadOlderBtn.textContent = 'Muat pesan sebelumnya';
            }
        });
    }

    document.addEventListener('click', async (event) => {
        const replyPreview = event.target.closest('[data-reply-preview]');
        if (replyPreview) {
            const targetMid = Number(replyPreview.dataset.replyToMid || 0);
            if (!targetMid) return;

            const found = await ensureMessageLoaded(targetMid);
            if (!found) {
                showTransientNotice('Pesan yang dikutip tidak ditemukan lagi.', 'error', 4000);
                return;
            }

            highlightAndScrollToMessage(targetMid);
            return;
        }

        const expandBtn = event.target.closest('.message-expand-btn');
        if (expandBtn) {
            const row = expandBtn.closest('[data-message-row]');
            if (!row) return;

            const shortEl = row.querySelector('[data-message-body-short]');
            const fullEl = row.querySelector('[data-message-body-full]');
            if (!shortEl || !fullEl) return;

            const isCollapsed = expandBtn.dataset.expandState !== 'expanded';

            if (isCollapsed) {
                shortEl.textContent = decodeHtml(fullEl.textContent || '');
                expandBtn.textContent = 'Tampilkan lebih sedikit';
                expandBtn.dataset.expandState = 'expanded';
            } else {
                shortEl.textContent = truncateText(
                    decodeHtml(row.dataset.messageTextRaw || ''),
                    MAX_COLLAPSED_MESSAGE
                );
                expandBtn.textContent = 'Baca selengkapnya';
                expandBtn.dataset.expandState = 'collapsed';
            }

            return;
        }

        const replyBtn = event.target.closest('.reply-message-btn');
        if (replyBtn) {
            const row = replyBtn.closest('[data-message-row]');
            setReplyTarget(row);
            return;
        }

        const clearBtn = event.target.closest('#clear-reply-btn');
        if (clearBtn) {
            clearReplyTarget();
            return;
        }

        const deleteBtn = event.target.closest('.delete-message-btn');
        if (!deleteBtn) return;

        const mid = deleteBtn.dataset.mid;
        if (!mid) return;
        if (!confirm('Hapus pesan ini?')) return;

        deleteBtn.disabled = true;

        try {
            await deleteMessage(mid);
            applyDeletedMessage(mid);
        } catch (error) {
            deleteBtn.disabled = false;
            showTransientNotice(
                error.message || 'Terjadi kesalahan saat menghapus pesan.',
                'error',
                5000
            );
        }
    });

    function subscribeToRoom() {
        if (!window.Echo || !chatId) {
            setTimeout(subscribeToRoom, 200);
            return;
        }

        window.Echo.private(`chat.${chatId}`)
            .listen('MessageSent', async (event) => {
                if (Number(event.message.sender_id) === currentUserId) return;

                appendMessage(event.message);

                try {
                    const messageIds = await markRoomRead();
                    applyReadMessages(messageIds);
                } catch (error) {
                    console.error(error);
                }
            })
            .listen('MessageDeleted', (event) => {
                applyDeletedMessage(event.message.mid);
            })
            .listen('MessageRead', (event) => {
                applyReadMessages(event.messageIds || []);
            });
    }

    function initSwipeReply() {
        let activeRow = null;
        let startX = 0;
        let movedX = 0;

        function resetRow() {
            if (!activeRow) return;
            activeRow.style.transition = 'transform 0.18s ease';
            activeRow.style.transform = 'translateX(0)';
            activeRow = null;
            startX = 0;
            movedX = 0;
        }

        chatBox.addEventListener('pointerdown', (event) => {
            const row = event.target.closest('[data-message-row]');
            if (!row) return;
            if (Number(row.dataset.replyable) !== 1) return;
            if (event.pointerType === 'mouse' && event.button !== 0) return;

            activeRow = row;
            startX = event.clientX;
            movedX = 0;
        });

        chatBox.addEventListener('pointermove', (event) => {
            if (!activeRow) return;

            const isOwn = Number(activeRow.dataset.isOwn) === 1;
            const rawDx = event.clientX - startX;
            const dx = isOwn ? Math.min(0, rawDx) : Math.max(0, rawDx);

            movedX = dx;

            activeRow.style.transition = 'none';
            activeRow.style.transform = `translateX(${Math.max(-80, Math.min(80, dx))}px)`;
        });

        function finishSwipe() {
            if (!activeRow) return;

            if (Math.abs(movedX) >= 60) {
                setReplyTarget(activeRow);
            }

            resetRow();
        }

        chatBox.addEventListener('pointerup', finishSwipe);
        chatBox.addEventListener('pointercancel', resetRow);
        chatBox.addEventListener('pointerleave', () => {
            if (activeRow) finishSwipe();
        });
    }

    renderDateSeparators();
    updateLoadOlderButton();
    scrollToBottom();

    markRoomRead()
        .then((messageIds) => {
            applyReadMessages(messageIds);
        })
        .catch((error) => {
            console.error(error);
        });

    subscribeToRoom();
    initSwipeReply();
}

function initOperatorInbox() {
    const inboxApp = document.getElementById('operator-inbox-app');
    if (!inboxApp) return;

    const sidebarList = inboxApp.querySelector('#operator-sidebar-list');
    if (!sidebarList) return;

    const activeChatId = Number(inboxApp.dataset.activeChatId || 0);

    function buildSidebarItem(conversation) {
        const isActive = Number(conversation.chat_id) === activeChatId;
        const unreadCount = Number(conversation.unread_messages_count || 0);
        const latestTime = conversation.latest_time || '';
        const latestPreview = conversation.latest_preview || 'Belum ada pesan';

        return `
            <a
                href="/operator/chat/${conversation.chat_id}"
                data-conversation-item
                data-chat-id="${conversation.chat_id}"
                class="block border-b border-emerald-800/30 px-6 py-4 transition-all hover:bg-emerald-800/30 ${isActive ? 'bg-emerald-500/20 border-l-4 border-l-emerald-500 shadow-inner' : ''}"
            >
                <div class="flex justify-between items-start gap-3">
                    <div class="min-w-0">
                        <div class="font-semibold text-white truncate mr-2">
                            ${escapeHtml(conversation.full_name || 'Pengguna')}
                        </div>
                        <div class="mt-1 truncate text-sm ${isActive ? 'text-emerald-100' : 'text-slate-400'}">
                            ${escapeHtml(latestPreview)}
                        </div>
                    </div>

                    <div class="flex flex-col items-end gap-1 shrink-0">
                        ${latestTime ? `<span class="text-[10px] text-emerald-400/80 font-mono">${escapeHtml(latestTime)}</span>` : ''}
                        ${unreadCount > 0 ? `<span class="min-w-[22px] rounded-full bg-emerald-500 px-2 py-0.5 text-center text-[10px] font-bold text-emerald-950">${unreadCount > 99 ? '99+' : unreadCount}</span>` : ''}
                    </div>
                </div>
            </a>
        `;
    }

    function upsertConversationItem(conversation) {
        const existing = sidebarList.querySelector(
            `[data-conversation-item][data-chat-id="${conversation.chat_id}"]`
        );

        if (existing) {
            existing.remove();
        }

        sidebarList.insertAdjacentHTML('afterbegin', buildSidebarItem(conversation));

        const emptyState = sidebarList.querySelector('#operator-empty-state');
        if (emptyState) {
            emptyState.remove();
        }
    }

    function subscribeInbox() {
        if (!window.Echo) {
            setTimeout(subscribeInbox, 200);
            return;
        }

        window.Echo.private('operators.inbox')
            .listen('OperatorInboxUpdated', (event) => {
                if (!event.conversation) return;
                upsertConversationItem(event.conversation);
            });
    }

    subscribeInbox();
}

document.addEventListener('DOMContentLoaded', () => {
    initChatRoom();
    initOperatorInbox();
});