<?php
session_start();
require_once("config.php");
require_once("permission.php");
protectPage(['Voter']);
require_once("session_check.php");
$pdo = new PDO(DB_TYPE.":host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PWD,
    [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// ── Année active ──
$year = $pdo->query("SELECT id FROM year_tb WHERE active=1 LIMIT 1")->fetch();
if (!$year) die("Aucune année scolaire active.");
$year_id = $year['id'];

// ── Scrutin ouvert ? ──
$sessionStmt = $pdo->prepare("SELECT * FROM election_sessions_tb WHERE year_id=? AND is_open=1 LIMIT 1");
$sessionStmt->execute([$year_id]);
$electionOpen = $sessionStmt->fetch();

$step      = (int)($_GET['step'] ?? 1);
$matricule = trim($_GET['matricule'] ?? $_POST['matricule'] ?? '');
$error     = $_GET['error'] ?? null;
$success   = $_GET['success'] ?? null;

// ── Conserver les choix dans la session de manière fiable ──
// On ne lit QUE depuis $_GET pour stocker, jamais depuis l'URL au moment du submit
if (isset($_GET['cmd_id']))  $_SESSION['vote_cmd_id']  = (int)$_GET['cmd_id'];
if (isset($_GET['chef_id'])) $_SESSION['vote_chef_id'] = (int)$_GET['chef_id'];
if ($step === 1) {
    // Reset à l'étape 1
    unset($_SESSION['vote_cmd_id'], $_SESSION['vote_chef_id']);
}

$selectedCmdId  = (int)($_SESSION['vote_cmd_id']  ?? 0);
$selectedChefId = (int)($_SESSION['vote_chef_id'] ?? 0);

// ── Vérification élève ──
$student     = null;
$voter_id    = 0;
$class_id    = 0;
$studentName = '';
$hasVoted    = false;

if ($step >= 2 && !empty($matricule)) {
    $stuStmt = $pdo->prepare("
        SELECT s.id, s.fname, s.lname, s.sname, s.matricule, se.class_id
        FROM student_tb s
        JOIN student_enrollment_tb se ON se.student_id=s.id AND se.status='active'
        JOIN year_tb y ON y.id=se.year_id AND y.active=1
        WHERE s.matricule = ? LIMIT 1
    ");
    $stuStmt->execute([$matricule]);
    $student = $stuStmt->fetch();

    if (!$student) {
        header("Location: vote?error=".urlencode("Élève introuvable ou non inscrit cette année.")."&step=1"); exit;
    }

    $voter_id    = $student['id'];
    $class_id    = $student['class_id'];
    $studentName = trim($student['fname'].' '.$student['lname'].' '.$student['sname']);

    $chkCmd  = $pdo->prepare("SELECT 1 FROM election_votes_tb WHERE year_id=? AND voter_id=? AND post='commandant'");
    $chkChef = $pdo->prepare("SELECT 1 FROM election_votes_tb WHERE year_id=? AND voter_id=? AND post='chef_classe'");
    $chkCmd->execute([$year_id, $voter_id]);
    $chkChef->execute([$year_id, $voter_id]);
    if ($chkCmd->fetch() || $chkChef->fetch()) { $hasVoted = true; }
}

// ── Infos des candidats sélectionnés (pour l'étape 4) ──
$selectedCmd  = null;
$selectedChef = null;

if ($selectedCmdId) {
    $s = $pdo->prepare("
        SELECT ec.id, ec.slogan, ec.photo, s.fname, s.lname, s.sname, c.class, o.options
        FROM election_candidates_tb ec
        JOIN student_tb s ON s.id=ec.student_id
        LEFT JOIN student_enrollment_tb se ON se.student_id=s.id AND se.status='active'
        LEFT JOIN year_tb y ON y.id=se.year_id AND y.active=1
        LEFT JOIN class_tb c ON c.id=se.class_id
        LEFT JOIN option_tb o ON o.id=c.option_id
        WHERE ec.id=? AND ec.post='commandant'
    ");
    $s->execute([$selectedCmdId]);
    $selectedCmd = $s->fetch();
}

if ($selectedChefId) {
    $s = $pdo->prepare("
        SELECT ec.id, ec.slogan, ec.photo, s.fname, s.lname, s.sname
        FROM election_candidates_tb ec
        JOIN student_tb s ON s.id=ec.student_id
        WHERE ec.id=? AND ec.post='chef_classe'
    ");
    $s->execute([$selectedChefId]);
    $selectedChef = $s->fetch();
}

// ══════════════════════════════════════════════════
// TRAITEMENT DU VOTE (POST)
// ══════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_vote'])) {

    if (!$electionOpen) {
        header("Location: vote?error=".urlencode("Le scrutin est fermé.")."&step=1"); exit;
    }

    $mat            = trim($_POST['matricule'] ?? '');
    $vote_commandant = (int)($_POST['vote_commandant'] ?? 0);
    $vote_chef       = (int)($_POST['vote_chef']       ?? 0);

    if (!$mat) {
        header("Location: vote?error=".urlencode("Matricule requis.")."&step=1"); exit;
    }

    // Re-vérifier l'élève côté serveur
    $stuStmt = $pdo->prepare("
        SELECT s.id, se.class_id
        FROM student_tb s
        JOIN student_enrollment_tb se ON se.student_id=s.id AND se.status='active'
        JOIN year_tb y ON y.id=se.year_id AND y.active=1
        WHERE s.matricule=? LIMIT 1
    ");
    $stuStmt->execute([$mat]);
    $stu = $stuStmt->fetch();
    if (!$stu) {
        header("Location: vote?error=".urlencode("Élève introuvable.")."&step=1"); exit;
    }

    $vid = $stu['id'];
    $cid = $stu['class_id'];

    // Anti-double-vote
    $c1 = $pdo->prepare("SELECT 1 FROM election_votes_tb WHERE year_id=? AND voter_id=? AND post='commandant'");
    $c1->execute([$year_id, $vid]);
    $c2 = $pdo->prepare("SELECT 1 FROM election_votes_tb WHERE year_id=? AND voter_id=? AND post='chef_classe'");
    $c2->execute([$year_id, $vid]);
    if ($c1->fetch() || $c2->fetch()) {
        unset($_SESSION['vote_cmd_id'], $_SESSION['vote_chef_id']);
        header("Location: vote?error=".urlencode("Vous avez déjà voté.")."&step=1"); exit;
    }

    // Validation candidats
    if ($vote_commandant) {
        $chk = $pdo->prepare("SELECT 1 FROM election_candidates_tb WHERE id=? AND post='commandant' AND year_id=?");
        $chk->execute([$vote_commandant, $year_id]);
        if (!$chk->fetch()) { header("Location: vote?error=".urlencode("Candidat commandant invalide.")."&step=2&matricule=".urlencode($mat)); exit; }
    }
    if ($vote_chef) {
        $chk = $pdo->prepare("SELECT 1 FROM election_candidates_tb WHERE id=? AND post='chef_classe' AND class_id=? AND year_id=?");
        $chk->execute([$vote_chef, $cid, $year_id]);
        if (!$chk->fetch()) { header("Location: vote?error=".urlencode("Candidat chef de classe invalide.")."&step=3&matricule=".urlencode($mat)); exit; }
    }

    // Insertion
    $ins = $pdo->prepare("INSERT INTO election_votes_tb (year_id,voter_id,candidate_id,post) VALUES (?,?,?,?)");
    if ($vote_commandant) $ins->execute([$year_id, $vid, $vote_commandant, 'commandant']);
    if ($vote_chef)       $ins->execute([$year_id, $vid, $vote_chef,       'chef_classe']);

    unset($_SESSION['vote_cmd_id'], $_SESSION['vote_chef_id']);
    header("Location: vote?success=1"); exit;
}

// ── Candidats commandant ──
$cmdStmt = $pdo->prepare("
    SELECT ec.id, ec.slogan, ec.photo,
           s.fname, s.lname, s.sname, s.matricule, c.class, o.options
    FROM election_candidates_tb ec
    JOIN student_tb s ON s.id=ec.student_id
    LEFT JOIN student_enrollment_tb se ON se.student_id=s.id AND se.status='active'
    LEFT JOIN year_tb y ON y.id=se.year_id AND y.active=1
    LEFT JOIN class_tb c ON c.id=se.class_id
    LEFT JOIN option_tb o ON o.id=c.option_id
    WHERE ec.post='commandant' AND ec.year_id=?
    ORDER BY s.fname ASC
");
$cmdStmt->execute([$year_id]);
$commandants = $cmdStmt->fetchAll();

// ── Candidats chefs (uniquement la classe de l'élève si identifié) ──
$chefQuery = "
    SELECT ec.id, ec.class_id, ec.slogan, ec.photo,
           s.fname, s.lname, s.sname, s.matricule
    FROM election_candidates_tb ec
    JOIN student_tb s ON s.id=ec.student_id
    WHERE ec.post='chef_classe' AND ec.year_id=?";
if ($class_id) {
    $chefQuery .= " AND ec.class_id=?";
    $chefStmt = $pdo->prepare($chefQuery." ORDER BY s.fname ASC");
    $chefStmt->execute([$year_id, $class_id]);
} else {
    $chefStmt = $pdo->prepare($chefQuery." ORDER BY ec.class_id, s.fname ASC");
    $chefStmt->execute([$year_id]);
}
$chefs = $chefStmt->fetchAll();
$noChefCandidates = empty($chefs) && $step >= 3;

include_once("head.php");
?>
<style>
:root {
    --primary:#1a2744; --primary-light:#2d4a9e; --accent:#2f6de1;
    --gold:#f59e0b; --green:#10b981; --red:#ef4444;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef;
    --text:#1c2333; --muted:#6b7694; --radius:12px;
    --shadow:0 4px 24px rgba(0,0,0,.08);
}
*, *::before, *::after { box-sizing:border-box; }

/* PAGE */
.vote-page { background:var(--surface); min-height:100vh; padding:32px 16px 60px; }

/* HEADER */
.vote-header {
    max-width:820px; margin:0 auto 24px;
    background:linear-gradient(135deg,var(--primary) 0%,var(--primary-light) 100%);
    border-radius:var(--radius); padding:18px 28px;
    display:flex; align-items:center; gap:20px; box-shadow:var(--shadow);
    justify-content:space-between;
    flex-wrap:wrap;
}
.vote-header-left { display:flex; align-items:center; gap:20px; }
.vote-header .icon { font-size:42px; flex-shrink:0; }
.vote-header h1 { font-size:22px; font-weight:800; color:#fff; margin:0 0 3px; }
.vote-header p  { font-size:13px; color:rgba(255,255,255,.7); margin:0; }

/* ── BOUTON LOGOUT ── */
.btn-logout-header {
    display:flex; align-items:center; gap:8px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(4px);
    color:#fff;
    padding:8px 18px;
    border-radius:30px;
    border:1px solid rgba(255,255,255,0.15);
    font-size:12.5px;
    font-weight:600;
    cursor:pointer;
    text-decoration:none;
    transition:all .25s ease;
    flex-shrink:0;
}
.btn-logout-header:hover {
    background:rgba(255,255,255,0.20);
    border-color:rgba(255,255,255,0.30);
    transform:translateY(-1px);
}
.btn-logout-header i { font-size:14px; opacity:.7; }

/* STEPS */
.steps-indicator {
    max-width:820px; margin:0 auto 26px;
    display:flex; align-items:center; justify-content:center;
}
.step-item {
    display:flex; align-items:center; gap:8px;
    padding:8px 16px; background:var(--card);
    border:1.5px solid var(--border); border-radius:30px;
    font-size:12px; font-weight:600; color:var(--muted);
    transition:all .25s;
}
.step-item .num {
    width:24px; height:24px; border-radius:50%;
    background:var(--border); color:var(--muted);
    display:flex; align-items:center; justify-content:center;
    font-size:11px; font-weight:800; transition:all .25s;
}
.step-item.active  { background:var(--accent); border-color:var(--accent); color:#fff; }
.step-item.active .num  { background:#fff; color:var(--accent); }
.step-item.done    { background:#e6f9f0; border-color:#9adec0; color:#0e7044; }
.step-item.done .num    { background:var(--green); color:#fff; }
.step-connector { width:36px; height:2px; background:var(--border); flex-shrink:0; }
.step-connector.done { background:var(--green); }
.step-connector.active { background:var(--accent); }

/* CARDS */
.vote-card {
    max-width:820px; margin:0 auto 20px;
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 2px 12px rgba(26,39,68,.06);
    display:none;
}
.vote-card.active { display:block; animation:fadeUp .35s ease; }
@keyframes fadeUp { from{opacity:0;transform:translateY(18px)} to{opacity:1;transform:translateY(0)} }

.vote-card-head {
    padding:14px 22px; border-bottom:1px solid var(--border);
    background:#f8faff; display:flex; align-items:center; gap:12px;
}
.vote-card-head .step-badge {
    width:30px; height:30px; border-radius:50%;
    background:var(--accent); color:#fff;
    display:flex; align-items:center; justify-content:center;
    font-size:13px; font-weight:800; flex-shrink:0;
}
.vote-card-head h2 { font-size:14px; font-weight:800; text-transform:uppercase; letter-spacing:.5px; color:var(--primary); margin:0; }
.vote-card-body { padding:22px; }

/* MATRICULE */
.matricule-field { display:flex; gap:10px; align-items:center; }
.matricule-input {
    flex:1; padding:12px 16px; border:1.5px solid var(--border);
    border-radius:8px; font-size:15px; color:var(--text); outline:none;
    transition:border-color .2s, box-shadow .2s; background:#fff; font-family:monospace; letter-spacing:1px;
}
.matricule-input:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.12); }
.matricule-input:disabled { background:#f5f6f8; color:#aaa; }

.btn-verify {
    padding:12px 24px; border-radius:8px; border:none;
    background:var(--accent); color:#fff; font-weight:700; font-size:13px;
    cursor:pointer; transition:opacity .2s, transform .1s; white-space:nowrap; flex-shrink:0;
}
.btn-verify:hover { opacity:.88; }
.btn-verify:active { transform:scale(.97); }
.btn-verify:disabled { opacity:.45; cursor:not-allowed; }

.student-banner {
    margin-top:14px; padding:14px 18px;
    background:linear-gradient(135deg,#eef4ff,#f0f8ff);
    border:1.5px solid #c5d5f8; border-radius:10px;
    display:flex; align-items:center; gap:14px;
}
.student-banner .s-icon { font-size:28px; }
.student-banner .s-name { font-weight:800; color:var(--primary); font-size:15px; }
.student-banner .s-mat  { font-size:12px; color:var(--muted); font-family:monospace; }
.student-banner .s-check{ margin-left:auto; font-size:22px; }

/* GRILLE CANDIDATS */
.candidates-grid {
    display:grid; grid-template-columns:repeat(auto-fill,minmax(175px,1fr));
    gap:14px;
}
.candidate-card {
    border:2px solid var(--border); border-radius:10px;
    padding:18px 14px; text-align:center; cursor:pointer;
    transition:border-color .2s, background .2s, transform .15s, box-shadow .2s;
    position:relative; background:#fff; user-select:none;
}
.candidate-card:hover { border-color:var(--accent); background:#f4f7ff; transform:translateY(-3px); box-shadow:0 6px 20px rgba(47,109,225,.12); }
.candidate-card.selected { border-color:var(--accent); background:#eef4ff; box-shadow:0 0 0 4px rgba(47,109,225,.15); }
.candidate-card.selected::after {
    content:'✓'; position:absolute; top:10px; right:12px;
    font-size:17px; font-weight:900; color:var(--accent);
}
.candidate-card input[type=radio] { display:none; }

.candidate-photo {
    width:80px; height:80px; border-radius:50%; object-fit:cover;
    border:3px solid #e0e6f8; margin:0 auto 10px; display:block; background:#f0f2f5;
    transition:border-color .2s;
}
.candidate-card.selected .candidate-photo { border-color:var(--accent); }
.candidate-name   { font-size:13px; font-weight:700; color:var(--primary); margin-bottom:3px; line-height:1.3; }
.candidate-class  { font-size:11px; color:var(--muted); margin-bottom:5px; }
.candidate-slogan { font-size:10.5px; color:#888; font-style:italic; line-height:1.3; }

/* CONFIRMATION */
.confirm-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-top:8px; }
.confirm-card {
    background:#fff; border:2px solid var(--border); border-radius:var(--radius);
    padding:22px 18px; text-align:center;
}
.confirm-card.filled { border-color:var(--green); background:#f0fdf4; }
.confirm-card .poste-label { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); margin-bottom:10px; }

/* SUBMIT */
.submit-wrap { max-width:820px; margin:0 auto; }
.submit-btn {
    width:100%; display:flex; align-items:center; justify-content:center; gap:12px;
    padding:16px 24px; background:var(--green); color:#fff; border:none;
    border-radius:var(--radius); font-size:16px; font-weight:800;
    cursor:pointer; transition:opacity .2s, transform .1s;
}
.submit-btn:hover { opacity:.9; }
.submit-btn:active { transform:scale(.98); }
.submit-btn:disabled { opacity:.4; cursor:not-allowed; }

/* ALERTS */
.vote-alert { max-width:820px; margin:0 auto 16px; padding:14px 20px; border-radius:8px; font-size:13.5px; font-weight:600; }
.vote-alert.error   { background:#fff0f0; color:var(--red);   border:1px solid #f5b8b8; }
.vote-alert.warning { background:#fef3c7; color:#92400e;      border:1px solid #f59e0b; }

/* SCREENS */
.full-screen {
    max-width:520px; margin:80px auto; text-align:center;
    background:var(--card); border-radius:var(--radius); padding:50px 30px;
    border:1px solid var(--border); box-shadow:var(--shadow); animation:fadeUp .5s ease;
}
.full-screen .big-icon { font-size:60px; margin-bottom:16px; }
.full-screen h2 { font-size:24px; font-weight:800; color:var(--primary); margin-bottom:8px; }
.full-screen p  { font-size:14px; color:var(--muted); }

/* HINT HINT */
.hint { font-size:13px; color:var(--muted); margin-bottom:16px; }

/* RESPONSIVE */
@media(max-width:768px){
    .vote-header { flex-direction:column; text-align:center; padding:20px; }
    .vote-header-left { width:100%; justify-content:center; }
    .btn-logout-header { width:100%; justify-content:center; margin-top:6px; }
    .candidates-grid { grid-template-columns:1fr 1fr; }
    .step-connector { width:20px; }
    .confirm-grid { grid-template-columns:1fr; }
    .vote-card-body { padding:16px; }
}
@media(max-width:480px){
    .candidates-grid { grid-template-columns:1fr; }
    .step-item { padding:5px 10px; font-size:10px; }
    .step-item .num { width:20px; height:20px; font-size:9px; }
    .step-connector { width:12px; }
}
</style>

<div class="vote-page">

<?php if ($success): ?>
    <!-- ══ SUCCÈS + REDIRECT AUTO ══ -->
    <div class="full-screen" style="max-width:480px;">
        <div class="big-icon">🗳️</div>
        <h2>Vote enregistré !</h2>
        <p>Votre vote a bien été pris en compte.<br>Merci pour votre participation.</p>

        <!-- Barre de countdown -->
        <div style="margin:28px auto 8px;width:100%;max-width:300px;">
            <div style="background:#f0f2f5;border-radius:99px;height:8px;overflow:hidden;">
                <div id="countdownBar"
                     style="height:100%;background:var(--green);border-radius:99px;width:100%;
                            transition:width linear;"></div>
            </div>
        </div>
        <p style="font-size:13px;color:var(--muted);">
            Prochain électeur dans <strong id="countdownNum">5</strong> seconde(s)…
        </p>
    </div>

    <script>
    (function () {
        const DELAY = 5; // secondes
        let remaining = DELAY;
        const bar = document.getElementById('countdownBar');
        const num = document.getElementById('countdownNum');

        /* Lancer la réduction de la barre */
        requestAnimationFrame(() => {
            bar.style.transitionDuration = DELAY + 's';
            bar.style.width = '0%';
        });

        const tick = setInterval(() => {
            remaining--;
            num.textContent = remaining;
            if (remaining <= 0) {
                clearInterval(tick);
                window.location.replace('vote?step=1');
            }
        }, 1000);
    })();
    </script>

<?php elseif (!$electionOpen): ?>
    <!-- ══ FERMÉ ══ -->
    <div class="full-screen">
        <div class="big-icon">🔒</div>
        <h2>Scrutin fermé</h2>
        <p>Les élections ne sont pas ouvertes actuellement.<br>Contactez l'administration.</p>
    </div>

<?php else: ?>

    <!-- ══ HEADER AVEC BOUTON LOGOUT ══ -->
    <div class="vote-header">
        <div class="vote-header-left">
            <div class="icon">🗳️</div>
            <div>
                <h1>INSTIGO-Élections</h1>
                <p>Votez pour votre chef de classe et le Doyen des élèves</p>
            </div>
        </div>

        <!-- ── BOUTON DÉCONNEXION ── -->
        <a href="logout.php" class="btn-logout-header" title="Se déconnecter">
            <i class="fa fa-sign-out-alt"></i> Finir
        </a>
    </div>

    <?php if ($error): ?>
        <div class="vote-alert error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($hasVoted && $step > 1): ?>
        <div class="vote-alert warning"><i class="fa fa-warning"></i> Vous avez déjà voté pour cette année scolaire.</div>
    <?php endif; ?>

    <!-- ══ STEPS ══ -->
    <div class="steps-indicator">
        <?php
        $steps = ['Matricule','Commandant','Chef classe','Confirmation'];
        foreach ($steps as $i => $label):
            $n = $i + 1;
            $cls = $step > $n ? 'done' : ($step === $n ? 'active' : '');
            $num = $step > $n ? '✓' : $n;
        ?>
            <?php if ($i > 0): ?><div class="step-connector <?= $step > $i ? 'done' : ($step === $i+1 ? 'active':'') ?>"></div><?php endif; ?>
            <div class="step-item <?= $cls ?>">
                <span class="num"><?= $num ?></span>
                <?= $label ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ══ FORMULAIRE ══ -->
    <form method="POST" id="voteForm">
        <input type="hidden" name="submit_vote"     value="1">
        <input type="hidden" name="matricule"       id="hiddenMatricule" value="<?= htmlspecialchars($matricule) ?>">
        <!-- Champs cachés pour les votes — toujours présents dans le DOM -->
        <input type="hidden" name="vote_commandant" id="hiddenCmd"  value="<?= $selectedCmdId ?>">
        <input type="hidden" name="vote_chef"       id="hiddenChef" value="<?= $selectedChefId ?>">

        <!-- ════ ÉTAPE 1 : MATRICULE ════ -->
        <div class="vote-card <?= $step===1?'active':'' ?>" id="step1Card">
            <div class="vote-card-head">
                <span class="step-badge">1</span>
                <h2>Identifiez-vous</h2>
            </div>
            <div class="vote-card-body">
                <p class="hint">Entrez votre matricule scolaire pour accéder au vote.</p>
                <div class="matricule-field">
                    <input type="text" id="matriculeInput" class="matricule-input"
                           placeholder="Ex : 20240001" autocomplete="off"
                           value="<?= htmlspecialchars($matricule) ?>">
                    <button type="button" class="btn-verify" id="btnVerify">
                        <i class="fa fa-arrow-right"></i> Vérifier
                    </button>
                </div>
                <div id="studentBanner" class="student-banner" style="display:<?= $student ? 'flex' : 'none' ?>;">
                    <span class="s-icon">👤</span>
                    <div>
                        <div class="s-name" id="studentName"><?= htmlspecialchars($studentName) ?></div>
                        <div class="s-mat"><?= htmlspecialchars($matricule) ?></div>
                    </div>
                    <span class="s-check">✅</span>
                </div>
            </div>
        </div>

        <!-- ════ ÉTAPE 2 : COMMANDANT ════ -->
        <div class="vote-card <?= $step===2?'active':'' ?>" id="step2Card">
            <div class="vote-card-head">
                <span class="step-badge">2</span>
                <h2>🏅 Commandant des élèves</h2>
            </div>
            <div class="vote-card-body">
                <?php if (empty($commandants)): ?>
                    <p style="color:var(--muted);text-align:center;padding:30px 0;"><i class="fa fa-inbox" style="font-size:28px;display:block;margin-bottom:8px;opacity:.4;"></i>Aucun candidat enregistré pour ce poste.</p>
                <?php else: ?>
                    <p class="hint">Cliquez sur un candidat pour voter. Vous passerez automatiquement à l'étape suivante.</p>
                    <div class="candidates-grid" id="cmdGrid">
                        <?php foreach ($commandants as $c):
                            $photo    = !empty($c['photo']) ? 'images/student/'.$c['photo'] : 'images/user/user.png';
                            $name     = htmlspecialchars(strtoupper($c['fname']).' '.$c['lname']);
                            $selected = ($selectedCmdId === $c['id']);
                        ?>
                            <div class="candidate-card <?= $selected?'selected':'' ?>"
                                 id="cmd-card-<?= $c['id'] ?>"
                                 onclick="selectCmd(<?= $c['id'] ?>, '<?= htmlspecialchars($matricule) ?>')">
                                <img class="candidate-photo" src="<?= $photo ?>" onerror="this.src='images/user/user.png'">
                                <div class="candidate-name"><?= $name ?></div>
                                <div class="candidate-class"><?= htmlspecialchars(($c['class']??'').' '.($c['options']??'')) ?></div>
                                <?php if (!empty($c['slogan'])): ?>
                                    <div class="candidate-slogan">"<?= htmlspecialchars($c['slogan']) ?>"</div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ════ ÉTAPE 3 : CHEF DE CLASSE ════ -->
        <div class="vote-card <?= $step===3?'active':'' ?>" id="step3Card">
            <div class="vote-card-head">
                <span class="step-badge">3</span>
                <h2>📋 Chef de votre classe</h2>
            </div>
            <div class="vote-card-body">
                <?php if ($noChefCandidates): ?>
                    <p style="color:var(--muted);text-align:center;padding:30px 0;"><i class="fa fa-users" style="font-size:28px;display:block;margin-bottom:8px;opacity:.4;"></i>Aucun candidat pour votre classe.</p>
                    <div style="text-align:center;margin-top:16px;">
                        <button type="button" onclick="goToStep4('<?= htmlspecialchars($matricule) ?>')"
                                style="padding:10px 24px;background:var(--accent);color:#fff;border:none;border-radius:8px;font-weight:700;font-size:13px;cursor:pointer;">
                            Continuer sans voter pour ce poste →
                        </button>
                    </div>
                <?php else: ?>
                    <p class="hint">
                        <?php if ($student): ?>
                            Candidats de votre classe — cliquez pour voter.
                        <?php else: ?>
                            Sélectionnez un candidat.
                        <?php endif; ?>
                    </p>
                    <div class="candidates-grid">
                        <?php foreach ($chefs as $c):
                            $photo    = !empty($c['photo']) ? 'images/student/'.$c['photo'] : 'images/user/user.png';
                            $name     = htmlspecialchars(strtoupper($c['lname']).' '.$c['fname']);
                            $selected = ($selectedChefId === $c['id']);
                        ?>
                            <div class="candidate-card <?= $selected?'selected':'' ?>"
                                 id="chef-card-<?= $c['id'] ?>"
                                 onclick="selectChef(<?= $c['id'] ?>, '<?= htmlspecialchars($matricule) ?>')">
                                <img class="candidate-photo" src="<?= $photo ?>" onerror="this.src='images/user/user.png'">
                                <div class="candidate-name"><?= $name ?></div>
                                <?php if (!empty($c['slogan'])): ?>
                                    <div class="candidate-slogan">"<?= htmlspecialchars($c['slogan']) ?>"</div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ════ ÉTAPE 4 : CONFIRMATION ════ -->
        <div class="vote-card <?= $step===4?'active':'' ?>" id="step4Card">
            <div class="vote-card-head">
                <span class="step-badge">4</span>
                <h2>Confirmation</h2>
            </div>
            <div class="vote-card-body">
                <p class="hint" style="text-align:center;font-size:14px;">Vérifiez vos choix avant de confirmer. <strong>Cette action est définitive.</strong></p>

                <div class="confirm-grid">
                    <!-- Commandant -->
                    <div class="confirm-card <?= $selectedCmd ? 'filled' : '' ?>">
                        <div class="poste-label">🏅 Commandant des élèves</div>
                        <?php if ($selectedCmd): ?>
                            <img class="candidate-photo" style="width:80px;height:80px;"
                                 src="<?= !empty($selectedCmd['photo']) ? 'images/student/'.$selectedCmd['photo'] : 'images/user/user.png' ?>"
                                 onerror="this.src='images/user/user.png'">
                            <div class="candidate-name" style="font-size:15px;">
                                <?= htmlspecialchars(strtoupper($selectedCmd['fname']).' '.$selectedCmd['lname']) ?>
                            </div>
                            <?php if (!empty($selectedCmd['slogan'])): ?>
                                <div class="candidate-slogan" style="margin-top:6px;">"<?= htmlspecialchars($selectedCmd['slogan']) ?>"</div>
                            <?php endif; ?>
                            <div style="margin-top:10px;font-size:22px;">✅</div>
                        <?php else: ?>
                            <div style="padding:20px;color:var(--muted);">
                                <i class="fa fa-minus-circle" style="font-size:28px;display:block;margin-bottom:8px;opacity:.3;"></i>
                                Non sélectionné
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Chef de classe -->
                    <div class="confirm-card <?= $selectedChef ? 'filled' : '' ?>">
                        <div class="poste-label">📋 Chef de classe</div>
                        <?php if ($selectedChef): ?>
                            <img class="candidate-photo" style="width:80px;height:80px;"
                                 src="<?= !empty($selectedChef['photo']) ? 'images/student/'.$selectedChef['photo'] : 'images/user/user.png' ?>"
                                 onerror="this.src='images/user/user.png'">
                            <div class="candidate-name" style="font-size:15px;">
                                <?= htmlspecialchars(strtoupper($selectedChef['fname']).' '.$selectedChef['lname']) ?>
                            </div>
                            <?php if (!empty($selectedChef['slogan'])): ?>
                                <div class="candidate-slogan" style="margin-top:6px;">"<?= htmlspecialchars($selectedChef['slogan']) ?>"</div>
                            <?php endif; ?>
                            <div style="margin-top:10px;font-size:22px;">✅</div>
                        <?php else: ?>
                            <div style="padding:20px;color:var(--muted);">
                                <i class="fa fa-minus-circle" style="font-size:28px;display:block;margin-bottom:8px;opacity:.3;"></i>
                                Aucun candidat disponible
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Votant -->
                <?php if ($student): ?>
                <div style="margin-top:16px;padding:12px 18px;background:#f8faff;border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;gap:12px;font-size:13px;">
                    <i class="fa fa-user" style="color:var(--accent);font-size:16px;"></i>
                    <span>Votant : <strong><?= htmlspecialchars($studentName) ?></strong> — <?= htmlspecialchars($matricule) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ════ BOUTON SOUMETTRE ════ -->
        <div class="submit-wrap <?= $step===4?'':'hidden' ?>" id="submitWrap" style="<?= $step===4?'':'display:none' ?>">
            <button type="button" class="submit-btn" id="submitBtn"
                    <?= $hasVoted ? 'disabled' : '' ?>>
                <i class="fa fa-check-circle"></i> Confirmer mon vote définitivement
            </button>
            <p style="text-align:center;font-size:12px;color:var(--muted);margin-top:10px;">
                <i class="fa fa-lock"></i> Vote anonyme — action irréversible
            </p>
        </div>

    </form>

<?php endif; ?>
</div>

<script>
/* ══════════════════════════════════════════════════
   ÉTAT JS (synchronisé avec PHP)
══════════════════════════════════════════════════ */
let currentStep  = <?= $step ?>;
let currentMat   = <?= json_encode($matricule) ?>;
let selectedCmd  = <?= $selectedCmdId ?: 0 ?>;
let selectedChef = <?= $selectedChefId ?: 0 ?>;
const hasVoted   = <?= $hasVoted ? 'true' : 'false' ?>;

/* ── Focus auto à l'étape 1 ── */
document.addEventListener('DOMContentLoaded', function () {
    if (currentStep === 1) {
        const inp = document.getElementById('matriculeInput');
        if (inp) { inp.focus(); inp.select(); }
    }

    /* Redirection auto si déjà voté */
    if (hasVoted && currentStep > 1) {
        Swal.fire({
            icon:'warning', title:'Déjà voté',
            text:'Vous avez déjà voté...',
            confirmButtonColor:'#2f6de1'
        }).then(() => { window.location.href='?step=1'; });
    }
});

/* ── Vérification matricule ── */
document.getElementById('btnVerify')?.addEventListener('click', verifyMatricule);
document.getElementById('matriculeInput')?.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); verifyMatricule(); }
});

function verifyMatricule() {
    const mat = document.getElementById('matriculeInput').value.trim();
    if (!mat) { document.getElementById('matriculeInput').focus(); return; }

    Swal.fire({
        title:'Vérification…', allowOutsideClick:false,
        didOpen:() => Swal.showLoading()
    });

    fetch('vote_verify.php?matricule=' + encodeURIComponent(mat))
        .then(r => r.json())
        .then(data => {
            Swal.close();
            if (data.error) {
                Swal.fire({ icon:'error', title:'Non trouvé', text:data.error, confirmButtonColor:'#2f6de1' });
                return;
            }
            if (data.has_voted) {
                Swal.fire({ icon:'warning', title:'Déjà voté',
                    text:'Vous avez déjà voté...', confirmButtonColor:'#2f6de1' });
                return;
            }
            /* Affiche la bannière élève */
            document.getElementById('studentName').textContent = data.name;
            document.getElementById('studentBanner').style.display = 'flex';
            document.getElementById('hiddenMatricule').value = mat;
            currentMat = mat;

            Swal.fire({
                icon:'success', title:'Bienvenue !', text:data.name,
                timer:1200, timerProgressBar:true, showConfirmButton:false
            });
            setTimeout(() => {
                window.location.href = '?step=2&matricule=' + encodeURIComponent(mat);
            }, 1200);
        })
        .catch(() => {
            Swal.close();
            Swal.fire({ icon:'error', title:'Erreur réseau', text:'Réessayez.', confirmButtonColor:'#2f6de1' });
        });
}

/* ── Sélection commandant → étape 3 ── */
function selectCmd(id, mat) {
    if (hasVoted) return;
    /* Visuel */
    document.querySelectorAll('[id^="cmd-card-"]').forEach(el => el.classList.remove('selected'));
    document.getElementById('cmd-card-' + id)?.classList.add('selected');
    selectedCmd = id;
    document.getElementById('hiddenCmd').value = id;

    /* Feedback bref puis redirection */
    setTimeout(() => {
        window.location.href = '?step=3&matricule=' + encodeURIComponent(mat) + '&cmd_id=' + id;
    }, 320);
}

/* ── Sélection chef → étape 4 ── */
function selectChef(id, mat) {
    if (hasVoted) return;
    document.querySelectorAll('[id^="chef-card-"]').forEach(el => el.classList.remove('selected'));
    document.getElementById('chef-card-' + id)?.classList.add('selected');
    selectedChef = id;
    document.getElementById('hiddenChef').value = id;

    setTimeout(() => {
        window.location.href = '?step=4&matricule=' + encodeURIComponent(mat)
            + '&cmd_id=' + selectedCmd + '&chef_id=' + id;
    }, 320);
}

/* ── Passer à l'étape 4 sans vote chef (pas de candidats) ── */
function goToStep4(mat) {
    window.location.href = '?step=4&matricule=' + encodeURIComponent(mat)
        + '&cmd_id=' + selectedCmd;
}

/* ── Confirmation finale ── */
document.getElementById('submitBtn')?.addEventListener('click', function() {
    if (hasVoted) return;

    const cmdName  = <?= $selectedCmd  ? json_encode(strtoupper($selectedCmd['fname']).' '.$selectedCmd['lname'])  : 'null' ?>;
    const chefName = <?= $selectedChef ? json_encode(strtoupper($selectedChef['fname']).' '.$selectedChef['lname']) : 'null' ?>;

    if (!cmdName && !chefName) {
        Swal.fire({ icon:'info', title:'Aucun vote sélectionné',
            text:'Retournez en arrière pour sélectionner vos candidats.',
            confirmButtonColor:'#2f6de1' });
        return;
    }

    let html = '<div style="text-align:left;margin-top:8px;font-size:14px;">';
    if (cmdName)  html += `<p style="margin:6px 0;">🏅 <strong>Commandant :</strong> ${cmdName}</p>`;
    if (chefName) html += `<p style="margin:6px 0;">📋 <strong>Chef de classe :</strong> ${chefName}</p>`;
    html += '</div><p style="margin-top:12px;font-size:12px;color:#888;">Action définitive et irréversible.</p>';

    Swal.fire({
        icon:'question', title:'Confirmer votre vote ?', html,
        showCancelButton:true,
        confirmButtonColor:'#056e4b', cancelButtonColor:'#860303',
        confirmButtonText:'Confirmer', cancelButtonText:'Annuler'
    }).then(r => {
        if (r.isConfirmed) {
            Swal.fire({ title:'Enregistrement…', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
            document.getElementById('voteForm').submit();
        }
    });
});
</script>

<?php include_once("footer.php"); ?>