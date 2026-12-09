<?php
session_start();
require_once("permission.php");
protectPage(['Admin','Prefet','DE','DD','Comptable','library','Cyber_IT','Secretaire']);
require_once("session_check.php");
require_once("config.php");
include_once("head.php");
$me_id    = $_SESSION['id'];
$me_name  = $_SESSION['sname'].' '.$_SESSION['lname'];
$me_image = $_SESSION['image'];
?>
<?php include_once("nav.php"); ?>

<style>
/* ============================================================ */
/* CHAT LAYOUT                                                   */
/* ============================================================ */
.chat-wrapper {
    display: flex;
    height: calc(100vh - 120px);
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,0.10);
}

/* SIDEBAR LISTE */
.chat-sidebar {
    width: 300px;
    min-width: 260px;
    border-right: 1px solid #e0e0e0;
    display: flex;
    flex-direction: column;
    background: #f7f8fc;
}
.chat-sidebar-tabs {
    display: flex;
    border-bottom: 1px solid #e0e0e0;
}
.chat-tab-btn {
    flex: 1;
    padding: 12px;
    border: none;
    background: none;
    font-weight: 600;
    font-size: 13px;
    color: #888;
    cursor: pointer;
    transition: all .2s;
}
.chat-tab-btn.active {
    color: #090788;
    border-bottom: 3px solid #090788;
    background: #fff;
}
.chat-search {
    padding: 10px;
    border-bottom: 1px solid #e0e0e0;
}
.chat-search input {
    width: 100%;
    border: 1px solid #ddd;
    border-radius: 20px;
    padding: 6px 14px;
    font-size: 13px;
    outline: none;
}
.chat-list { 
    flex: 1; 
    overflow-y: auto; 
    overflow-x: hidden;
}
.chat-list::-webkit-scrollbar {
    width: 4px;
}
.chat-list::-webkit-scrollbar-track {
    background: #f0f0f0;
}
.chat-list::-webkit-scrollbar-thumb {
    background: #090788;
    border-radius: 4px;
}

.chat-item {
    display: flex;
    align-items: center;
    padding: 10px 14px;
    cursor: pointer;
    transition: background .15s;
    gap: 10px;
    border-bottom: 1px solid #f0f0f0;
}
.chat-item:hover, .chat-item.active {
    background: #eef0ff;
}
.chat-item .ci-avatar {
    width: 42px; height: 42px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    background: #090788;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: bold;
}
.chat-item .ci-info { flex: 1; min-width: 0; }
.chat-item .ci-name {
    font-weight: 600;
    font-size: 13px;
    color: #222;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.chat-item .ci-preview {
    font-size: 11px;
    color: #999;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.chat-item .ci-badge {
    background: #090788;
    color: #fff;
    border-radius: 50%;
    font-size: 10px;
    min-width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
.chat-sidebar-footer {
    padding: 10px;
    border-top: 1px solid #e0e0e0;
}

/* CHAT MAIN */
.chat-main {
    flex: 1;
    display: flex;
    flex-direction: column;
    background: #fff;
    min-width: 0;
}
.chat-header {
    display: flex;
    align-items: center;
    padding: 12px 18px;
    border-bottom: 1px solid #e0e0e0;
    background: #fff;
    gap: 12px;
    flex-shrink: 0;
}
.chat-header .ch-avatar {
    width: 40px; height: 40px;
    border-radius: 50%;
    object-fit: cover;
    background: #090788;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}
.chat-header .ch-name {
    font-weight: 700;
    font-size: 15px;
    color: #1a1a2e;
}
.chat-header .ch-sub {
    font-size: 11px;
    color: #aaa;
}

/* MESSAGES ZONE */
.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 18px 20px;
    display: flex;
    flex-direction: column;
    gap: 4px;
    background: #f9f9fb;
    min-height: 0;
}
.chat-messages::-webkit-scrollbar {
    width: 5px;
}
.chat-messages::-webkit-scrollbar-track {
    background: #f0f0f0;
}
.chat-messages::-webkit-scrollbar-thumb {
    background: #090788;
    border-radius: 5px;
}

/* DATE SEPARATOR */
.date-separator {
    text-align: center;
    font-size: 11px;
    color: #999;
    padding: 12px 0 8px;
    margin: 4px 0;
    position: relative;
}
.date-separator span {
    background: #f9f9fb;
    padding: 0 12px;
    position: relative;
    z-index: 1;
}
.date-separator::after {
    content: '';
    position: absolute;
    left: 20%;
    right: 20%;
    top: 50%;
    height: 1px;
    background: #e0e0e0;
    z-index: 0;
}
.date-separator.today span { color: #090788; font-weight: 700; }
.date-separator.today::after { background: #090788; opacity: 0.3; }

.msg-bubble {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    max-width: 72%;
}
.msg-bubble.mine { align-self: flex-end; flex-direction: row-reverse; }
.msg-bubble.other { align-self: flex-start; }
.msg-bubble img {
    width: 30px; height: 30px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
}
.msg-content { display: flex; flex-direction: column; gap: 2px; }
.msg-sender { font-size: 10px; color: #888; padding: 0 4px; }
.msg-text {
    padding: 9px 14px;
    border-radius: 18px;
    font-size: 13px;
    line-height: 1.4;
    word-break: break-word;
    max-width: 100%;
}
.msg-bubble.mine  .msg-text { background: #090788; color: #fff; border-bottom-right-radius: 4px; }
.msg-bubble.other .msg-text { background: #e8e8f0; color: #222; border-bottom-left-radius: 4px; }
.msg-time { font-size: 10px; color: #bbb; padding: 0 4px; align-self: flex-end; }

/* EMPTY STATE */
.chat-empty {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #bbb;
    gap: 12px;
}
.chat-empty i { font-size: 64px; opacity: .3; }

/* INPUT */
.chat-input-area {
    padding: 12px 16px;
    border-top: 1px solid #e0e0e0;
    display: flex;
    gap: 10px;
    align-items: center;
    background: #fff;
    flex-shrink: 0;
}
.chat-input-area input {
    flex: 1;
    border: 1px solid #ddd;
    border-radius: 24px;
    padding: 9px 18px;
    font-size: 13px;
    outline: none;
    transition: border .2s;
}
.chat-input-area input:focus { border-color: #090788; }
.btn-send {
    background: #090788;
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 40px; height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background .2s, transform .15s;
    flex-shrink: 0;
}
.btn-send:hover { background: #0012b3; transform: scale(1.08); }

/* CONVERSATION */
#chatConversation {
    flex: 1;
    display: none;
    flex-direction: column;
    min-height: 0;
}

@media (max-width: 600px) {
    .chat-sidebar { width: 100%; min-width: unset; }
    .chat-main { display: none; }
    .chat-main.active { display: flex; }
}

/* ── MODAL MEMBRES ── */
.members-modal-backdrop {
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,.45); z-index:1050;
    align-items:center; justify-content:center;
}
.members-modal-backdrop.open { display:flex; }
.members-modal {
    background:#fff; border-radius:14px; width:460px; max-width:95vw;
    max-height:85vh; display:flex; flex-direction:column;
    box-shadow:0 20px 60px rgba(0,0,0,.22); overflow:hidden;
}
.members-modal-head {
    padding:18px 22px; border-bottom:1px solid #e8e8f0;
    display:flex; align-items:center; justify-content:space-between;
    background:linear-gradient(135deg,#090788,#2d4a9e);
}
.members-modal-head h5 { color:#fff; font-size:15px; font-weight:700; margin:0; }
.members-modal-head button { background:none; border:none; color:rgba(255,255,255,.7); font-size:20px; cursor:pointer; line-height:1; }
.members-modal-head button:hover { color:#fff; }
.members-modal-body { flex:1; overflow-y:auto; padding:18px 22px; }
.members-modal-body::-webkit-scrollbar { width:4px; }
.members-modal-body::-webkit-scrollbar-thumb { background:#090788; border-radius:4px; }

.members-search {
    width:100%; border:1.5px solid #e0e0e0; border-radius:20px;
    padding:7px 14px; font-size:13px; outline:none; margin-bottom:14px;
    box-sizing:border-box; transition:border-color .15s;
}
.members-search:focus { border-color:#090788; }

.members-section-title {
    font-size:10px; font-weight:800; text-transform:uppercase;
    letter-spacing:.6px; color:#999; margin:10px 0 8px;
}
.member-row {
    display:flex; align-items:center; gap:10px;
    padding:8px 10px; border-radius:8px; margin-bottom:4px;
    transition:background .12s;
}
.member-row:hover { background:#f5f6ff; }
.member-row img {
    width:36px; height:36px; border-radius:50%; object-fit:cover; flex-shrink:0;
}
.member-row .mr-info { flex:1; min-width:0; }
.member-row .mr-name { font-size:13px; font-weight:600; color:#222; }
.member-row .mr-role { font-size:11px; color:#999; }
.member-row .mr-action {
    border:none; border-radius:6px; font-size:11.5px; font-weight:700;
    padding:5px 12px; cursor:pointer; transition:opacity .15s; flex-shrink:0;
}
.mr-action.add-btn    { background:#eef4ff; color:#090788; }
.mr-action.add-btn:hover    { background:#090788; color:#fff; }
.mr-action.remove-btn { background:#fff0f0; color:#d93025; }
.mr-action.remove-btn:hover { background:#d93025; color:#fff; }
.mr-action:disabled { opacity:.4; cursor:default; }
</style>

<div class="midde_cont">
<div class="container-fluid" style="padding:16px;">
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title"><h2><i class="fa fa-comments"></i> Messagerie</h2></div>
        </div>
    </div>

    <div class="chat-wrapper">
        <!-- ================================================ -->
        <!-- SIDEBAR                                          -->
        <!-- ================================================ -->
        <div class="chat-sidebar">
            <div class="chat-sidebar-tabs">
                <button class="chat-tab-btn active" onclick="switchTab('private')" id="tabPrivate">
                    <i class="fa fa-user"></i> Privé
                </button>
                <button class="chat-tab-btn" onclick="switchTab('group')" id="tabGroup">
                    <i class="fa fa-users"></i> All Staff
                </button>
            </div>

            <div class="chat-search">
                <input type="text" id="chatSearch" placeholder="Rechercher..." oninput="filterList()">
            </div>

            <!-- Liste privé -->
            <div class="chat-list" id="listPrivate"></div>
            <!-- Liste groupes -->
            <div class="chat-list" id="listGroup" style="display:none;"></div>


        </div>

        <!-- ================================================ -->
        <!-- ZONE PRINCIPALE                                  -->
        <!-- ================================================ -->
        <div class="chat-main">
            <!-- État vide -->
            <div class="chat-empty" id="chatEmpty">
                <i class="fa fa-comments"></i>
                <p>Sélectionnez une conversation</p>
            </div>

            <!-- Conversation -->
            <div id="chatConversation" style="flex:1; display:none; flex-direction:column; min-height:0;">
                <div class="chat-header" id="chatHeader"></div>
                <div class="chat-messages" id="chatMessages"></div>
                <div class="chat-input-area">
                    <input type="text" id="msgInput" placeholder="Écrire un message..."
                        onkeydown="if(event.key==='Enter') sendMessage()">
                    <button class="btn-send" onclick="sendMessage()">
                        <i class="fa fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ══ MODAL GESTION DES MEMBRES ══ -->
<div class="members-modal-backdrop" id="membersModalBackdrop" onclick="closeMembersModal(event)">
    <div class="members-modal">
        <div class="members-modal-head">
            <h5><i class="fa fa-users" style="margin-right:8px;"></i>Gérer les membres — <span id="membersModalGroupName"></span></h5>
            <button onclick="closeMembersModal()">&times;</button>
        </div>
        <div class="members-modal-body">
            <input class="members-search" type="text" id="membersSearch"
                   placeholder="Rechercher un membre ou un utilisateur..."
                   oninput="filterMembers()">

            <!-- Membres actuels -->
            <div class="members-section-title">Membres actuels</div>
            <div id="membersList"></div>

            <!-- Utilisateurs à ajouter -->
            <div class="members-section-title" style="margin-top:18px;">Ajouter des membres</div>
            <div id="nonMembersList"></div>
        </div>
    </div>
</div>
</div>

<script>
const ME_ID    = <?= $me_id ?>;
const ME_NAME  = <?= json_encode($me_name) ?>;
const ME_IMG   = <?= json_encode($me_image) ?>;
const API      = 'chat_api.php';
const TODAY    = new Date().toISOString().split('T')[0];

let currentTab     = 'private';
let currentWith    = null;
let currentIsGroup = false;
let lastMsgId      = 0;
let pollTimer      = null;
let allUsers       = [];
let allGroups      = [];

// ============================================================
// ONGLETS
// ============================================================
function switchTab(tab) {
    currentTab = tab;
    document.querySelectorAll('.chat-tab-btn').forEach((b,i)=>{
        b.classList.toggle('active', (tab==='private'?i===0:i===1));
    });
    document.getElementById('listPrivate').style.display = tab==='private'?'block':'none';
    document.getElementById('listGroup').style.display   = tab==='group'?'block':'none';
    
    filterList();
}

// ============================================================
// CHARGEMENT DES LISTES
// ============================================================
function loadUsers() {
    fetch(API+'?action=get_users')
        .then(r=>r.json()).then(users=>{
            allUsers = users;
            renderUserList(users);
        });
}

function loadGroups() {
    fetch(API+'?action=get_groups')
        .then(r=>r.json()).then(groups=>{
            allGroups = groups;
            renderGroupList(groups);
        });
}

function renderUserList(users) {
    const el = document.getElementById('listPrivate');
    el.innerHTML = users.map(u=>`
        <div class="chat-item ${currentWith==u.id&&!currentIsGroup?'active':''}"
             onclick="openPrivate(${u.id},'${escHtml(u.name)}','${u.image}','${escHtml(u.fonction)}')">
            <img class="ci-avatar" src="images/user/${u.image||'user.png'}"
                 onerror="this.src='images/user/user.png'" style="width:42px;height:42px;border-radius:50%;object-fit:cover;">
            <div class="ci-info">
                <div class="ci-name">${escHtml(u.name)}</div>
                <div class="ci-preview">${u.last_msg?escHtml(u.last_msg.substring(0,30))+'…':u.fonction||''}</div>
            </div>
            ${u.unread>0?`<span class="ci-badge">${u.unread}</span>`:''}
        </div>
    `).join('');
}

function renderGroupList(groups) {
    const el = document.getElementById('listGroup');
    el.innerHTML = groups.map(g=>`
        <div class="chat-item ${currentWith==g.id&&currentIsGroup?'active':''}"
             onclick="openGroup(${g.id},'${escHtml(g.name)}','${g.avatar}')">
            <div class="ci-avatar" style="width:42px;height:42px;border-radius:50%;background:#090788;color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">
                ${g.avatar}
            </div>
            <div class="ci-info">
                <div class="ci-name">${escHtml(g.name)}</div>
                <div class="ci-preview">${g.last_msg?escHtml(g.last_msg.substring(0,30))+'…':'Aucun message'}</div>
            </div>
            ${g.unread>0?`<span class="ci-badge">${g.unread}</span>`:''}
        </div>
    `).join('');
}

// ============================================================
// OUVRIR UNE CONVERSATION
// ============================================================
function openPrivate(uid, name, img, role) {
    currentWith    = uid;
    currentIsGroup = false;
    lastMsgId      = 0;
    showConversation();

    document.getElementById('chatHeader').innerHTML = `
        <img class="ch-avatar" src="images/user/${img||'user.png'}"
             onerror="this.src='images/user/user.png'" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
        <div>
            <div class="ch-name">${escHtml(name)}</div>
            <div class="ch-sub">${escHtml(role)}</div>
        </div>
    `;

    fetch(API+'?action=get_messages&with='+uid)
        .then(r=>r.json()).then(msgs=>{
            renderMessages(msgs, false);
            if(msgs.length) lastMsgId = msgs[msgs.length-1].id;
            fetch(API, {method:'POST', body: new URLSearchParams({action:'mark_read', from:uid})});
            loadUsers();
        });

    startPolling();
    document.getElementById('msgInput').focus();
    renderUserList(allUsers.map(u=>({...u, active: u.id==uid})));
}

function openGroup(gid, name, avatar) {
    currentWith    = gid;
    currentIsGroup = true;
    lastMsgId      = 0;
    showConversation();

    document.getElementById('chatHeader').innerHTML = `
        <div class="ch-avatar" style="width:40px;height:40px;border-radius:50%;background:#090788;color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;">
            ${avatar}
        </div>
        <div style="flex:1;">
            <div class="ch-name">${escHtml(name)}</div>
            <div class="ch-sub">Groupe</div>
        </div>
        <button onclick="openMembersModal(${gid},'${escHtml(name)}')"
                style="border:none;background:#eef4ff;color:#090788;border-radius:8px;padding:7px 14px;font-size:12px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:6px;flex-shrink:0;">
            <i class="fa fa-user-plus"></i> Membres
        </button>
    `;

    fetch(API+'?action=get_group_messages&group_id='+gid)
        .then(r=>r.json()).then(msgs=>{
            renderMessages(msgs, true);
            if(msgs.length) lastMsgId = msgs[msgs.length-1].id;
            loadGroups();
        });

    startPolling();
    document.getElementById('msgInput').focus();
}

function showConversation() {
    document.getElementById('chatEmpty').style.display = 'none';
    const conv = document.getElementById('chatConversation');
    conv.style.display = 'flex';
}

// ============================================================
// AFFICHER LES MESSAGES AVEC SÉPARATEURS DE DATE
// ============================================================
function renderMessages(msgs, isGroup) {
    const el = document.getElementById('chatMessages');
    let html = '';
    let lastDate = '';

    msgs.forEach(m => {
        const dateOnly = m.date_only || m.date_full || '';
        const dateLabel = getDateLabel(dateOnly);
        
        // Ajouter le séparateur si la date change
        if (dateOnly && dateOnly !== lastDate) {
            const isToday = dateOnly === TODAY;
            html += `<div class="date-separator ${isToday ? 'today' : ''}">
                <span>${dateLabel}</span>
            </div>`;
            lastDate = dateOnly;
        }
        
        html += buildBubble(m, isGroup);
    });

    el.innerHTML = html;
    setTimeout(() => { el.scrollTop = el.scrollHeight; }, 50);
}

function appendMessages(msgs, isGroup) {
    if (!msgs.length) return;
    const el = document.getElementById('chatMessages');
    const atBottom = el.scrollHeight - el.scrollTop <= el.clientHeight + 50;
    let html = '';
    let lastDate = getLastDateFromMessages(el);

    msgs.forEach(m => {
        const dateOnly = m.date_only || m.date_full || '';
        const dateLabel = getDateLabel(dateOnly);
        
        if (dateOnly && dateOnly !== lastDate) {
            const isToday = dateOnly === TODAY;
            html += `<div class="date-separator ${isToday ? 'today' : ''}">
                <span>${dateLabel}</span>
            </div>`;
            lastDate = dateOnly;
        }
        
        html += buildBubble(m, isGroup);
    });

    el.insertAdjacentHTML('beforeend', html);
    lastMsgId = msgs[msgs.length-1].id;
    if (atBottom) {
        setTimeout(() => { el.scrollTop = el.scrollHeight; }, 50);
    }
}

function getLastDateFromMessages(el) {
    const separators = el.querySelectorAll('.date-separator');
    if (separators.length > 0) {
        const last = separators[separators.length-1];
        return last.getAttribute('data-date') || '';
    }
    return '';
}

function getDateLabel(dateStr) {
    if (!dateStr) return '';
    const today = new Date().toISOString().split('T')[0];
    const yesterday = new Date(Date.now() - 86400000).toISOString().split('T')[0];
    
    if (dateStr === today) return "Aujourd'hui";
    if (dateStr === yesterday) return 'Hier';
    
    // Formater la date en français
    const d = new Date(dateStr + 'T00:00:00');
    return d.toLocaleDateString('fr-FR', { 
        weekday: 'long', 
        day: 'numeric', 
        month: 'long', 
        year: 'numeric' 
    });
}

function buildBubble(m, isGroup) {
    const isMine = parseInt(m.sender_id) === ME_ID;
    const cls    = isMine ? 'mine' : 'other';
    const img    = m.sender_image ? `images/user/${m.sender_image}` : 'images/user/user.png';
    const sender = isGroup && !isMine ? `<div class="msg-sender">${escHtml(m.sender_name)}</div>` : '';
    return `
        <div class="msg-bubble ${cls}">
            <img src="${img}" onerror="this.src='images/user/user.png'">
            <div class="msg-content">
                ${sender}
                <div class="msg-text">${escHtml(m.message)}</div>
                <div class="msg-time">${m.time}</div>
            </div>
        </div>
    `;
}

// ============================================================
// ENVOYER UN MESSAGE
// ============================================================
function sendMessage() {
    const inp = document.getElementById('msgInput');
    const msg = inp.value.trim();
    if (!msg || !currentWith) return;
    inp.value = '';

    const fd = new FormData();
    fd.append('message', msg);

    if (currentIsGroup) {
        fd.append('action', 'send_group_message');
        fd.append('group_id', currentWith);
    } else {
        fd.append('action', 'send_message');
        fd.append('to', currentWith);
    }

    fetch(API, {method:'POST', body: fd})
        .then(r=>r.json()).then(res=>{
            if (res.ok) {
                pollNow();
            }
        });
}

// Poll immédiat
function pollNow() {
    if (!currentWith) return;
    const action = currentIsGroup ? 'new_group' : 'new_private';
    const param  = currentIsGroup ? `group_id=${currentWith}` : `with=${currentWith}`;
    fetch(`${API}?action=${action}&${param}&last_id=${lastMsgId}`)
        .then(r=>r.json()).then(msgs=>{
            if (msgs.length) {
                const hadNew = msgs.some(m => parseInt(m.sender_id) !== ME_ID);
                appendMessages(msgs, currentIsGroup);
                if (!currentIsGroup && hadNew) {
                    fetch(API, {method:'POST',
                        body: new URLSearchParams({action:'mark_read', from:currentWith})});
                }
                if (hadNew) playNotif();
                loadUsers(); loadGroups();
            }
        });
}

// ============================================================
// POLLING — toutes les 2 secondes
// ============================================================
function startPolling() {
    clearInterval(pollTimer);
    pollTimer = setInterval(pollNow, 2000);
}

// ============================================================
// SON + ALERTE NOTIFICATION
// ============================================================
let audioCtx = null;
function playNotif() {
    try {
        if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        [[880, 0, 0.12], [1100, 0.13, 0.12]].forEach(([freq, start, dur]) => {
            const osc  = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.connect(gain); gain.connect(audioCtx.destination);
            osc.type = 'sine';
            osc.frequency.setValueAtTime(freq, audioCtx.currentTime + start);
            gain.gain.setValueAtTime(0.3, audioCtx.currentTime + start);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + start + dur);
            osc.start(audioCtx.currentTime + start);
            osc.stop(audioCtx.currentTime + start + dur);
        });
    } catch(e) {}

    showToast();
}

function showToast() {
    let toast = document.getElementById('chat-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'chat-toast';
        toast.style.cssText = `
            position:fixed; top:20px; right:20px; z-index:9999;
            background:#090788; color:#fff;
            padding:10px 18px; border-radius:10px;
            font-size:13px; font-weight:600;
            box-shadow:0 4px 16px rgba(0,0,0,0.2);
            display:flex; align-items:center; gap:8px;
            opacity:0; transition:opacity .3s;
            pointer-events:none;
        `;
        document.body.appendChild(toast);
    }
    toast.innerHTML = '💬 Nouveau message';
    toast.style.opacity = '1';
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => { toast.style.opacity = '0'; }, 3000);
}

// ============================================================
// BADGE NAV — mise à jour toutes les 5 secondes
// ============================================================
function updateNavBadge() {
    fetch(API+'?action=unread_count')
        .then(r=>r.json()).then(data=>{
            const badge = document.getElementById('chat-nav-badge');
            if (badge) {
                badge.textContent = data.total;
                badge.style.display = data.total > 0 ? 'flex' : 'none';
            }
        });
}
setInterval(updateNavBadge, 5000);

// ============================================================
// FILTRE RECHERCHE
// ============================================================
function filterList() {
    const q = document.getElementById('chatSearch').value.toLowerCase();
    if (currentTab === 'private') {
        renderUserList(allUsers.filter(u=>u.name.toLowerCase().includes(q)));
    } else {
        renderGroupList(allGroups.filter(g=>g.name.toLowerCase().includes(q)));
    }
}

// ============================================================
// UTILITAIRES
// ============================================================
function escHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;')
        .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ============================================================
// MODAL GESTION DES MEMBRES
// ============================================================
let _membersGroupId   = null;
let _allMembersData   = { members: [], all_users: [] };

function openMembersModal(gid, name) {
    _membersGroupId = gid;
    document.getElementById('membersModalGroupName').textContent = name;
    document.getElementById('membersSearch').value = '';
    document.getElementById('membersList').innerHTML    = '<div style="color:#bbb;font-size:13px;padding:10px;">Chargement...</div>';
    document.getElementById('nonMembersList').innerHTML = '';
    document.getElementById('membersModalBackdrop').classList.add('open');

    fetch(API + '?action=get_group_members&group_id=' + gid)
        .then(r => r.json())
        .then(data => {
            _allMembersData = data;
            renderMembersModal(data);
        });
}

function closeMembersModal(e) {
    if (e && e.target !== document.getElementById('membersModalBackdrop')) return;
    document.getElementById('membersModalBackdrop').classList.remove('open');
    _membersGroupId = null;
}

function renderMembersModal(data) {
    const memberIds = new Set(data.members.map(m => m.id));

    // ── Membres actuels
    const membersHtml = data.members.length === 0
        ? '<div style="color:#bbb;font-size:13px;padding:8px;">Aucun membre</div>'
        : data.members.map(u => `
            <div class="member-row" id="mrow-${u.id}">
                <img src="images/user/${u.image || 'user.png'}" onerror="this.src='images/user/user.png'">
                <div class="mr-info">
                    <div class="mr-name">${escHtml(u.name)}</div>
                    <div class="mr-role">${escHtml(u.fonction || '')}</div>
                </div>
                ${u.id == ME_ID ? '<span style="font-size:11px;color:#090788;font-weight:700;">Moi</span>' :
                  (_membersGroupId == 1 ? '<span style="font-size:11px;color:#bbb;">Groupe principal</span>' :
                  `<button class="mr-action remove-btn" onclick="removeMember(${u.id})">
                      <i class="fa fa-times"></i> Retirer
                  </button>`)}
            </div>
        `).join('');

    // ── Non-membres (à ajouter)
    const nonMembers = data.all_users.filter(u => !memberIds.has(u.id));
    const nonMembersHtml = nonMembers.length === 0
        ? '<div style="color:#bbb;font-size:13px;padding:8px;">Tous les utilisateurs sont déjà membres</div>'
        : nonMembers.map(u => `
            <div class="member-row" id="nmrow-${u.id}">
                <img src="images/user/${u.image || 'user.png'}" onerror="this.src='images/user/user.png'">
                <div class="mr-info">
                    <div class="mr-name">${escHtml(u.name)}</div>
                    <div class="mr-role">${escHtml(u.fonction || '')}</div>
                </div>
                <button class="mr-action add-btn" onclick="addMember(${u.id})">
                    <i class="fa fa-plus"></i> Ajouter
                </button>
            </div>
        `).join('');

    document.getElementById('membersList').innerHTML    = membersHtml;
    document.getElementById('nonMembersList').innerHTML = nonMembersHtml;
}

function addMember(uid) {
    const btn = document.querySelector(`#nmrow-${uid} .mr-action`);
    if (btn) { btn.disabled = true; btn.textContent = '...'; }

    const fd = new FormData();
    fd.append('action',   'add_member');
    fd.append('group_id', _membersGroupId);
    fd.append('user_ids[]', uid);

    fetch(API, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                // Rechargement propre
                fetch(API + '?action=get_group_members&group_id=' + _membersGroupId)
                    .then(r => r.json()).then(data => {
                        _allMembersData = data;
                        renderMembersModal(data);
                        filterMembers();
                    });
            }
        });
}

function removeMember(uid) {
    if (!confirm('Retirer ce membre du groupe ?')) return;
    const btn = document.querySelector(`#mrow-${uid} .mr-action`);
    if (btn) { btn.disabled = true; btn.textContent = '...'; }

    const fd = new FormData();
    fd.append('action',   'remove_member');
    fd.append('group_id', _membersGroupId);
    fd.append('user_id',  uid);

    fetch(API, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                fetch(API + '?action=get_group_members&group_id=' + _membersGroupId)
                    .then(r => r.json()).then(data => {
                        _allMembersData = data;
                        renderMembersModal(data);
                        filterMembers();
                    });
            }
        });
}

function filterMembers() {
    const q = document.getElementById('membersSearch').value.toLowerCase().trim();
    if (!q) { renderMembersModal(_allMembersData); return; }

    const filtered = {
        members:   _allMembersData.members.filter(u   => u.name.toLowerCase().includes(q) || (u.fonction||'').toLowerCase().includes(q)),
        all_users: _allMembersData.all_users.filter(u => u.name.toLowerCase().includes(q) || (u.fonction||'').toLowerCase().includes(q)),
    };
    renderMembersModal(filtered);
}

// Init
loadUsers();
loadGroups();
updateNavBadge();
</script>

<?php include_once("footer.php"); ?>