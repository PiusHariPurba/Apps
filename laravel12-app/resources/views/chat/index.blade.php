@extends('layouts.dashboard')
@section('title', 'Pesan')
@section('page-title', 'Pesan')

@push('styles')
<style>
.chat-wrap{display:grid;grid-template-columns:320px 1fr;height:calc(100vh - 130px);background:var(--white);border:1px solid var(--border);border-radius:20px;overflow:hidden;}

/* ── List panel ── */
.chat-list-panel{border-right:1px solid var(--border);display:flex;flex-direction:column;}
.chat-list-header{padding:1rem 1.25rem;border-bottom:1px solid var(--border);}
.chat-list-title{font-weight:700;font-size:.95rem;color:var(--charcoal);margin-bottom:.75rem;}
.chat-search{position:relative;}
.chat-search input{width:100%;height:36px;padding:0 10px 0 32px;border-radius:8px;border:1.5px solid var(--border);background:var(--off-white);font-family:'DM Sans',sans-serif;font-size:.8rem;outline:none;transition:border-color .2s;}
.chat-search input:focus{border-color:var(--green-bright);background:white;}
.chat-search svg{position:absolute;left:9px;top:50%;transform:translateY(-50%);opacity:.4;width:14px;height:14px;}
.chat-list-body{flex:1;overflow-y:auto;}
.chat-item{display:flex;align-items:center;gap:.875rem;padding:.875rem 1.25rem;cursor:pointer;transition:background .15s;border-bottom:1px solid rgba(214,232,222,.4);position:relative;}
.chat-item:hover{background:var(--off-white);}
.chat-item.active{background:var(--green-pale);}
.chat-item.active::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--green-deep);border-radius:0 2px 2px 0;}
.chat-item-avatar{width:44px;height:44px;border-radius:12px;background:var(--green-light);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1rem;color:var(--green-deep);flex-shrink:0;overflow:hidden;position:relative;}
.chat-item-avatar img{width:100%;height:100%;object-fit:cover;}
.online-dot{position:absolute;bottom:1px;right:1px;width:10px;height:10px;border-radius:50%;background:var(--green-bright);border:2px solid white;}
.chat-item-info{flex:1;min-width:0;}
.chat-item-name{font-weight:600;font-size:.875rem;color:var(--charcoal);margin-bottom:.15rem;}
.chat-item-preview{font-size:.77rem;color:var(--mist);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.chat-item-meta{text-align:right;flex-shrink:0;}
.chat-item-time{font-size:.7rem;color:var(--mist);margin-bottom:.25rem;}
.unread-badge{background:var(--green-deep);color:white;font-size:.65rem;font-weight:700;padding:2px 6px;border-radius:20px;display:inline-block;}

/* ── Room panel ── */
.chat-room-panel{display:flex;flex-direction:column;background:var(--off-white);}
.chat-room-header{background:var(--white);padding:.875rem 1.5rem;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:.875rem;}
.room-avatar{width:40px;height:40px;border-radius:12px;background:var(--green-light);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--green-deep);flex-shrink:0;overflow:hidden;}
.room-avatar img{width:100%;height:100%;object-fit:cover;}
.room-name{font-weight:700;font-size:.95rem;color:var(--charcoal);}
.room-sub{font-size:.75rem;color:var(--mist);}
.room-actions{margin-left:auto;display:flex;gap:.5rem;}
.room-action-btn{width:34px;height:34px;border-radius:9px;border:1.5px solid var(--border);background:var(--white);display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--slate);transition:all .2s;}
.room-action-btn:hover{border-color:var(--green-bright);color:var(--green-deep);}
.chat-messages{flex:1;overflow-y:auto;padding:1.25rem;display:flex;flex-direction:column;gap:.875rem;}
.msg-row{display:flex;align-items:flex-end;gap:.625rem;}
.msg-row.mine{flex-direction:row-reverse;}
.msg-bubble{max-width:68%;padding:.75rem 1rem;border-radius:18px;font-size:.875rem;line-height:1.6;position:relative;word-break:break-word;}
.msg-bubble.theirs{background:var(--white);color:var(--charcoal);border-radius:18px 18px 18px 4px;box-shadow:0 2px 8px rgba(0,0,0,.06);}
.msg-bubble.mine{background:var(--green-deep);color:white;border-radius:18px 18px 4px 18px;}
.msg-bubble.mine a{color:rgba(255,255,255,.8);}
.msg-time{font-size:.65rem;margin-top:.3rem;opacity:.6;}
.msg-time.theirs{text-align:left;}
.msg-time.mine{text-align:right;}
.msg-avatar-sm{width:28px;height:28px;border-radius:8px;background:var(--green-light);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.75rem;color:var(--green-deep);flex-shrink:0;overflow:hidden;}
.msg-avatar-sm img{width:100%;height:100%;object-fit:cover;}
.day-divider{text-align:center;font-size:.7rem;color:var(--mist);font-weight:600;padding:.25rem;position:relative;}
.day-divider::before,.day-divider::after{content:'';position:absolute;top:50%;width:calc(50% - 4rem);height:1px;background:var(--border);}
.day-divider::before{left:0;}
.day-divider::after{right:0;}

/* ── Input bar ── */
.chat-input-bar{background:var(--white);padding:.875rem 1.25rem;border-top:1px solid var(--border);display:flex;align-items:flex-end;gap:.75rem;}
.chat-input-wrap{flex:1;background:var(--off-white);border-radius:14px;border:1.5px solid var(--border);display:flex;align-items:flex-end;gap:.5rem;padding:.5rem .75rem;transition:border-color .2s;}
.chat-input-wrap:focus-within{border-color:var(--green-bright);background:white;}
.chat-input-wrap textarea{flex:1;border:none;background:none;resize:none;font-family:'DM Sans',sans-serif;font-size:.875rem;color:var(--charcoal);outline:none;max-height:120px;line-height:1.5;padding:.25rem 0;}
.chat-input-wrap textarea::placeholder{color:var(--mist);}
.attach-btn{width:30px;height:30px;border:none;background:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--mist);transition:color .2s;flex-shrink:0;margin-bottom:2px;}
.attach-btn:hover{color:var(--green-deep);}
.send-btn{width:44px;height:44px;border-radius:12px;background:var(--green-deep);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:white;transition:all .2s;flex-shrink:0;}
.send-btn:hover{background:var(--green-mid);transform:scale(1.05);}
.send-btn:disabled{opacity:.5;cursor:not-allowed;transform:none;}

/* ── Empty state ── */
.chat-empty{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1rem;padding:2rem;}
.chat-empty-icon{width:64px;height:64px;background:var(--green-light);border-radius:20px;display:flex;align-items:center;justify-content:center;}
.chat-empty h3{font-weight:700;font-size:1rem;color:var(--charcoal);}
.chat-empty p{font-size:.875rem;color:var(--mist);text-align:center;max-width:260px;}

/* ── File attachment preview ── */
.file-preview{display:flex;align-items:center;gap:.5rem;padding:.5rem .75rem;background:rgba(255,255,255,.15);border-radius:10px;margin-top:.5rem;font-size:.78rem;}
.file-preview a{color:white;text-decoration:underline;}
.file-preview-theirs a{color:var(--green-deep);}

/* ── Responsive ── */
@media(max-width:768px){
    .chat-wrap{grid-template-columns:1fr;height:auto;}
    .chat-list-panel{height:300px;}
    .chat-room-panel{height:calc(100vh - 450px);}
}
</style>
@endpush

@section('content')
<div class="chat-wrap">

    {{-- ── Chat List Panel ── --}}
    <div class="chat-list-panel">
        <div class="chat-list-header">
            <div class="chat-list-title">Percakapan</div>
            <div class="chat-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="chatSearchInput" placeholder="Cari percakapan..." oninput="filterChats(this.value)">
            </div>
        </div>
        <div class="chat-list-body" id="chatListBody">
            <div class="page-loader" style="padding:2rem 0;"><div class="spinner"></div></div>
        </div>
    </div>

    {{-- ── Room Panel ── --}}
    <div class="chat-room-panel" id="roomPanel">
        <div class="chat-empty" id="roomEmpty">
            <div class="chat-empty-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--green-deep)" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <h3>Pilih Percakapan</h3>
            <p>Pilih salah satu percakapan di sebelah kiri untuk mulai chatting.</p>
        </div>

        <div id="roomContent" style="display:none;flex-direction:column;height:100%;">
            <div class="chat-room-header">
                <div class="room-avatar" id="roomAvatar">?</div>
                <div>
                    <div class="room-name" id="roomName">–</div>
                    <div class="room-sub" id="roomSub">–</div>
                </div>
                <div class="room-actions">
                    <a id="roomTaskLink" href="#" class="room-action-btn" title="Lihat Proyek" style="text-decoration:none;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </a>
                </div>
            </div>

            <div class="chat-messages" id="chatMessages"></div>

            <div class="chat-input-bar">
                <input type="file" id="fileInput" style="display:none" onchange="handleFileSelect(this)">
                <div class="chat-input-wrap">
                    <button class="attach-btn" onclick="document.getElementById('fileInput').click()" title="Lampirkan file">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                    </button>
                    <textarea id="messageInput" rows="1" placeholder="Ketik pesan..." onkeydown="handleEnter(event)" oninput="autoResize(this)"></textarea>
                </div>
                <button class="send-btn" id="sendBtn" onclick="sendMessage()" title="Kirim pesan">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </button>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="initChatId" value="{{ $activeChatId ?? '' }}">
@endsection

@push('scripts')
<script>
const ME = SB.user;
let allChats   = [];
let activeChatId = null;
let pollTimer    = null;
let pendingFile  = null;

// ── Load chat list ─────────────────────────────────────────────────────────
function loadChatList() {
    SB.api('GET', '/chats').then(d => {
        allChats = d.data || [];
        renderChatList(allChats);

        // Auto-open chat from URL param
        const initId = parseInt(document.getElementById('initChatId').value);
        if (initId) {
            const chat = allChats.find(c => c.id === initId);
            if (chat) openRoom(chat);
        }
    }).catch(() => {
        document.getElementById('chatListBody').innerHTML = '<div class="empty-state" style="padding:2rem;"><p>Gagal memuat percakapan.</p></div>';
    });
}

// ── Render chat list ───────────────────────────────────────────────────────
function renderChatList(chats) {
    const body = document.getElementById('chatListBody');
    if (!chats.length) {
        body.innerHTML = `<div class="chat-empty" style="padding:2rem 1rem;">
            <div class="chat-empty-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--green-deep)" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
            <h3 style="font-size:.9rem;">Belum ada percakapan</h3>
            <p style="font-size:.78rem;">Percakapan muncul setelah kamu terima atau kirim penawaran.</p>
        </div>`;
        return;
    }

    body.innerHTML = chats.map(c => {
        const partner    = ME?.role === 'client' ? c.freelancer : c.client;
        const name       = partner?.name || 'Pengguna';
        const initial    = name[0].toUpperCase();
        const avatar     = partner?.avatar;
        const lastMsg    = c.messages?.[0];
        const preview    = lastMsg?.body || (lastMsg?.attachment ? '📎 File' : 'Mulai percakapan...');
        const unread     = c.unread_count || 0;
        const task       = c.task;
        const timeStr    = lastMsg ? fmtTime(lastMsg.created_at) : '';

        return `<div class="chat-item ${activeChatId === c.id ? 'active' : ''}" onclick="openRoom(${JSON.stringify(c).replace(/"/g,'&quot;')})" id="chatItem-${c.id}">
            <div class="chat-item-avatar">
                ${avatar ? `<img src="${avatar}" alt="${name}">` : initial}
            </div>
            <div class="chat-item-info">
                <div class="chat-item-name">${name}</div>
                <div class="chat-item-preview">${task ? `[${task.title.slice(0,20)}] ` : ''}${preview.slice(0, 45)}</div>
            </div>
            <div class="chat-item-meta">
                <div class="chat-item-time">${timeStr}</div>
                ${unread ? `<span class="unread-badge">${unread}</span>` : ''}
            </div>
        </div>`;
    }).join('');
}

// ── Filter chats ───────────────────────────────────────────────────────────
function filterChats(q) {
    if (!q.trim()) { renderChatList(allChats); return; }
    const filtered = allChats.filter(c => {
        const partner = ME?.role === 'client' ? c.freelancer : c.client;
        const name    = (partner?.name || '').toLowerCase();
        const task    = (c.task?.title || '').toLowerCase();
        return name.includes(q.toLowerCase()) || task.includes(q.toLowerCase());
    });
    renderChatList(filtered);
}

// ── Open chat room ─────────────────────────────────────────────────────────
function openRoom(chat) {
    if (typeof chat === 'string') chat = JSON.parse(chat);
    activeChatId = chat.id;

    // Update list highlight
    document.querySelectorAll('.chat-item').forEach(el => el.classList.remove('active'));
    const itemEl = document.getElementById('chatItem-' + chat.id);
    if (itemEl) itemEl.classList.add('active');

    // Update room header
    const partner  = ME?.role === 'client' ? chat.freelancer : chat.client;
    const name     = partner?.name || 'Pengguna';
    const initial  = name[0].toUpperCase();
    const avatar   = partner?.avatar;

    const avatarEl = document.getElementById('roomAvatar');
    if (avatar) avatarEl.innerHTML = `<img src="${avatar}" alt="${name}">`;
    else        avatarEl.textContent = initial;

    document.getElementById('roomName').textContent = name;
    document.getElementById('roomSub').textContent  = chat.task ? '📎 ' + chat.task.title : 'Percakapan Langsung';

    const taskLink = document.getElementById('roomTaskLink');
    taskLink.href = chat.task_id ? '/tasks/' + chat.task_id : '#';

    // Show room
    document.getElementById('roomEmpty').style.display   = 'none';
    document.getElementById('roomContent').style.display = 'flex';

    // Load messages
    loadMessages(chat.id);

    // Start polling
    if (pollTimer) clearInterval(pollTimer);
    pollTimer = setInterval(() => {
        if (activeChatId === chat.id) loadMessages(chat.id, true);
    }, 5000);

    // Update URL without reload
    window.history.replaceState({}, '', '/chat/' + chat.id);
}

// ── Load messages ──────────────────────────────────────────────────────────
let lastMsgCount = 0;
function loadMessages(chatId, silent = false) {
    SB.api('GET', '/chats/' + chatId + '/messages?per_page=50').then(d => {
        const msgs = (d.data?.data || []).reverse(); // API returns latest first, reverse for display
        if (silent && msgs.length === lastMsgCount) return; // no new messages
        lastMsgCount = msgs.length;
        renderMessages(msgs);
    }).catch(() => {
        if (!silent) document.getElementById('chatMessages').innerHTML = '<div class="empty-state"><p>Gagal memuat pesan.</p></div>';
    });
}

// ── Render messages ────────────────────────────────────────────────────────
function renderMessages(msgs) {
    const container = document.getElementById('chatMessages');
    const wasAtBottom = container.scrollHeight - container.scrollTop - container.clientHeight < 80;

    if (!msgs.length) {
        container.innerHTML = `<div class="chat-empty">
            <div class="chat-empty-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--green-deep)" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
            <h3>Belum ada pesan</h3>
            <p>Kirim pesan pertama untuk memulai percakapan.</p>
        </div>`;
        return;
    }

    let html   = '';
    let lastDay = '';

    msgs.forEach(m => {
        const isMine  = m.sender_id === ME?.id;
        const day     = fmtDay(m.created_at);
        const time    = fmtTime(m.created_at);
        const sender  = m.sender || {};
        const initial = (sender.name || '?')[0].toUpperCase();
        const avatar  = sender.avatar;

        if (day !== lastDay) {
            html   += `<div class="day-divider">${day}</div>`;
            lastDay = day;
        }

        const isImg = m.attachment && /\.(jpg|jpeg|png|webp|gif)$/i.test(m.attachment);
        let attachHtml = '';
        if (m.attachment) {
            attachHtml = isImg
                ? `<img src="${m.attachment}" style="max-width:200px;border-radius:10px;margin-top:.5rem;display:block;" alt="Gambar">`
                : `<div class="file-preview ${isMine ? '' : 'file-preview-theirs'}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
                    <a href="${m.attachment}" target="_blank">Unduh File</a>
                  </div>`;
        }

        html += `<div class="msg-row ${isMine ? 'mine' : ''}">
            ${!isMine ? `<div class="msg-avatar-sm">${avatar ? `<img src="${avatar}" alt="${sender.name}">` : initial}</div>` : ''}
            <div>
                <div class="msg-bubble ${isMine ? 'mine' : 'theirs'}">
                    ${m.body ? escHtml(m.body) : ''}
                    ${attachHtml}
                </div>
                <div class="msg-time ${isMine ? 'mine' : 'theirs'}">${time}${isMine && m.read_at ? ' · Dibaca' : ''}</div>
            </div>
        </div>`;
    });

    container.innerHTML = html;
    if (wasAtBottom || lastMsgCount <= 10) {
        container.scrollTop = container.scrollHeight;
    }
}

// ── Send message ───────────────────────────────────────────────────────────
function sendMessage() {
    if (!activeChatId) return;
    const input = document.getElementById('messageInput');
    const body  = input.value.trim();

    if (!body && !pendingFile) return;

    const btn = document.getElementById('sendBtn');
    btn.disabled = true;

    const payload = {
        body:       body || null,
        attachment: pendingFile || null,
        type:       pendingFile ? 'file' : 'text',
    };

    SB.api('POST', '/chats/' + activeChatId + '/messages', payload).then(() => {
        input.value = '';
        input.style.height = 'auto';
        pendingFile = null;
        document.getElementById('attachPreviewBar')?.remove();
        loadMessages(activeChatId);
        // Refresh chat list
        loadChatList();
    }).catch(e => {
        SB.toast(e.message || 'Gagal mengirim pesan.', 'error');
    }).finally(() => {
        btn.disabled = false;
    });
}

// ── File attachment ────────────────────────────────────────────────────────
function handleFileSelect(input) {
    const file = input.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('file', file);
    formData.append('type', 'attachment');

    SB.toast('Mengupload file...');

    fetch('/api/upload', {
        method: 'POST',
        headers: { 'Authorization': 'Bearer ' + SB.token, 'Accept': 'application/json' },
        body: formData,
    }).then(r => r.json()).then(d => {
        if (!d.success) throw new Error(d.message);
        pendingFile = d.data.url;
        SB.toast('File siap dikirim.');

        // Show preview bar
        const bar = document.createElement('div');
        bar.id    = 'attachPreviewBar';
        bar.style.cssText = 'display:flex;align-items:center;gap:.5rem;padding:.5rem .75rem;background:var(--green-pale);border-top:1px solid var(--border);font-size:.78rem;color:var(--green-deep);font-weight:600;';
        bar.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg> ${file.name} <button onclick="cancelFile()" style="margin-left:auto;background:none;border:none;cursor:pointer;color:var(--mist);font-size:1rem;">✕</button>`;
        document.querySelector('.chat-input-bar').insertAdjacentElement('beforebegin', bar);
    }).catch(e => {
        SB.toast(e.message || 'Gagal upload file.', 'error');
        input.value = '';
    });
}

function cancelFile() {
    pendingFile = null;
    document.getElementById('attachPreviewBar')?.remove();
    document.getElementById('fileInput').value = '';
}

// ── Input helpers ──────────────────────────────────────────────────────────
function handleEnter(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
    }
}

function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 120) + 'px';
}

// ── Utils ──────────────────────────────────────────────────────────────────
function fmtTime(d) {
    if (!d) return '';
    return new Date(d).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}

function fmtDay(d) {
    if (!d) return '';
    const date  = new Date(d);
    const today = new Date();
    const yesterday = new Date(today); yesterday.setDate(today.getDate() - 1);
    if (date.toDateString() === today.toDateString())     return 'Hari ini';
    if (date.toDateString() === yesterday.toDateString()) return 'Kemarin';
    return date.toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' });
}

function escHtml(s) {
    const div  = document.createElement('div');
    div.textContent = s;
    return div.innerHTML.replace(/\n/g, '<br>');
}

// ── Init ───────────────────────────────────────────────────────────────────
loadChatList();

// Cleanup on page leave
window.addEventListener('beforeunload', () => {
    if (pollTimer) clearInterval(pollTimer);
});
</script>
@endpush
