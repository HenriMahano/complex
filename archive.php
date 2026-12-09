<?php 
if (session_status() == PHP_SESSION_NONE) session_start();

require_once("permission.php");
protectPage(['Prefet', 'DD','DE','Admin','Eleve','Comptable','library','Cyber_IT','Secretaire']);
require_once("session_check.php");
require_once('config.php');

$stuObj = new student();

$limit  = 48;
$page   = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$totalStudents = $stuObj->countsStudents();
$totalPages    = ceil($totalStudents / $limit);
$students      = $stuObj->fetchPaginated($limit, $offset);

include_once('head.php');
include_once('nav.php');
?>

<style>
:root {
    --primary: #0f172a;
    --primary-light: #1e293b;
    --primary-gradient: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
    --accent: #2563eb;
    --accent-light: #3b82f6;
    --accent-gradient: linear-gradient(135deg, #2563eb, #7c3aed);
    --success: #10b981;
    --gold: #f59e0b;
    --surface: #f1f5f9;
    --card: #ffffff;
    --border: #e2e8f0;
    --text: #0f172a;
    --text-muted: #64748b;
    --shadow: 0 1px 3px rgba(0,0,0,0.06), 0 6px 16px rgba(0,0,0,0.04);
    --shadow-lg: 0 4px 24px rgba(15,23,42,0.08);
    --radius: 16px;
    --radius-sm: 10px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.midde_cont {
    background: var(--surface);
    min-height: 100vh;
    padding: 24px 0 60px;
}

/* ── HEADER ── */
.page-header {
    background: var(--primary-gradient);
    border-radius: var(--radius);
    padding: 28px 36px;
    margin: 0 16px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    box-shadow: 0 8px 32px rgba(15,23,42,0.15);
    position: relative;
    overflow: hidden;
}
.page-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: rgba(37,99,235,0.08);
    border-radius: 50%;
    pointer-events: none;
}
.page-header::after {
    content: '';
    position: absolute;
    bottom: -40%;
    left: -10%;
    width: 200px;
    height: 200px;
    background: rgba(251,191,36,0.05);
    border-radius: 50%;
    pointer-events: none;
}
.page-header-left {
    display: flex;
    align-items: center;
    gap: 18px;
    position: relative;
    z-index: 1;
}
.page-header-icon {
    width: 52px;
    height: 52px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(4px);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #fbbf24;
    border: 1px solid rgba(255,255,255,0.08);
}
.page-header h1 {
    font-size: 22px;
    font-weight: 800;
    color: #fff;
    margin: 0;
    letter-spacing: -0.3px;
}
.page-header .subtitle {
    font-size: 13px;
    color: rgba(255,255,255,0.6);
    margin: 2px 0 0;
}
.page-header .stats-badge {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(255,255,255,0.10);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 30px;
    padding: 8px 20px;
    backdrop-filter: blur(4px);
    position: relative;
    z-index: 1;
}
.stats-badge .stat-item {
    display: flex;
    align-items: center;
    gap: 6px;
    color: rgba(255,255,255,0.8);
    font-size: 12px;
    font-weight: 600;
}
.stats-badge .stat-item strong {
    color: #fff;
    font-size: 16px;
}
.stats-badge .stat-divider {
    color: rgba(255,255,255,0.20);
}

/* ── STATS ROW ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin: 0 16px 24px;
}
.stat-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 18px 20px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 14px;
}
.stat-card:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-2px);
}
.stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.stat-icon.blue { background: #dbeafe; color: #2563eb; }
.stat-icon.green { background: #d1fae5; color: #10b981; }
.stat-icon.gold { background: #fef3c7; color: #f59e0b; }
.stat-content .stat-number {
    font-size: 24px;
    font-weight: 900;
    color: var(--text);
    line-height: 1.2;
}
.stat-content .stat-label {
    font-size: 11px;
    color: var(--text-muted);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

/* ── SEARCH BAR ── */
.search-bar {
    margin: 0 16px 24px;
    background: var(--card);
    border-radius: var(--radius);
    padding: 16px 20px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    display: flex;
    gap: 12px;
    align-items: center;
}
.search-bar .search-wrap {
    flex: 1;
    position: relative;
}
.search-bar .search-wrap input {
    width: 100%;
    padding: 10px 14px 10px 40px;
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 13px;
    background: var(--card);
    transition: var(--transition);
}
.search-bar .search-wrap input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.08);
}
.search-bar .search-wrap i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
}
.search-bar .btn-reset {
    padding: 10px 20px;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 13px;
    color: var(--text-muted);
    cursor: pointer;
    transition: var(--transition);
    white-space: nowrap;
}
.search-bar .btn-reset:hover {
    background: var(--border);
    color: var(--text);
}

/* ── GRID ── */
.archive-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
    gap: 18px;
    padding: 0 16px 28px;
}

.archive-card {
    background: var(--card);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    overflow: hidden;
    transition: var(--transition);
    cursor: pointer;
    box-shadow: var(--shadow);
}
.archive-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-lg);
    border-color: var(--accent);
}
.archive-card .card-image {
    position: relative;
    overflow: hidden;
    background: var(--surface);
}
.archive-card .card-image img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}
.archive-card:hover .card-image img {
    transform: scale(1.04);
}
.archive-card .card-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0,0,0,0.60);
    backdrop-filter: blur(4px);
    color: #fff;
    padding: 2px 10px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.3px;
}
.archive-card .card-body {
    padding: 12px 14px 14px;
}
.archive-card .card-body .student-name {
    font-weight: 700;
    color: var(--text);
    font-size: 13px;
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.archive-card .card-body .student-matricule {
    font-size: 11px;
    color: var(--text-muted);
    font-family: 'Courier New', monospace;
}
.archive-card .card-body .student-class {
    font-size: 11px;
    color: var(--text-muted);
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
}
.archive-card .card-body .student-class i {
    font-size: 12px;
    color: var(--accent);
}

/* ── EMPTY STATE ── */
.archive-empty {
    grid-column: 1/-1;
    text-align: center;
    padding: 80px 20px;
    color: var(--text-muted);
}
.archive-empty i {
    font-size: 56px;
    display: block;
    margin-bottom: 16px;
    opacity: 0.25;
    color: var(--text-muted);
}
.archive-empty h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 4px;
}

/* ── PAGINATION ── */
.pagination-wrap {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    padding: 0 16px 36px;
    flex-wrap: wrap;
}
.page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    height: 38px;
    padding: 0 14px;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 600;
    border: 2px solid var(--border);
    background: var(--card);
    color: var(--text);
    text-decoration: none;
    transition: var(--transition);
}
.page-btn:hover {
    background: #eff6ff;
    border-color: var(--accent);
    color: var(--accent);
}
.page-btn.active {
    background: var(--accent-gradient);
    border-color: var(--accent);
    color: #fff;
    box-shadow: 0 4px 16px rgba(37,99,235,0.25);
}
.page-btn.disabled {
    opacity: 0.35;
    pointer-events: none;
}
.page-info {
    font-size: 13px;
    color: var(--text-muted);
    padding: 0 8px;
}

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
    .stats-row {
        grid-template-columns: repeat(3, 1fr);
    }
}
@media (max-width: 768px) {
    .page-header {
        padding: 20px;
        margin: 0 8px 20px;
        flex-direction: column;
        align-items: stretch;
    }
    .page-header .stats-badge {
        justify-content: space-around;
        flex-wrap: wrap;
    }
    .stats-row {
        margin: 0 8px 16px;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .stat-card { padding: 14px 16px; }
    .stat-content .stat-number { font-size: 20px; }
    .search-bar {
        margin: 0 8px 16px;
        flex-direction: column;
        align-items: stretch;
    }
    .search-bar .btn-reset { width: 100%; justify-content: center; }
    .archive-grid {
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        padding: 0 8px 20px;
        gap: 12px;
    }
    .archive-card .card-image img { height: 140px; }
}
@media (max-width: 480px) {
    .page-header h1 { font-size: 18px; }
    .page-header-icon { width: 40px; height: 40px; font-size: 18px; }
    .stats-row { grid-template-columns: 1fr 1fr; gap: 8px; }
    .stat-card { padding: 10px 12px; }
    .stat-icon { width: 36px; height: 36px; font-size: 14px; }
    .stat-content .stat-number { font-size: 18px; }
    .archive-grid { grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); }
    .archive-card .card-image img { height: 110px; }
    .archive-card .card-body .student-name { font-size: 11px; }
}
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <!-- ═══════ HEADER ═══════ -->
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-header-icon">
                <i class="fa fa-archive"></i>
            </div>
            <div>
                <h1>Archive des élèves</h1>
                <div class="subtitle">
                    <i class="fa fa-calendar" style="margin-right:6px;"></i>
                    Galerie photo des élèves inscrits
                </div>
            </div>
        </div>
        <div class="stats-badge">
            <span class="stat-item">
                <i class="fa fa-users"></i>
                <strong><?= number_format($totalStudents) ?></strong> total
            </span>
            <span class="stat-divider">|</span>
            <span class="stat-item">
                <i class="fa fa-arrow-right"></i>
                <strong><?= $page ?></strong> / <?= max(1, $totalPages) ?>
            </span>
        </div>
    </div>

    <!-- ═══════ STATS ═══════ -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fa fa-users"></i></div>
            <div class="stat-content">
                <div class="stat-number"><?= number_format($totalStudents) ?></div>
                <div class="stat-label">Total élèves</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fa fa-check-circle"></i></div>
            <div class="stat-content">
                <div class="stat-number"><?= number_format(min($totalStudents, ($page * $limit))) ?></div>
                <div class="stat-label">Affichés sur cette page</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gold"><i class="fa fa-file-pdf-o"></i></div>
            <div class="stat-content">
                <div class="stat-number"><?= $totalPages ?></div>
                <div class="stat-label">Pages disponibles</div>
            </div>
        </div>
    </div>

    <!-- ═══════ SEARCH BAR ═══════ -->
    <div class="search-bar">
        <div class="search-wrap">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" placeholder="Rechercher un élève par nom ou matricule..." onkeyup="filterStudents()">
        </div>
        <button class="btn-reset" onclick="resetFilters()">
            <i class="fa fa-undo"></i> Réinitialiser
        </button>
    </div>

    <!-- ═══════ GRID ═══════ -->
    <div class="archive-grid" id="gridContainer">
        <?php if (count($students) > 0): ?>
            <?php foreach ($students as $s): ?>
                <div class="archive-card" data-name="<?= htmlspecialchars(strtolower($s['fname'].' '.$s['lname'])) ?>" data-matricule="<?= htmlspecialchars($s['matricule']) ?>">
                    <div class="card-image">
                        <a data-fancybox="gallery" href="images/student/<?= htmlspecialchars($s['image']) ?>">
                            <img loading="lazy"
                                 src="images/student/<?= htmlspecialchars($s['image']) ?>"
                                 alt="<?= htmlspecialchars($s['matricule']) ?>"
                                 onerror="this.src='images/user/user.png'">
                        </a>
                        <span class="card-badge"><?= htmlspecialchars($s['matricule']) ?></span>
                    </div>
                    <div class="card-body">
                        <div class="student-name center"><?= htmlspecialchars($s['fname'] . ' ' . $s['lname'])?></div>
                        <div class="student-matricule center"><?= htmlspecialchars($s['sname']) ?></div>
                        <div class="student-class">
                            <i class="fa fa-graduation-cap"></i>
                            Inscrit
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="archive-empty">
                <i class="fa fa-inbox"></i>
                <h3>Aucun élève trouvé</h3>
                <p>Aucun élève n'est enregistré dans l'archive.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- ═══════ PAGINATION ═══════ -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination-wrap">
        <a class="page-btn <?= $page <= 1 ? 'disabled' : '' ?>" href="?page=<?= $page - 1 ?>">
            <i class="fa fa-chevron-left"></i>
        </a>

        <?php
        $start = max(1, $page - 2);
        $end   = min($totalPages, $page + 2);
        if ($start > 1): ?>
            <a class="page-btn" href="?page=1">1</a>
            <?php if ($start > 2): ?><span class="page-info">…</span><?php endif; ?>
        <?php endif; ?>

        <?php for ($i = $start; $i <= $end; $i++): ?>
            <a class="page-btn <?= $i == $page ? 'active' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if ($end < $totalPages): ?>
            <?php if ($end < $totalPages - 1): ?><span class="page-info">…</span><?php endif; ?>
            <a class="page-btn" href="?page=<?= $totalPages ?>"><?= $totalPages ?></a>
        <?php endif; ?>

        <a class="page-btn <?= $page >= $totalPages ? 'disabled' : '' ?>" href="?page=<?= $page + 1 ?>">
            <i class="fa fa-chevron-right"></i>
        </a>
    </div>
    <?php endif; ?>

</div>
</div>

<script>
// ── FILTER STUDENTS ──
function filterStudents() {
    const query = document.getElementById('searchInput').value.toLowerCase().trim();
    
    const cards = document.querySelectorAll('#gridContainer .archive-card');
    cards.forEach(card => {
        const name = card.dataset.name || '';
        const matricule = card.dataset.matricule || '';
        const match = name.includes(query) || matricule.includes(query);
        card.style.display = match ? 'block' : 'none';
    });
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    filterStudents();
}

// ── KEYBOARD SHORTCUT: Ctrl+F pour focus recherche ──
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        document.getElementById('searchInput').focus();
    }
    if (e.key === 'Escape') {
        document.getElementById('searchInput').blur();
    }
});

// ── FANCYBOX INIT ──
document.addEventListener('DOMContentLoaded', function() {
    if (typeof Fancybox !== 'undefined') {
        Fancybox.bind('[data-fancybox="gallery"]', {
            Thumbs: false,
            Toolbar: {
                display: {
                    left: ['infobar'],
                    middle: ['zoomIn', 'zoomOut', 'rotateCCW', 'rotateCW'],
                    right: ['close']
                }
            }
        });
    }
});
</script>

<?php include_once('footer.php'); ?>