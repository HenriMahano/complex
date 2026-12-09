<?php
$alerts = [];

/* ==========================
   ALERTES GET (SANS SON)
   ========================== */

if (isset($_GET['activated'])) {
    $alerts[] = [
        'type'      => 'success',
        'message'   => "L'année scolaire est maintenant active.",
        'link'      => '#',
        'playSound' => false
    ];
}

if (isset($_GET['msg'])) {
    $alerts[] = [
        'type'      => 'success',
        'message'   => $_GET['msg'],
        'link'      => '#',
        'playSound' => false
    ];
}

if (isset($_GET['error'])) {
    $alerts[] = [
        'type'      => 'danger',
        'message'   => $_GET['error'],
        'link'      => '#',
        'playSound' => false
    ];
}
/* ==========================
   MESSAGES CHAT
   ========================== */

if (isset($_SESSION['id'])) {
    try {
        $pdo_alert = new PDO(
            DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME,
            DB_USER, DB_PWD,
            [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );

        $me_alert = (int)$_SESSION['id'];

        $stmt_priv = $pdo_alert->prepare("
            SELECT COUNT(*) FROM chat_messages_tb
            WHERE receiver_id = ? AND is_read = 0
        ");
        $stmt_priv->execute([$me_alert]);
        $unread_priv = (int)$stmt_priv->fetchColumn();

        $stmt_grp = $pdo_alert->prepare("
            SELECT COUNT(*)
            FROM chat_group_messages_tb gm
            JOIN chat_group_members_tb mem ON mem.group_id = gm.group_id AND mem.user_id = ?
            LEFT JOIN chat_group_reads_tb gr ON gr.group_id = gm.group_id AND gr.user_id = ?
            WHERE gm.sender_id != ?
            AND (gr.last_read IS NULL OR gm.created_at > gr.last_read)
        ");
        $stmt_grp->execute([$me_alert, $me_alert, $me_alert]);
        $unread_grp = (int)$stmt_grp->fetchColumn();

        $unread_total = $unread_priv + $unread_grp;

        if ($unread_total > 0) {
            $msg_txt = $unread_total === 1 ? "1 nouveau message" : "$unread_total nouveaux messages";
            if ($unread_priv > 0 && $unread_grp > 0)
                $msg_txt .= " ($unread_priv privé, $unread_grp groupe)";
            elseif ($unread_grp > 0)
                $msg_txt .= " dans All Staff";

            $alerts[] = [
                'type'      => 'info',
                'message'   => $msg_txt,
                'link'      => 'chat',
                'playSound' => true,
                'soundFreq' => 1100,
                'is_chat'   => true
            ];
        }
    } catch (Exception $e) {}
}

/* ==========================
   DEPENSES EN ATTENTE
   ========================== */

if (function_exists('hasRoleBtn') && hasRoleBtn(['Prefet'])
    && isset($pendingExpenses) && $pendingExpenses > 0) {
    $alerts[] = [
        'type'      => 'warning',
        'message'   => "$pendingExpenses dépense(s) en attente d'approbation",
        'link'      => 'expenses.php',
        'playSound' => false,
        'soundFreq' => 880
    ];
}

/* ==========================
   LIVRES EN RETARD
   ========================== */

if (function_exists('hasRoleBtn') && hasRoleBtn(['library']) && class_exists('library')) {
    $library   = new library();
    $lateBooks = $library->getLateBooks();
    if (count($lateBooks) > 0) {
        $alerts[] = [
            'type'      => 'danger',
            'message'   => count($lateBooks) . " livre(s) en retard de retour",
            'link'      => 'late_books.php',
            'playSound' => false,
            'soundFreq' => 600
        ];
    }
}
?>

<style>

/* ── Toast container ── */
#toast-stack {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 9999;

    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;

    pointer-events: none;
    width: 100%;
    max-width: 550px;
}

/* ── Individual toast ── */
.toast-pro {
    pointer-events: all;
    display: flex;
    align-items: stretch;

    width: 100%;
    min-width: 300px;
    max-width: 500px;

    border-radius: 10px;
    overflow: hidden;
    background: #ffffff;

    box-shadow: 0 4px 24px rgba(0,0,0,.12),
                0 1px 4px rgba(0,0,0,.08);

    border: 1px solid rgba(0,0,0,.07);

    transform: translateY(-100px);
    opacity: 0;

    animation: toastIn .45s cubic-bezier(.22,.68,0,1.2) forwards;
    transition: box-shadow .2s;
    position: relative;
}

.toast-pro:hover {
    box-shadow: 0 8px 32px rgba(0,0,0,.16);
}

/* ── Animation ── */
@keyframes toastIn {
    0% {
        transform: translateY(-120px);
        opacity: 0;
    }
    70% {
        transform: translateY(10px);
        opacity: 1;
    }
    100% {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes toastOut {
    0% {
        transform: translateY(0);
        opacity: 1;
    }
    100% {
        transform: translateY(-120px);
        opacity: 0;
    }
}

@keyframes progressShrink {
    from {
        transform: scaleX(1);
    }
    to {
        transform: scaleX(0);
    }
}

/* ── Accent bar ── */
.toast-bar {
    width: 5px;
    flex-shrink: 0;
    border-radius: 10px 0 0 10px;
}

.toast-pro.success .toast-bar { background: #1baa72; }
.toast-pro.info .toast-bar { background: #2f6de1; }
.toast-pro.warning .toast-bar { background: #e8a020; }
.toast-pro.danger .toast-bar { background: #e03a3a; }

/* ── Icon bubble ── */
.toast-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    flex-shrink: 0;
}

.toast-icon i {
    font-size: 16px;
    width: 32px;
    height: 32px;
    border-radius: 50%;

    display: flex;
    align-items: center;
    justify-content: center;
}

.toast-pro.success .toast-icon i {
    background: #e6f9f0;
    color: #1baa72;
}

.toast-pro.info .toast-icon i {
    background: #eef4ff;
    color: #2f6de1;
}

.toast-pro.warning .toast-icon i {
    background: #fff8ec;
    color: #e8a020;
}

.toast-pro.danger .toast-icon i {
    background: #fff0f0;
    color: #e03a3a;
}

/* ── Body ── */
.toast-body {
    flex: 1;
    padding: 13px 10px 13px 0;

    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 4px;
}

.toast-label {
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .7px;
    opacity: .55;
    color: #1c2333;
}

.toast-pro.success .toast-label { color: #0e6644; }
.toast-pro.info .toast-label { color: #1a5fd1; }
.toast-pro.warning .toast-label { color: #9a6000; }
.toast-pro.danger .toast-label { color: #b02020; }

.toast-text {
    font-size: 13.5px;
    font-weight: 600;
    color: #1c2333;
    line-height: 1.35;
}

.toast-link {
    font-size: 12px;
    font-weight: 700;
    margin-top: 3px;
    text-decoration: none;

    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.toast-pro.success .toast-link { color: #1baa72; }
.toast-pro.info .toast-link { color: #2f6de1; }
.toast-pro.warning .toast-link { color: #e8a020; }
.toast-pro.danger .toast-link { color: #e03a3a; }

.toast-link:hover {
    opacity: .75;
}

/* ── Close button ── */
.toast-close {
    background: none;
    border: none;
    cursor: pointer;

    width: 40px;
    height: 40px;
    min-width: 40px;

    display: flex;
    align-items: center;
    justify-content: center;

    color: #aab0c0;
    font-size: 20px;
    flex-shrink: 0;

    transition: color .15s;
}

.toast-close:hover {
    color: #555;
}

/* ── Progress bar ── */
.toast-progress {
    position: absolute;
    bottom: 0;
    left: 5px;
    right: 0;

    height: 3px;
    overflow: hidden;
}

.toast-progress-inner {
    height: 100%;
    width: 100%;
    transform-origin: left;

    animation: progressShrink 5s linear forwards;
}

.toast-pro.success .toast-progress-inner { background: #1baa72; }
.toast-pro.info .toast-progress-inner { background: #2f6de1; }
.toast-pro.warning .toast-progress-inner { background: #e8a020; }
.toast-pro.danger .toast-progress-inner { background: #e03a3a; }

</style>

<!-- Toast stack -->
<div id="toast-stack">
<?php
$labels = [
    'success' => 'Succès',
    'info'    => 'Message',
    'warning' => 'Attention',
    'danger'  => 'Alerte',
];
$icons = [
    'success' => 'fa-check',
    'info'    => 'fa-comment-dots',
    'warning' => 'fa-triangle-exclamation',
    'danger'  => 'fa-circle-exclamation',
];

// Limiter le nombre d'alertes affichées (max 5 pour ne pas surcharger)
$displayAlerts = array_slice($alerts, 0, 5);

foreach ($displayAlerts as $index => $alert):
    $type  = htmlspecialchars($alert['type']);
    $label = $labels[$alert['type']] ?? 'Info';
    $icon  = $icons[$alert['type']]  ?? 'fa-bell';
?>
<div class="toast-pro <?= $type ?>"
     id="toast-<?= $index ?>"
     data-freq="<?= (int)($alert['soundFreq'] ?? 0) ?>"
     data-playsound="<?= !empty($alert['playSound']) ? 'true' : 'false' ?>"
     data-ischat="<?= !empty($alert['is_chat']) ? 'true' : 'false' ?>"
     style="position:relative;">

    <div class="toast-bar"></div>

    <div class="toast-icon">
        <i class="fa <?= $icon ?>"></i>
    </div>

    <div class="toast-body">
        <span class="toast-label"><?= $label ?></span>
        <span class="toast-text"><?= htmlspecialchars($alert['message']) ?></span>
        <?php if (!empty($alert['link']) && $alert['link'] !== '#'): ?>
            <a class="toast-link" href="<?= htmlspecialchars($alert['link']) ?>">
                <?php if (!empty($alert['is_chat'])): ?>
                    Ouvrir la messagerie
                <?php elseif (!empty($alert['is_event']) || !empty($alert['is_holiday']) || !empty($alert['is_payment'])): ?>
                    Voir le calendrier
                <?php else: ?>
                    Voir les détails
                <?php endif; ?>
                <i class="fa fa-arrow-right" style="font-size:10px;"></i>
            </a>
        <?php endif; ?>
    </div>

    <button class="toast-close" onclick="closeToast('toast-<?= $index ?>')" aria-label="Fermer">
        &times;
    </button>

    <div class="toast-progress">
        <div class="toast-progress-inner"></div>
    </div>
</div>
<?php endforeach; ?>
</div>

<script>
function closeToast(id) {
    const toast = document.getElementById(id);
    if (!toast) return;
    toast.style.animation = 'toastOut .3s ease forwards';
    setTimeout(() => toast.remove(), 300);
}

function playBeep(freq) {
    try {
        const ctx  = new (window.AudioContext || window.webkitAudioContext)();
        const osc  = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = 'sine';
        osc.frequency.value = freq;
        gain.gain.value = 0.15;
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start();
        osc.stop(ctx.currentTime + 0.15);
    } catch(e) {}
}

function playChatBeep() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        [[880, 0, 0.12], [1100, 0.15, 0.12]].forEach(([freq, delay, dur]) => {
            const osc  = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.value = freq;
            gain.gain.setValueAtTime(0.25, ctx.currentTime + delay);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + delay + dur);
            osc.start(ctx.currentTime + delay);
            osc.stop(ctx.currentTime + delay + dur);
        });
    } catch(e) {}
}

function playAlertSound() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        [[600, 0, 0.15], [800, 0.2, 0.15]].forEach(([freq, delay, dur]) => {
            const osc  = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.value = freq;
            gain.gain.setValueAtTime(0.2, ctx.currentTime + delay);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + delay + dur);
            osc.start(ctx.currentTime + delay);
            osc.stop(ctx.currentTime + delay + dur);
        });
    } catch(e) {}
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.toast-pro').forEach((toast, i) => {
        // Sound
        if (toast.dataset.playsound === 'true') {
            setTimeout(() => {
                if (toast.dataset.ischat === 'true') {
                    playChatBeep();
                } else if (toast.dataset.isevent === 'true') {
                    playBeep(parseInt(toast.dataset.freq) || 880);
                } else if (toast.dataset.ispayment === 'true') {
                    playBeep(parseInt(toast.dataset.freq) || 1000);
                } else if (toast.dataset.isholiday === 'true') {
                    playBeep(parseInt(toast.dataset.freq) || 660);
                } else {
                    playBeep(parseInt(toast.dataset.freq) || 800);
                }
            }, 300 + i * 120);
        }
        // Auto-dismiss after 5s
        setTimeout(() => closeToast(toast.id), 5000 + i * 200);
    });

    // Clean URL params after display
    if (window.location.search) {
        history.replaceState({}, document.title,
            window.location.protocol + '//' + window.location.host + window.location.pathname);
    }
});
</script>