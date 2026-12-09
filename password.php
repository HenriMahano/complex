<?php
session_start();
require_once("permission.php");
protectPage(['Prefet','DE','DD','Comptable','Admin','library', 'Cyber_IT','Secretaire']);
require_once("session_check.php");
require_once("config.php");
$userObj = new User();

if (!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }
$user = $userObj->getUserById($_SESSION['id']);

$forcedChange = !empty($_SESSION['force_password_change']);

include_once("head.php");
include_once("nav.php");
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72; --gold:#e8a020; --red:#e03a3a;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef;
    --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    padding:22px 32px 18px;
    background:var(--card); border-bottom:1px solid var(--border);
    margin-bottom:32px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }

.pwd-wrap { max-width:480px; margin:0 auto; padding:0 16px 40px; }

/* Bandeau "changement requis" */
.force-banner {
    background:#fff8ec; border:1px solid #f0c060; border-radius:10px;
    padding:14px 16px; margin-bottom:20px;
    display:flex; align-items:flex-start; gap:10px;
    font-size:13px; color:#7a5000;
}
.force-banner i { font-size:18px; color:var(--gold); margin-top:1px; flex-shrink:0; }
.force-banner strong { display:block; margin-bottom:2px; color:#5c3d00; }

.pwd-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:16px; overflow:hidden;
    box-shadow:0 4px 24px rgba(26,39,68,.08);
}

.pwd-card-header {
    background:linear-gradient(135deg,var(--navy) 0%,#2d4a9e 100%);
    padding:28px 28px 24px; text-align:center;
}
.pwd-avatar {
    width:64px; height:64px; border-radius:50%;
    background:rgba(255,255,255,.12);
    border:2px solid rgba(255,255,255,.2);
    display:flex; align-items:center; justify-content:center;
    font-size:24px; font-weight:800; color:#fff;
    margin:0 auto 14px; letter-spacing:-.5px;
}
.pwd-name { font-size:17px; font-weight:800; color:#fff; margin:0 0 4px; }
.pwd-role {
    display:inline-block; background:rgba(47,109,225,.3);
    color:rgba(255,255,255,.85); border:1px solid rgba(47,109,225,.4);
    border-radius:20px; padding:3px 14px;
    font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:.4px;
}

.pwd-card-body { padding:28px; }

.field-group { margin-bottom:18px; }
.field-label {
    font-size:11px; font-weight:700; text-transform:uppercase;
    letter-spacing:.5px; color:var(--muted); display:block; margin-bottom:5px;
}
.field-wrap { position:relative; }
.field-control {
    width:100%; padding:10px 40px 10px 13px;
    border:1.5px solid var(--border); border-radius:7px;
    font-size:14px; color:var(--text); background:#fff;
    outline:none; transition:border-color .15s, box-shadow .15s;
    box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.14); }

.toggle-pwd {
    position:absolute; right:12px; top:50%;
    transform:translateY(-50%);
    background:none; border:none; cursor:pointer;
    color:var(--muted); font-size:14px; padding:0;
}
.toggle-pwd:hover { color:var(--accent); }

.divider { border:none; border-top:1px solid var(--border); margin:20px 0; }

/* ── Strength meter ── */
.strength-wrap { margin-top:10px; }
.strength-track {
    display:flex; gap:4px; margin-bottom:8px;
}
.strength-seg {
    height:5px; flex:1; border-radius:99px; background:#edf0f7;
    transition:background .2s;
}
.strength-label {
    font-size:11px; font-weight:700; text-transform:uppercase;
    letter-spacing:.5px; color:var(--muted);
}
.strength-label.lvl-1 { color:var(--red); }
.strength-label.lvl-2 { color:var(--gold); }
.strength-label.lvl-3 { color:#2f6de1; }
.strength-label.lvl-4,
.strength-label.lvl-5 { color:var(--green); }

/* ── Checklist ── */
.req-list {
    list-style:none; padding:0; margin:12px 0 0;
    display:grid; grid-template-columns:1fr 1fr; gap:6px 12px;
}
.req-item {
    display:flex; align-items:center; gap:6px;
    font-size:12px; color:var(--muted); transition:color .15s;
}
.req-item i {
    font-size:12px; width:14px; text-align:center;
    color:#cfd4e0; transition:color .15s;
}
.req-item.ok { color:var(--text); }
.req-item.ok i { color:var(--green); }

.btn-submit {
    width:100%; padding:12px;
    background:var(--accent); color:#fff;
    border:none; border-radius:8px;
    font-size:14px; font-weight:700; cursor:pointer;
    display:flex; align-items:center; justify-content:center; gap:8px;
    transition:opacity .15s, background .15s;
}
.btn-submit:hover:not(:disabled) { opacity:.88; }
.btn-submit:disabled { background:#cfd4e0; cursor:not-allowed; }

.match-msg {
    font-size:12px; margin-top:6px; display:none;
}
.match-msg.show { display:block; }
.match-msg.ok   { color:var(--green); }
.match-msg.bad  { color:var(--red); }

.info-box {
    background:#eef4ff; border:1px solid #c5d5f8;
    border-radius:8px; padding:12px 14px;
    font-size:12.5px; color:var(--navy);
    margin-bottom:20px; display:flex; align-items:flex-start; gap:8px;
}
.info-box i { color:var(--accent); margin-top:1px; flex-shrink:0; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <h1><i class="fa fa-lock" style="color:var(--accent);margin-right:10px;"></i>Mot de passe</h1>
        <span>Modifier votre mot de passe de connexion</span>
    </div>
    <div class="pwd-wrap">

        <?php if ($forcedChange): ?>
        <div class="force-banner">
            <i class="fa fa-shield"></i>
            <div>
                <strong>Changement de mot de passe requis</strong>
                Pour la sécurité de votre compte, vous devez définir un nouveau mot de passe avant de continuer.
            </div>
        </div>
        <?php endif; ?>

        <div class="pwd-card">

            <div class="pwd-card-header">
                <div class="pwd-avatar" id="avatarEl"></div>
                <div class="pwd-name"><?= htmlspecialchars($user['user_fname'].' '.$user['user_lname']) ?></div>
                <span class="pwd-role"><?= htmlspecialchars($user['fonction'] ?? '') ?></span>
            </div>

            <div class="pwd-card-body">

                <div class="info-box">
                    <i class="fa fa-info-circle"></i>
                    Votre mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.
                </div>

                <form action="userprocess" method="post" id="pwdForm">
                    <input type="hidden" name="id" value="<?= $user['id'] ?>">

                    <div class="field-group">
                        <label class="field-label">Mot de passe actuel</label>
                        <div class="field-wrap">
                            <input type="password" name="old" class="field-control"
                                   placeholder="••••••••" required id="f1">
                            <button type="button" class="toggle-pwd" onclick="togglePwd('f1',this)">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <hr class="divider">

                    <div class="field-group">
                        <label class="field-label">Nouveau mot de passe</label>
                        <div class="field-wrap">
                            <input type="password" name="pwd" class="field-control"
                                   placeholder="••••••••" required id="f2" autocomplete="new-password">
                            <button type="button" class="toggle-pwd" onclick="togglePwd('f2',this)">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>

                        <!-- Indicateur de force -->
                        <div class="strength-wrap">
                            <div class="strength-track">
                                <div class="strength-seg" data-seg="1"></div>
                                <div class="strength-seg" data-seg="2"></div>
                                <div class="strength-seg" data-seg="3"></div>
                                <div class="strength-seg" data-seg="4"></div>
                                <div class="strength-seg" data-seg="5"></div>
                            </div>
                            <span class="strength-label" id="strengthLabel">Saisissez un mot de passe</span>

                            <ul class="req-list">
                                <li class="req-item" data-req="length"><i class="fa fa-circle-o"></i> 8 caractères minimum</li>
                                <li class="req-item" data-req="upper"><i class="fa fa-circle-o"></i> Une majuscule</li>
                                <li class="req-item" data-req="lower"><i class="fa fa-circle-o"></i> Une minuscule</li>
                                <li class="req-item" data-req="digit"><i class="fa fa-circle-o"></i> Un chiffre</li>
                                <li class="req-item" data-req="symbol" style="grid-column:span 2;"><i class="fa fa-circle-o"></i> Un caractère spécial (!@#$…)</li>
                            </ul>
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Confirmer le mot de passe</label>
                        <div class="field-wrap">
                            <input type="password" name="copass" class="field-control"
                                   placeholder="••••••••" required id="f3" autocomplete="new-password">
                            <button type="button" class="toggle-pwd" onclick="togglePwd('f3',this)">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                        <div class="match-msg" id="matchMsg"></div>
                    </div>

                    <button type="submit" name="change" class="btn-submit" id="submitBtn" disabled>
                        <i class="fa fa-check"></i> Mettre à jour le mot de passe
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
</div>

<script>
const fn = <?= json_encode($user['user_fname']) ?>;
const ln = <?= json_encode($user['user_lname']) ?>;
document.getElementById('avatarEl').textContent = (fn.charAt(0) + ln.charAt(0)).toUpperCase();

function togglePwd(id, btn) {
    const inp = document.getElementById(id);
    const isText = inp.type === 'text';
    inp.type = isText ? 'password' : 'text';
    btn.querySelector('i').className = isText ? 'fa fa-eye' : 'fa fa-eye-slash';
}

/* ── Évaluation de la force du mot de passe ── */
const pwdInput   = document.getElementById('f2');
const confInput  = document.getElementById('f3');
const oldInput   = document.getElementById('f1');
const submitBtn  = document.getElementById('submitBtn');
const matchMsg   = document.getElementById('matchMsg');
const strengthLabel = document.getElementById('strengthLabel');
const segs = document.querySelectorAll('.strength-seg');

const colors = {
    1: '#e03a3a',
    2: '#e8a020',
    3: '#2f6de1',
    4: '#1baa72',
    5: '#1baa72'
};
const labels = {
    0: 'Saisissez un mot de passe',
    1: 'Très faible',
    2: 'Faible',
    3: 'Moyen',
    4: 'Fort',
    5: 'Très fort'
};

function checkRequirements(value) {
    return {
        length: value.length >= 8,
        upper:  /[A-Z]/.test(value),
        lower:  /[a-z]/.test(value),
        digit:  /[0-9]/.test(value),
        symbol: /[^A-Za-z0-9]/.test(value)
    };
}

function updateStrength() {
    const value = pwdInput.value;
    const reqs  = checkRequirements(value);
    const score = Object.values(reqs).filter(Boolean).length;

    // Segments
    segs.forEach((seg, i) => {
        seg.style.background = (i < score && value.length > 0) ? colors[score] : '#edf0f7';
    });

    // Label
    strengthLabel.textContent = labels[value.length === 0 ? 0 : score];
    strengthLabel.className = 'strength-label' + (value.length > 0 ? ' lvl-' + score : '');

    // Checklist
    Object.keys(reqs).forEach(key => {
        const item = document.querySelector('.req-item[data-req="' + key + '"]');
        const icon = item.querySelector('i');
        if (reqs[key]) {
            item.classList.add('ok');
            icon.className = 'fa fa-check-circle';
        } else {
            item.classList.remove('ok');
            icon.className = 'fa fa-circle-o';
        }
    });

    return score === 5;
}

function updateMatch() {
    if (!confInput.value) {
        matchMsg.classList.remove('show', 'ok', 'bad');
        return false;
    }
    const match = pwdInput.value === confInput.value;
    matchMsg.textContent = match ? '✓ Les mots de passe correspondent' : '✗ Les mots de passe ne correspondent pas';
    matchMsg.className = 'match-msg show ' + (match ? 'ok' : 'bad');
    return match;
}

function updateSubmit() {
    const strongEnough = updateStrength();
    const matches = updateMatch();
    submitBtn.disabled = !(strongEnough && matches && oldInput.value.length > 0);
}

pwdInput.addEventListener('input', updateSubmit);
confInput.addEventListener('input', updateSubmit);
oldInput.addEventListener('input', updateSubmit);
</script>
<?php include_once("footer.php"); ?>