<?php
session_start();
require_once("permission.php");
protectPage(['DE','DD','Prefet']);
require_once("session_check.php");
require_once("config.php");

$pdo = new PDO(DB_TYPE.":host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PWD,
    [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$year = $pdo->query("SELECT id,year FROM year_tb WHERE active=1 LIMIT 1")->fetch();
if (!$year) die("Aucune année scolaire active.");
$year_id = $year['id'];

$sessionStmt = $pdo->prepare("SELECT * FROM election_sessions_tb WHERE year_id=? LIMIT 1");
$sessionStmt->execute([$year_id]);
$elSession = $sessionStmt->fetch();

// ── Résultats commandant ──
$cmdResults = $pdo->prepare("
    SELECT
        ec.id, ec.slogan, ec.photo,
        s.fname, s.lname, s.sname, s.matricule,
        c.class, o.options,
        COUNT(v.id) AS votes
    FROM election_candidates_tb ec
    JOIN student_tb s ON s.id=ec.student_id
    LEFT JOIN student_enrollment_tb se ON se.student_id=s.id AND se.status='active'
    LEFT JOIN year_tb yx ON yx.id=se.year_id AND yx.active=1
    LEFT JOIN class_tb c ON c.id=se.class_id
    LEFT JOIN option_tb o ON o.id=c.option_id
    LEFT JOIN election_votes_tb v ON v.candidate_id=ec.id
    WHERE ec.post='commandant' AND ec.year_id=?
    GROUP BY ec.id
    ORDER BY votes DESC, s.fname ASC
");
$cmdResults->execute([$year_id]);
$commandants = $cmdResults->fetchAll();
$totalCmdVotes = array_sum(array_column($commandants, 'votes'));

// ── Résultats chefs de classe ──
$chefResults = $pdo->prepare("
    SELECT
        ec.id, ec.slogan, ec.photo, ec.class_id,
        s.fname, s.lname, s.sname, s.matricule,
        c.class, o.options,
        COUNT(v.id) AS votes
    FROM election_candidates_tb ec
    JOIN student_tb s ON s.id=ec.student_id
    LEFT JOIN class_tb c ON c.id=ec.class_id
    LEFT JOIN option_tb o ON o.id=c.option_id
    LEFT JOIN election_votes_tb v ON v.candidate_id=ec.id
    WHERE ec.post='chef_classe' AND ec.year_id=?
    GROUP BY ec.id
    ORDER BY c.class ASC, o.options ASC, votes DESC
");
$chefResults->execute([$year_id]);
$allChefs = $chefResults->fetchAll();

$chefsByClass = [];
foreach ($allChefs as $c) {
    $key = $c['class_id'];
    if (!isset($chefsByClass[$key])) {
        $chefsByClass[$key] = [
            'label' => $c['class'].' '.($c['options'] ?? ''),
            'candidates' => [],
            'total' => 0,
        ];
    }
    $chefsByClass[$key]['candidates'][] = $c;
    $chefsByClass[$key]['total'] += $c['votes'];
}

$totalVoters = $pdo->prepare("SELECT COUNT(DISTINCT voter_id) AS c FROM election_votes_tb WHERE year_id=?");
$totalVoters->execute([$year_id]);
$totalVoters = (int)$totalVoters->fetchColumn();

include_once("head.php");
include_once("nav.php");
?>

<style>
/* ── CHARTE COMMISSION ÉLECTORALE ── */
:root {
    --primary: #0B1A3A;
    --primary-light: #1A2E5A;
    --secondary: #2C5F8A;
    --accent: #C8A84E;
    --accent-light: #E8D28A;
    --gold: #C8A84E;
    --silver: #A8B5C4;
    --bronze: #CD7F4A;
    --bg: #F0F2F6;
    --card: #FFFFFF;
    --border: #DCE1E9;
    --text: #1A1A2E;
    --text-light: #5A6A7A;
    --radius: 8px;
    --shadow: 0 4px 20px rgba(11, 26, 58, 0.08);
    --shadow-hover: 0 8px 30px rgba(11, 26, 58, 0.12);
}

* { box-sizing: border-box; }

.results-page {
    background: var(--bg);
    padding: 40px 24px 80px;
    min-height: 100vh;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

/* ── EN-TÊTE CÉRÉMONIEL ── */
.results-header {
    max-width: 1100px;
    margin: 0 auto 32px;
    background: var(--primary);
    border-radius: var(--radius);
    padding: 28px 36px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    box-shadow: 0 8px 32px rgba(11, 26, 58, 0.20);
    border-bottom: 3px solid var(--gold);
}
.results-header .header-left { display: flex; align-items: center; gap: 20px; }
.results-header .seal {
    width: 52px; height: 52px;
    background: var(--gold);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: var(--primary);
    font-weight: 900;
    flex-shrink: 0;
}
.results-header h1 {
    font-size: 20px;
    font-weight: 700;
    color: #FFFFFF;
    margin: 0;
    letter-spacing: 0.3px;
}
.results-header .subtitle {
    font-size: 13px;
    color: rgba(255,255,255,0.6);
    margin: 2px 0 0;
    font-weight: 400;
}
.results-header .subtitle strong { color: #fff; font-weight: 600; }
.results-header .status-badge {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.10);
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 500;
    color: #fff;
    letter-spacing: 0.3px;
}
.status-badge .dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    display: inline-block;
}
.dot.open { background: #4ADE80; animation: pulse-dot 1.8s infinite; }
.dot.closed { background: #F87171; }
@keyframes pulse-dot { 0%,100%{opacity:1} 50%{opacity:0.3} }

/* ── STATS ── */
.stats-row {
    max-width: 1100px;
    margin: 0 auto 28px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}
.stat-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 18px 22px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    text-align: center;
    transition: all 0.2s;
}
.stat-card:hover { box-shadow: var(--shadow-hover); border-color: var(--gold); }
.stat-value {
    font-size: 30px;
    font-weight: 800;
    color: var(--primary);
    line-height: 1.1;
    letter-spacing: -0.5px;
}
.stat-label {
    font-size: 12px;
    font-weight: 500;
    color: var(--text-light);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 4px;
}

/* ── SECTIONS ── */
.section {
    max-width: 1100px;
    margin: 0 auto 36px;
}
.section-header {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--border);
    margin-bottom: 20px;
}
.section-header h2 {
    font-size: 18px;
    font-weight: 700;
    color: var(--primary);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.section-header h2 i { color: var(--gold); }
.section-header .count-badge {
    font-size: 12px;
    font-weight: 500;
    color: var(--text-light);
    background: var(--bg);
    padding: 4px 14px;
    border-radius: 30px;
}

/* ── PODIUM ── */
.podium {
    display: flex;
    align-items: flex-end;
    justify-content: center;
    gap: 20px;
    padding: 20px 0 30px;
    margin-bottom: 20px;
    background: var(--card);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
}
.podium-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    max-width: 200px;
    padding: 0 6px;
}
.podium-rank-icon { font-size: 28px; margin-bottom: 6px; }
.podium-photo {
    width: 80px; height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--border);
    margin-bottom: 8px;
    background: var(--bg);
}
.podium-item.rank-1 .podium-photo {
    width: 100px; height: 100px;
    border-color: var(--gold);
    box-shadow: 0 0 0 6px rgba(200, 168, 78, 0.15);
}
.podium-item.rank-2 .podium-photo {
    border-color: var(--silver);
    box-shadow: 0 0 0 6px rgba(168, 181, 196, 0.15);
}
.podium-item.rank-3 .podium-photo {
    border-color: var(--bronze);
    box-shadow: 0 0 0 6px rgba(205, 127, 74, 0.15);
}
.podium-name {
    font-size: 14px;
    font-weight: 700;
    color: var(--primary);
    text-align: center;
    margin-bottom: 2px;
}
.podium-class {
    font-size: 11px;
    color: var(--text-light);
    margin-bottom: 4px;
}
.podium-votes {
    font-size: 20px;
    font-weight: 800;
    color: var(--primary);
}
.podium-bar-wrap {
    width: 100%;
    max-width: 140px;
    height: 6px;
    background: #E8ECF2;
    border-radius: 4px;
    overflow: hidden;
    margin-top: 6px;
}
.podium-bar {
    height: 100%;
    border-radius: 4px;
    transition: width 1.5s cubic-bezier(0.22, 1, 0.36, 1);
}

/* ── LISTE CANDIDATS ── */
.result-row {
    display: flex;
    align-items: center;
    gap: 16px;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 12px 20px;
    margin-bottom: 8px;
    box-shadow: var(--shadow);
    transition: all 0.15s;
}
.result-row:hover { box-shadow: var(--shadow-hover); border-color: var(--gold); }

.result-rank {
    width: 32px; height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    flex-shrink: 0;
    background: var(--bg);
    color: var(--text-light);
}
.rr-1 { background: linear-gradient(135deg, var(--gold), #B8942A); color: #fff; }
.rr-2 { background: linear-gradient(135deg, var(--silver), #8A9AA8); color: #fff; }
.rr-3 { background: linear-gradient(135deg, var(--bronze), #B06A3A); color: #fff; }
.rr-n { background: #F0F2F6; color: var(--text-light); }

.result-photo {
    width: 44px; height: 44px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--border);
    flex-shrink: 0;
    background: var(--bg);
}
.result-info {
    flex: 1;
    min-width: 0;
}
.result-name {
    font-size: 14px;
    font-weight: 700;
    color: var(--primary);
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.result-name .winner-badge {
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 2px 12px;
    border-radius: 30px;
    background: var(--gold);
    color: #fff;
}
.result-class {
    font-size: 12px;
    color: var(--text-light);
}
.result-slogan {
    font-size: 11.5px;
    color: #888;
    font-style: italic;
    margin-top: 2px;
}
.result-bar-wrap {
    width: 100%;
    height: 5px;
    background: #E8ECF2;
    border-radius: 3px;
    overflow: hidden;
    margin-top: 6px;
}
.result-bar {
    height: 100%;
    border-radius: 3px;
    background: var(--secondary);
    transition: width 1.5s cubic-bezier(0.22, 1, 0.36, 1);
}
.result-votes {
    text-align: right;
    flex-shrink: 0;
    min-width: 60px;
}
.result-votes .count {
    font-size: 20px;
    font-weight: 800;
    color: var(--primary);
    line-height: 1;
}
.result-votes .pct {
    font-size: 11px;
    color: var(--text-light);
    font-weight: 500;
}

/* ── GROUPES CLASSE ── */
.class-group {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    margin-bottom: 16px;
    box-shadow: var(--shadow);
    overflow: hidden;
}
.class-group-head {
    padding: 14px 20px;
    background: #F8FAFC;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    font-weight: 700;
    color: var(--primary);
}
.class-group-head .total-votes {
    margin-left: auto;
    font-size: 12px;
    font-weight: 500;
    color: var(--text-light);
}
.class-group-body { padding: 14px 16px; }

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .results-page { padding: 20px 12px 60px; }
    .results-header { padding: 20px 16px; flex-direction: column; align-items: stretch; }
    .results-header .header-left { flex-wrap: wrap; }
    .stats-row { grid-template-columns: repeat(2, 1fr); gap: 10px; }
    .stat-value { font-size: 24px; }
    .podium { flex-direction: column; align-items: center; gap: 24px; padding: 20px; }
    .podium-item { max-width: 100%; }
    .podium-item.rank-1 .podium-photo { width: 80px; height: 80px; }
    .section-header { flex-direction: column; align-items: flex-start; gap: 4px; }
    .result-row { flex-wrap: wrap; padding: 12px 14px; }
    .result-rank { width: 26px; height: 26px; font-size: 11px; }
    .result-photo { width: 36px; height: 36px; }
}
@media (max-width: 480px) {
    .stats-row { grid-template-columns: 1fr 1fr; gap: 8px; }
    .stat-card { padding: 12px 14px; }
    .stat-value { font-size: 20px; }
}
</style>

<div class="results-page">

    <!-- ── EN-TÊTE ── -->
    <div class="results-header">
        <div class="header-left">
            <div class="seal">🗳️</div>
            <div>
                <h1>Résultats officiels</h1>
                <div class="subtitle">
                    Année scolaire <strong><?= htmlspecialchars($year['year']) ?></strong> &mdash;
                    Scrutin du <?= date('d/m/Y') ?>
                </div>
            </div>
        </div>
        <div class="status-badge">
            <?php if ($elSession && $elSession['is_open']): ?>
                <span class="dot open"></span> Scrutin en cours
            <?php else: ?>
                <span class="dot closed"></span> Scrutin clôturé
            <?php endif; ?>
        </div>
    </div>

    <!-- ── STATS ── -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-value"><?= $totalVoters ?></div>
            <div class="stat-label">Votants</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= $totalCmdVotes ?></div>
            <div class="stat-label">Votes Commandant</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= array_sum(array_column($allChefs, 'votes')) ?></div>
            <div class="stat-label">Votes Chefs de classe</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= count($commandants) + count($allChefs) ?></div>
            <div class="stat-label">Candidats</div>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════ -->
    <!-- ── SECTION COMMANDANT ── -->
    <div class="section">
        <div class="section-header">
            <h2><i>🏅</i> Commandant des élèves</h2>
            <span class="count-badge"><?= count($commandants) ?> candidat<?= count($commandants) > 1 ? 's' : '' ?></span>
        </div>

        <?php if (empty($commandants)): ?>
            <div style="text-align:center;padding:48px 20px;background:var(--card);border-radius:var(--radius);border:1px solid var(--border);color:var(--text-light);">
                <div style="font-size:36px;margin-bottom:12px;">📭</div>
                <p style="font-weight:500;">Aucun candidat enregistré pour ce poste</p>
            </div>
        <?php else: ?>

            <!-- Podium -->
            <?php if (count($commandants) >= 1): ?>
            <div class="podium">
                <?php
                $podiumOrder = [];
                if (count($commandants) >= 2) $podiumOrder[] = $commandants[1];
                $podiumOrder[] = $commandants[0];
                if (count($commandants) >= 3) $podiumOrder[] = $commandants[2];

                $rankClasses = ['rank-2','rank-1','rank-3'];
                $medals = ['🥈','🥇','🥉'];
                $barColors = ['#A8B5C4','#C8A84E','#CD7F4A'];
                foreach ($podiumOrder as $i => $c):
                    $pct = $totalCmdVotes > 0 ? round(($c['votes'] / $totalCmdVotes) * 100) : 0;
                    $photo = !empty($c['photo']) ? 'images/student/'.$c['photo'] : 'images/user/user.png';
                    $classLabel = ($c['class'] ?? '').' '.($c['options'] ?? '');
                ?>
                    <div class="podium-item <?= $rankClasses[$i] ?>">
                        <div class="podium-rank-icon"><?= $medals[$i] ?></div>
                        <img class="podium-photo" src="<?= $photo ?>" onerror="this.src='images/user/user.png'" alt="photo">
                        <div class="podium-name"><?= htmlspecialchars($c['fname'].' '.$c['lname']) ?></div>
                        <div class="podium-class"><?= htmlspecialchars($classLabel) ?></div>
                        <div class="podium-votes"><?= $c['votes'] ?> vote<?= $c['votes'] != 1 ? 's' : '' ?></div>
                        <div class="podium-bar-wrap">
                            <div class="podium-bar" data-w="<?= $pct ?>" style="background:<?= $barColors[$i] ?>;width:0;"></div>
                        </div>
                        <div style="font-size:11px;color:var(--text-light);font-weight:500;margin-top:4px;"><?= $pct ?>%</div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Liste complète -->
            <?php foreach ($commandants as $i => $c):
                $pct = $totalCmdVotes > 0 ? round(($c['votes'] / $totalCmdVotes) * 100) : 0;
                $photo = !empty($c['photo']) ? 'images/student/'.$c['photo'] : 'images/user/user.png';
                $rank = $i + 1;
                $rkCls = $rank === 1 ? 'rr-1' : ($rank === 2 ? 'rr-2' : ($rank === 3 ? 'rr-3' : 'rr-n'));
                $classLabel = ($c['class'] ?? '').' '.($c['options'] ?? '');
            ?>
                <div class="result-row">
                    <div class="result-rank <?= $rkCls ?>"><?= $rank ?></div>
                    <img class="result-photo" src="<?= $photo ?>" onerror="this.src='images/user/user.png'" alt="photo">
                    <div class="result-info">
                        <div class="result-name">
                            <?= htmlspecialchars(strtoupper($c['fname']).' '.$c['lname']) ?>
                            <?= $rank === 1 && $c['votes'] > 0 ? '<span class="winner-badge">Élu</span>' : '' ?>
                        </div>
                        <div class="result-class"><?= htmlspecialchars($classLabel) ?></div>
                        <?php if (!empty($c['slogan'])): ?>
                            <div class="result-slogan">"<?= htmlspecialchars($c['slogan']) ?>"</div>
                        <?php endif; ?>
                        <div class="result-bar-wrap">
                            <div class="result-bar" data-w="<?= $pct ?>" style="width:0;background:<?= $rank === 1 ? 'var(--gold)' : 'var(--secondary)' ?>;"></div>
                        </div>
                    </div>
                    <div class="result-votes">
                        <div class="count"><?= $c['votes'] ?></div>
                        <div class="pct"><?= $pct ?>%</div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- ════════════════════════════════════════════════ -->
    <!-- ── SECTION CHEFS DE CLASSE ── -->
    <div class="section">
        <div class="section-header">
            <h2><i>📋</i> Chefs de classe</h2>
            <span class="count-badge"><?= count($chefsByClass) ?> classe<?= count($chefsByClass) > 1 ? 's' : '' ?></span>
        </div>

        <?php if (empty($chefsByClass)): ?>
            <div style="text-align:center;padding:48px 20px;background:var(--card);border-radius:var(--radius);border:1px solid var(--border);color:var(--text-light);">
                <div style="font-size:36px;margin-bottom:12px;">📭</div>
                <p style="font-weight:500;">Aucun candidat enregistré pour ce poste</p>
            </div>
        <?php else: ?>
            <?php foreach ($chefsByClass as $gClassId => $group): ?>
                <div class="class-group">
                    <div class="class-group-head">
                        <span>🏛️</span>
                        <?= htmlspecialchars($group['label']) ?>
                        <span class="total-votes"><?= $group['total'] ?> vote<?= $group['total'] != 1 ? 's' : '' ?></span>
                    </div>
                    <div class="class-group-body">
                        <?php foreach ($group['candidates'] as $i => $c):
                            $pct = $group['total'] > 0 ? round(($c['votes'] / $group['total']) * 100) : 0;
                            $photo = !empty($c['photo']) ? 'images/student/'.$c['photo'] : 'images/user/user.png';
                            $rank = $i + 1;
                            $rkCls = $rank === 1 ? 'rr-1' : ($rank === 2 ? 'rr-2' : ($rank === 3 ? 'rr-3' : 'rr-n'));
                        ?>
                            <div class="result-row" style="box-shadow:none;border-color:#E8ECF2;">
                                <div class="result-rank <?= $rkCls ?>"><?= $rank ?></div>
                                <img class="result-photo" src="<?= $photo ?>" onerror="this.src='images/user/user.png'" alt="photo">
                                <div class="result-info">
                                    <div class="result-name">
                                        <?= htmlspecialchars(strtoupper($c['lname']).' '.$c['fname']) ?>
                                        <?= $rank === 1 && $c['votes'] > 0 ? '<span class="winner-badge">Élu</span>' : '' ?>
                                    </div>
                                    <?php if (!empty($c['slogan'])): ?>
                                        <div class="result-slogan">"<?= htmlspecialchars($c['slogan']) ?>"</div>
                                    <?php endif; ?>
                                    <div class="result-bar-wrap">
                                        <div class="result-bar" data-w="<?= $pct ?>" style="width:0;background:<?= $rank === 1 ? 'var(--gold)' : 'var(--secondary)' ?>;"></div>
                                    </div>
                                </div>
                                <div class="result-votes">
                                    <div class="count"><?= $c['votes'] ?></div>
                                    <div class="pct"><?= $pct ?>%</div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- ── MENTION LÉGALE ── -->
    <div style="max-width:1100px;margin:20px auto 0;padding:14px 20px;background:var(--card);border-radius:var(--radius);border:1px solid var(--border);text-align:center;font-size:11px;color:var(--text-light);">
        <span>⚖️ Résultats provisoires — Commission électorale</span>
        <?php if ($elSession && $elSession['is_open']): ?>
            <span style="display:inline-block;margin-left:16px;padding:2px 12px;background:#ECFDF5;color:#065F46;border-radius:30px;font-weight:600;">● Mise à jour automatique</span>
        <?php endif; ?>
    </div>
</div>

<script>
// ── Animation des barres ──
window.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        document.querySelectorAll('[data-w]').forEach(function(el) {
            el.style.width = el.dataset.w + '%';
        });
    }, 300);
});

// ── Rafraîchissement si scrutin ouvert ──
<?php if ($elSession && $elSession['is_open']): ?>
setTimeout(function() { location.reload(); }, 30000);
<?php endif; ?>
</script>

<?php include_once("footer.php"); ?>