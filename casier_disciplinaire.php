<?php
session_start();
require_once("permission.php");
protectPage(['Prefet','DD']);
require_once("session_check.php");
require_once("config.php");
include_once("head.php");

// Classe pour la gestion du casier disciplinaire
class CasierDisciplinaire {
    private $db;
    
    public function __construct() {
        try {
            $this->db = new PDO(DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PWD);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    public function getActiveYear() {
        $sql = "SELECT id FROM year_tb WHERE active = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : 0;
    }

    public function addCasier($data) {
        $sql = "INSERT INTO casier_disciplinaire 
                (eleve_id, classe_id, date_incident, type_incident, 
                 gravite, description, sanction_appliquee, duree_sanction, 
                 decision_direction, parent_contacte, statut, created_by) 
                VALUES 
                (:eleve_id, :classe_id, :date_incident, :type_incident,
                 :gravite, :description, :sanction_appliquee, :duree_sanction,
                 :decision_direction, :parent_contacte, :statut, :created_by)";
        
        $stmt = $this->db->prepare($sql);
        $data['created_by'] = $_SESSION['id'] ?? 1;
        return $stmt->execute($data);
    }

    public function updateCasier($id, $data) {
        $sql = "UPDATE casier_disciplinaire SET 
                eleve_id = :eleve_id, classe_id = :classe_id, 
                date_incident = :date_incident, type_incident = :type_incident,
                gravite = :gravite, description = :description, 
                sanction_appliquee = :sanction_appliquee, duree_sanction = :duree_sanction,
                decision_direction = :decision_direction, parent_contacte = :parent_contacte, 
                statut = :statut
                WHERE id = :id";
        
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function deleteCasier($id) {
        $sql = "DELETE FROM casier_disciplinaire WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    // Regrouper les incidents par élève
    public function getGroupedIncidents($filters = []) {
        $year_id = $this->getActiveYear();
        
        $sql = "SELECT 
                    s.id as eleve_id,
                    s.sname as eleve_nom, 
                    s.lname as eleve_prenom,
                    s.fname as eleve_postnom, 
                    s.matricule, 
                    s.image,
                    (SELECT cl.class FROM student_enrollment_tb se 
                     LEFT JOIN class_tb cl ON se.class_id = cl.id 
                     WHERE se.student_id = s.id AND se.year_id = :year_id 
                     ORDER BY se.id DESC LIMIT 1) as class,
                    (SELECT cl.id FROM student_enrollment_tb se 
                     LEFT JOIN class_tb cl ON se.class_id = cl.id 
                     WHERE se.student_id = s.id AND se.year_id = :year_id 
                     ORDER BY se.id DESC LIMIT 1) as classe_id,
                    COUNT(c.id) as total_incidents,
                    SUM(CASE WHEN c.gravite = 'Légère' THEN 1 ELSE 0 END) as legeres,
                    SUM(CASE WHEN c.gravite = 'Modérée' THEN 1 ELSE 0 END) as moderees,
                    SUM(CASE WHEN c.gravite = 'Grave' THEN 1 ELSE 0 END) as graves,
                    SUM(CASE WHEN c.gravite = 'Très grave' THEN 1 ELSE 0 END) as tres_graves,
                    SUM(CASE WHEN c.statut = 'Ouvert' THEN 1 ELSE 0 END) as ouverts,
                    SUM(CASE WHEN c.statut = 'En cours' THEN 1 ELSE 0 END) as en_cours,
                    SUM(CASE WHEN c.statut = 'Clôturé' THEN 1 ELSE 0 END) as clotures,
                    MAX(c.date_incident) as dernier_incident
                FROM student_tb s
                INNER JOIN casier_disciplinaire c ON s.id = c.eleve_id";
        
        $params = ['year_id' => $year_id];
        
        if (!empty($filters['classe_id'])) {
            $sql .= " INNER JOIN student_enrollment_tb se2 ON s.id = se2.student_id 
                      AND se2.class_id = :classe_id 
                      AND se2.year_id = :year_id2 
                      AND se2.status = 'active'";
            $params['classe_id'] = $filters['classe_id'];
            $params['year_id2'] = $year_id;
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (s.sname LIKE :search OR s.lname LIKE :search OR s.matricule LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }
        
        $sql .= " GROUP BY s.id ORDER BY total_incidents DESC, s.sname ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer les incidents d'un élève spécifique
    public function getIncidentsByEleve($eleve_id) {
        $sql = "SELECT c.*, 
                       cl.class,
                       u.user_fname, u.user_lname
                FROM casier_disciplinaire c
                LEFT JOIN class_tb cl ON c.classe_id = cl.id
                LEFT JOIN user_tb u ON c.created_by = u.id
                WHERE c.eleve_id = :eleve_id
                ORDER BY c.date_incident DESC, c.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['eleve_id' => $eleve_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCasierById($id) {
        $sql = "SELECT c.*, 
                       s.sname as eleve_nom, s.lname as eleve_prenom, s.fname as eleve_postnom, s.matricule, s.image,
                       cl.class,
                       u.user_fname, u.user_lname
                FROM casier_disciplinaire c
                LEFT JOIN student_tb s ON c.eleve_id = s.id
                LEFT JOIN class_tb cl ON c.classe_id = cl.id
                LEFT JOIN user_tb u ON c.created_by = u.id
                WHERE c.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getStats($filters = []) {
        $sql = "SELECT 
                    COUNT(*) as total_incidents,
                    COUNT(DISTINCT eleve_id) as total_eleves,
                    SUM(CASE WHEN statut = 'Ouvert' THEN 1 ELSE 0 END) as ouverts,
                    SUM(CASE WHEN statut = 'En cours' THEN 1 ELSE 0 END) as en_cours,
                    SUM(CASE WHEN statut = 'Clôturé' THEN 1 ELSE 0 END) as clotures,
                    SUM(CASE WHEN gravite = 'Légère' THEN 1 ELSE 0 END) as legeres,
                    SUM(CASE WHEN gravite = 'Modérée' THEN 1 ELSE 0 END) as moderees,
                    SUM(CASE WHEN gravite = 'Grave' THEN 1 ELSE 0 END) as graves,
                    SUM(CASE WHEN gravite = 'Très grave' THEN 1 ELSE 0 END) as tres_graves
                FROM casier_disciplinaire
                WHERE 1=1";
        
        $params = [];
        if (!empty($filters['classe_id'])) {
            $sql .= " AND classe_id = :classe_id";
            $params['classe_id'] = $filters['classe_id'];
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getElevesByClasse($classe_id) {
        $year_id = $this->getActiveYear();
        $sql = "SELECT s.id, s.sname, s.lname, s.fname, s.matricule 
                FROM student_tb s
                INNER JOIN student_enrollment_tb se ON s.id = se.student_id
                WHERE se.class_id = :classe_id 
                AND se.year_id = :year_id
                AND se.status = 'active'
                ORDER BY s.sname, s.lname";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'classe_id' => $classe_id,
            'year_id' => $year_id
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllClasses() {
        $sql = "SELECT c.id, c.class, o.options as option_nom 
                FROM class_tb c
                LEFT JOIN option_tb o ON c.option_id = o.id
                ORDER BY c.class";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

$casierObj = new CasierDisciplinaire();

// Récupération des classes
$allClasses = $casierObj->getAllClasses();

// Récupération des filtres
$filters = [
    'classe_id' => isset($_GET['classe_id']) ? (int)$_GET['classe_id'] : 0,
    'search' => isset($_GET['search']) ? $_GET['search'] : ''
];

$elevesGrouped = $casierObj->getGroupedIncidents($filters);
$stats = $casierObj->getStats($filters);

// Types d'incidents
$types_incidents = ['Retard', 'Absence injustifiée', 'Violence verbale', 'Violence physique', 
                     'Bagarre', 'Tricherie', 'Refus d\'obéissance', 'Téléphone portable',
                     'Détérioration de matériel', 'Manque de respect', 'Autre'];

$gravites = ['Légère', 'Modérée', 'Grave', 'Très grave'];
$statuts = ['Ouvert', 'En cours', 'Clôturé'];

include_once("nav.php");
include_once("alerts.php");
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72; --red:#e03a3a;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef;
    --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:28px; flex-wrap:wrap; gap:12px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }

.card-pro {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.06);
}
.card-head {
    padding:16px 24px; border-bottom:1px solid var(--border);
    display:flex; align-items:center; justify-content:space-between;
}
.card-head h2 { font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.6px; color:var(--navy); margin:0; }

.fee-table { width:100%; border-collapse:collapse; font-size:13.5px; }
.fee-table thead tr { background:var(--navy); }
.fee-table thead th { padding:12px 14px; color:#fff; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; text-align:left; white-space:nowrap; }

.user-group-row {
    cursor:pointer; background:#f7f9fd;
    border-top:1px solid var(--border); border-bottom:1px solid var(--border);
    transition:background .12s;
}
.user-group-row:hover { background:#eef2fb; }
.user-group-row td:first-child { text-align:center; }

.user-group-caret {
    color:var(--accent); font-size:11px;
    transition:transform .2s;
    display:inline-block;
}
.user-group-caret.open { transform:rotate(90deg); }

.user-name { font-size:13.5px; color:var(--navy); }
.user-sub { font-size:11.5px; color:var(--muted); margin-top:2px; }

.fee-detail-row { background:#fff; border-bottom:1px solid #f0f2f7; }
.fee-detail-row:hover { background:#fafbff; }

.group-hidden { display: none !important; }

.empty-state {
    text-align:center; padding:50px; color:var(--muted);
}
.empty-state i { font-size:34px; display:block; margin-bottom:10px; opacity:.4; }

.btn-pro {
    display:inline-flex; align-items:center; gap:7px;
    padding:9px 16px; border-radius:7px; font-size:13px; font-weight:600;
    border:none; cursor:pointer; transition:opacity .15s, transform .1s; text-decoration:none;
}
.btn-pro:active { transform:scale(.97); }
.btn-primary-pro {
    background:var(--accent); color:#fff; border:1px solid var(--accent);
}
.btn-primary-pro:hover { background:#2455c4; color:#fff; }

.btn-edit  { background:#eef4ff; color:var(--accent); border:1px solid #c5d5f8; font-size:12px; padding:6px 10px; }
.btn-edit:hover { background:#dde8ff; }
.btn-del   { background:#fff0f0; color:var(--red); border:1px solid #f5b8b8; font-size:12px; padding:6px 10px; }
.btn-del:hover { background:#ffe0e0; }

.btn-view-eleve {
    width:28px; height:28px; border-radius:4px;
    border:1px solid var(--border);
    background:#eef4ff; color:var(--accent);
    cursor:pointer; display:inline-flex;
    align-items:center; justify-content:center;
    font-size:12px; transition:all .2s;
}
.btn-sm {
    width:28px; height:28px; border-radius:4px;
    border:1px solid var(--border);
    background:#eef4ff; color:var(--accent);
    cursor:pointer; display:inline-flex;
    align-items:center; justify-content:center;
    font-size:12px; transition:all .2s;
}
.btn-view-eleve:hover {
    background:var(--accent); color:#fff; border-color:var(--accent);
    transform:scale(1.05);
}
.btn-view-eleve:active { transform:scale(0.95); }

.badge-incident {
    display:inline-block; padding:2px 10px; border-radius:12px;
    font-size:11px; font-weight:700;
}
.badge-incident.total { background:#eef4ff; color:var(--accent); }
.badge-incident.legeres { background:#d1fae5; color:#065f46; }
.badge-incident.modeerees { background:#fef3c7; color:#92400e; }
.badge-incident.graves { background:#fee2e2; color:#991b1b; }
.badge-incident.tres-graves { background:#fecaca; color:#7f1d1d; }

.badge-statut {
    display:inline-block; padding:2px 12px; border-radius:12px;
    font-size:10px; font-weight:600;
}
.badge-statut.ouvert { background:#fef3c7; color:#92400e; }
.badge-statut.en-cours { background:#dbeafe; color:#1d4ed8; }
.badge-statut.cloture { background:#d1fae5; color:#065f46; }

.badge-gravite {
    display:inline-block; padding:2px 10px; border-radius:12px;
    font-size:10px; font-weight:600;
}
.badge-gravite.legere { background:#d1fae5; color:#065f46; }
.badge-gravite.modeeree { background:#fef3c7; color:#92400e; }
.badge-gravite.grave { background:#fee2e2; color:#991b1b; }
.badge-gravite.tres-grave { background:#fecaca; color:#7f1d1d; }

.stats-mini {
    display:flex; flex-wrap:wrap; gap:16px 30px;
    padding:12px 24px; background:#fafbfc; border-bottom:1px solid var(--border);
}
.stats-mini .stat-item {
    display:flex; align-items:center; gap:8px;
    font-size:13px; color:var(--muted);
}
.stats-mini .stat-item strong {
    font-size:18px; font-weight:800; color:var(--navy);
    margin-right:2px;
}
.stats-mini .stat-item .label { font-size:12px; }

/* Actions dans les détails */
.detail-actions {
    display:flex; gap:4px; align-items:center;
}
.detail-actions .btn-sm {
    padding:3px 8px; font-size:10px; border-radius:4px;
    border:1px solid var(--border); cursor:pointer;
    transition:all .15s;
    display:inline-flex; align-items:center; gap:3px;
}
.detail-actions .btn-sm:hover { transform:translateY(-1px); }
.detail-actions .btn-sm.edit {
    background:#eef4ff; color:var(--accent); border-color:#c5d5f8;
}
.detail-actions .btn-sm.edit:hover { background:#dde8ff; }
.detail-actions .btn-sm.delete {
    background:#fff0f0; color:var(--red); border-color:#f5b8b8;
}
.detail-actions .btn-sm.delete:hover { background:#ffe0e0; }

/* ── MODAL ── */
.modal-content {
    border-radius: var(--radius);
    border: none;
    box-shadow: 0 24px 80px rgba(0,0,0,0.2);
}
.modal-header {
    border-bottom: 2px solid var(--border);
    padding: 18px 24px;
    background: #fafbfc;
    border-radius: var(--radius) var(--radius) 0 0;
}
.modal-header h4 {
    font-weight: 700;
    color: var(--text);
}
.modal-body { padding: 24px; }
.modal-body .form-group { margin-bottom: 16px; }
.modal-body .form-group label {
    font-weight: 600;
    font-size: 13px;
    color: var(--text);
    display: block;
    margin-bottom: 4px;
}
.modal-body .form-group .form-control {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid var(--border);
    border-radius: 6px;
    font-size: 14px;
    transition: var(--transition);
}
.modal-body .form-group .form-control:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.10);
}
.modal-footer {
    border-top: 2px solid var(--border);
    padding: 16px 24px;
    background: #fafbfc;
    border-radius: 0 0 var(--radius) var(--radius);
}
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-gavel" style="color:var(--accent);margin-right:10px;"></i>Casier Disciplinaire</h1>
            <span>Suivi des incidents par élève — <?= count($elevesGrouped) ?> élève(s) concerné(s) — <?= $stats['total_incidents'] ?? 0 ?> incident(s)</span>
        </div>
         <?php if (hasRoleBtn(['DD'])): ?>
            <button class="btn-pro btn-primary-pro" onclick="openAddModal()">
                <i class="fa fa-plus"></i> Nouvel incident
            </button>
        <?php endif; ?>
    </div>

    <div class="px-3 px-md-4">
        <?php include_once("alerts.php"); ?>

        <!-- Filtres -->
        <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:20px;background:var(--card);padding:16px 24px;border-radius:var(--radius);border:1px solid var(--border);">
            <form method="GET" action="casier_disciplinaire.php" style="display:flex;flex-wrap:wrap;gap:12px;width:100%;align-items:flex-end;">
                <div style="flex:1;min-width:150px;">
                    <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:4px;">Classe</label>
                    <select name="classe_id" onchange="this.form.submit()" style="width:100%;padding:8px 12px;border:2px solid var(--border);border-radius:6px;font-size:13px;">
                        <option value="">Toutes les classes</option>
                        <?php foreach ($allClasses as $cl): ?>
                            <option value="<?= $cl['id'] ?>" <?= $filters['classe_id'] == $cl['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cl['class'] . ' - ' . $cl['option_nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="flex:1;min-width:150px;">
                    <label style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:4px;">Recherche</label>
                    <input type="text" name="search" placeholder="Nom, matricule..." value="<?= htmlspecialchars($filters['search']) ?>" style="width:100%;padding:8px 12px;border:2px solid var(--border);border-radius:6px;font-size:13px;">
                </div>
                <div style="flex:0 0 auto;">
                    <button type="submit" class="btn-pro btn-primary-pro" style="padding:8px 20px;font-size:13px;">
                        <i class="fa fa-filter"></i> Filtrer
                    </button>
                </div>
                <div style="flex:0 0 auto;">
                    <a href="casier_disciplinaire.php" class="btn-pro" style="background:#f5f5f5;color:var(--muted);border:1px solid var(--border);padding:8px 18px;font-size:13px;">
                        <i class="fa fa-refresh"></i> Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        <div class="card-pro">
            <div class="card-head">
                <h2>Incidents par élève</h2>
                <span style="font-size:13px;color:var(--muted);">
                    <?= count($elevesGrouped) ?> élève(s) · 
                    <?= $stats['total_incidents'] ?? 0 ?> incident(s)
                </span>
            </div>

            <!-- Mini stats -->
            <div class="stats-mini">
                <div class="stat-item">
                    <strong><?= $stats['ouverts'] ?? 0 ?></strong>
                    <span class="label" style="color:#92400e;">En attente</span>
                </div>
                <div class="stat-item">
                    <strong><?= $stats['clotures'] ?? 0 ?></strong>
                    <span class="label" style="color:#065f46;">Clôturés</span>
                </div>
                <div class="stat-item">
                    <strong><?= $stats['legeres'] ?? 0 ?></strong>
                    <span class="label" style="color:#065f46;">Légères</span>
                </div>
                <div class="stat-item">
                    <strong><?= $stats['moderees'] ?? 0 ?></strong>
                    <span class="label" style="color:#92400e;">Modérées</span>
                </div>
                <div class="stat-item">
                    <strong><?= $stats['graves'] ?? 0 ?></strong>
                    <span class="label" style="color:#991b1b;">Graves</span>
                </div>
                <div class="stat-item">
                    <strong><?= $stats['tres_graves'] ?? 0 ?></strong>
                    <span class="label" style="color:#7f1d1d;">Très graves</span>
                </div>
            </div>

            <div style="padding:14px 24px;">
                <input type="text" id="searchInput" class="form-control" placeholder="Rechercher un élève par nom, prénom ou matricule..." style="border:2px solid var(--border);border-radius:6px;padding:10px 14px;font-size:13px;width:100%;">
            </div>

            <div class="table-responsive">
                <table class="fee-table" id="casierTable">
                    <thead>
                        <tr>
                            <th style="width:30px;"></th>
                            <th>Élève</th>
                            <th>Classe</th>
                            <th style="text-align:center;">Total</th>
                            <th>Gravités</th>
                            <th style="text-align:center;">Dernier</th>
                            <th style="text-align:center;">Statut</th>
                            <th style="text-align:center;width:50px;">Détails</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($elevesGrouped)): ?>
                            <tr>
                                <td colspan="8" class="empty-state">
                                    <i class="fa fa-inbox"></i>
                                    Aucun incident enregistré
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($elevesGrouped as $index => $eleve): 
                                $groupId = 'eleve-' . $index;
                                $searchData = htmlspecialchars(strtolower($eleve['eleve_nom'] . ' ' . $eleve['eleve_postnom'] . ' ' . $eleve['eleve_prenom'] . ' ' . $eleve['matricule']));
                            ?>
                                <!-- Ligne d'en-tête de l'élève -->
                                <tr class="user-group-row" data-group="<?= $groupId ?>" data-search="<?= $searchData ?>">
                                    <td>
                                        <i class="fa fa-chevron-right user-group-caret" data-group="<?= $groupId ?>"></i>
                                    </td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <?php if (!empty($eleve['image'])): ?>
                                                <img src="images/student/<?= htmlspecialchars($eleve['image']) ?>" 
                                                     alt="Photo" style="width:32px;height:32px;border-radius:8px;object-fit:cover;border:1px solid var(--border);">
                                            <?php else: ?>
                                                <div style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#eef2ff,#dbeafe);display:flex;align-items:center;justify-content:center;font-size:14px;color:var(--accent);border:1px solid var(--border);">
                                                    <i class="fa fa-user"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong class="user-name">
                                                    <?= htmlspecialchars($eleve['eleve_postnom'] ?? '') ?> <?= htmlspecialchars($eleve['eleve_prenom'] ?? '') ?> <?= htmlspecialchars($eleve['eleve_nom'] ?? '') ?>
                                                </strong>
                                                <div class="user-sub"><?= htmlspecialchars($eleve['matricule'] ?? '') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="background:#f1f5f9;padding:2px 12px;border-radius:4px;font-size:12px;">
                                            <?= htmlspecialchars($eleve['class'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td style="text-align:center;">
                                        <span class="badge-incident total" style="font-size:16px;padding:4px 14px;">
                                            <?= $eleve['total_incidents'] ?? 0 ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display:flex;flex-wrap:wrap;gap:3px;">
                                            <?php if (($eleve['legeres'] ?? 0) > 0): ?>
                                                <span class="badge-incident legeres">Legère <?= $eleve['legeres'] ?></span>
                                            <?php endif; ?>
                                            <?php if (($eleve['moderees'] ?? 0) > 0): ?>
                                                <span class="badge-incident modeerees">Modérée <?= $eleve['moderees'] ?></span>
                                            <?php endif; ?>
                                            <?php if (($eleve['graves'] ?? 0) > 0): ?>
                                                <span class="badge-incident graves">Grave <?= $eleve['graves'] ?></span>
                                            <?php endif; ?>
                                            <?php if (($eleve['tres_graves'] ?? 0) > 0): ?>
                                                <span class="badge-incident tres-graves">Très Grave <?= $eleve['tres_graves'] ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td style="text-align:center;font-size:12px;color:var(--muted);">
                                        <?= $eleve['dernier_incident'] ? date("d/m/Y", strtotime($eleve['dernier_incident'])) : '-' ?>
                                    </td>
                                    <td style="text-align:center;">
                                        <?php if (($eleve['ouverts'] ?? 0) > 0): ?>
                                            <span class="badge-statut ouvert"><?= $eleve['ouverts'] ?></span>
                                        <?php elseif (($eleve['en_cours'] ?? 0) > 0): ?>
                                            <span class="badge-statut en-cours"><?= $eleve['en_cours'] ?></span>
                                        <?php elseif (($eleve['clotures'] ?? 0) > 0): ?>
                                            <span class="badge-statut cloture"><?= $eleve['clotures'] ?></span>
                                        <?php else: ?>
                                            <span style="color:var(--muted);font-size:11px;">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align:center;">
                                        <button class="btn-view-eleve" onclick="event.stopPropagation();viewEleveDetails(<?= $eleve['eleve_id'] ?>, '<?= htmlspecialchars($eleve['eleve_nom'] . ' ' . $eleve['eleve_prenom']) ?>')" title="Voir tous les incidents">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Lignes détail des incidents -->
                                <?php 
                                    $incidents = $casierObj->getIncidentsByEleve($eleve['eleve_id']);
                                    foreach ($incidents as $incident): 
                                        $detailSearch = $searchData . ' ' . strtolower($incident['type_incident'] . ' ' . $incident['gravite']);
                                ?>
                                    <tr class="fee-detail-row <?= $groupId ?> group-hidden" data-search="<?= htmlspecialchars($detailSearch) ?>">
                                        <td></td>
                                        <td colspan="7" style="padding-left:38px !important;">
                                            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:4px 0;font-size:12px;">
                                                <span style="font-weight:600;color:var(--muted);font-size:10px;min-width:60px;">
                                                    <i class="fa fa-calendar" style="color:var(--accent);margin-right:4px;"></i>
                                                    <?= date("d/m/Y H:i", strtotime($incident['date_incident'])) ?>
                                                </span>
                                                <span style="font-weight:600;color:var(--navy);font-size:12px;">
                                                    <?= htmlspecialchars($incident['type_incident']) ?>
                                                </span>
                                                <span class="badge-gravite <?= strtolower(str_replace(' ', '-', $incident['gravite'])) ?>">
                                                    <?= htmlspecialchars($incident['gravite']) ?>
                                                </span>
                                                <?php if ($incident['sanction_appliquee']): ?>
                                                    <span style="color:var(--muted);background:#f0f1f5;padding:2px 8px;border-radius:4px;font-size:11px;">
                                                        <i class="fa fa-gavel" style="margin-right:4px;"></i>
                                                        <?= htmlspecialchars($incident['sanction_appliquee']) ?>
                                                    </span>
                                                <?php endif; ?>
                                                <span class="badge-statut <?= strtolower(str_replace(' ', '-', $incident['statut'])) ?>">
                                                    <?= htmlspecialchars($incident['statut']) ?>
                                                </span>
                                                <?php if ($incident['parent_contacte'] == 1): ?>
                                                    <span style="font-size:10px;color:#065f46;background:#d1fae5;padding:2px 8px;border-radius:4px;">
                                                        <i class="fa fa-phone"></i> Parent
                                                    </span>
                                                <?php endif; ?>
                                                <?php if (!empty($incident['description'])): ?>
                                                    <span style="color:var(--muted);font-size:11px;background:#f8f9fc;padding:2px 10px;border-radius:4px;border-left:2px solid var(--accent);max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                                        <?= htmlspecialchars($incident['description']) ?>
                                                    </span>
                                                <?php endif; ?>
                                                <!-- Actions sur l'incident -->
                                                <span style="margin-left:auto;display:flex;gap:3px;">
                                                     <?php if (hasRoleBtn(['DD'])): ?>
                                                            <button class="btn-sm edit btn-success" onclick="event.stopPropagation();editIncident(<?= $incident['id'] ?>)" title="Modifier">
                                                            <i class="fa fa-pencil"></i>
                                                            </button>
                                                            <button class="btn-sm delete btn-danger" onclick="event.stopPropagation();deleteIncident(<?= $incident['id'] ?>)" title="Supprimer">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<!-- ═══════ MODAL AJOUT / MODIFICATION ═══════ -->
<div class="modal fade" id="addCasierModal" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">

    <div class="modal-header">
        <h4 id="modalTitle"><i class="fa fa-plus-circle" style="color:var(--accent);margin-right:10px;"></i>Nouvel incident</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>

    <form action="casier_disciplinaire_process.php" method="POST" id="casierForm">
        <input type="hidden" name="req" id="formReq" value="add">
        <input type="hidden" name="id" id="formId" value="">

        <div class="modal-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Classe <span class="text-danger">*</span></label>
                        <select name="classe_id" id="classe_input" class="form-control" required onchange="loadEleves(this.value)">
                            <option value="">— Choisir —</option>
                            <?php foreach ($allClasses as $cl): ?>
                                <option value="<?= $cl['id'] ?>">
                                    <?= htmlspecialchars($cl['class'] . ' - ' . $cl['option_nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Élève <span class="text-danger">*</span></label>
                        <select name="eleve_id" id="eleve_input" class="form-control" required>
                            <option value="">— Choisir une classe d'abord —</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Date et heure <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="date_incident" id="date_incident_input" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Type d'incident <span class="text-danger">*</span></label>
                        <select name="type_incident" id="type_incident_input" class="form-control" required>
                            <option value="">— Choisir —</option>
                            <?php foreach ($types_incidents as $type): ?>
                                <option value="<?= $type ?>"><?= $type ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Gravité <span class="text-danger">*</span></label>
                        <select name="gravite" id="gravite_input" class="form-control" required>
                            <option value="">— Choisir —</option>
                            <?php foreach ($gravites as $g): ?>
                                <option value="<?= $g ?>"><?= $g ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Statut <span class="text-danger">*</span></label>
                        <select name="statut" id="statut_input" class="form-control" required>
                            <?php foreach ($statuts as $s): ?>
                                <option value="<?= $s ?>"><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Description <span class="text-danger">*</span></label>
                <textarea name="description" id="description_input" class="form-control" rows="3" required placeholder="Décrivez l'incident en détail..."></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Sanction appliquée</label>
                        <input type="text" name="sanction_appliquee" id="sanction_input" class="form-control" placeholder="Ex: Avertissement...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Durée de la sanction</label>
                        <input type="text" name="duree_sanction" id="duree_sanction_input" class="form-control" placeholder="Ex: 1 jour, 1 semaine...">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Décision de la direction</label>
                        <input type="text" name="decision_direction" id="decision_input" class="form-control" placeholder="Décision prise par la direction...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Parent contacté</label>
                        <select name="parent_contacte" id="parent_contacte_input" class="form-control">
                            <option value="0">Non</option>
                            <option value="1">Oui</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-pro" style="background:#f5f5f5;color:var(--muted);border:1px solid var(--border);padding:8px 20px;font-size:13px;" data-dismiss="modal">
                <i class="fa fa-times"></i> Annuler
            </button>
            <button type="submit" class="btn-pro" style="background:var(--accent);color:#fff;border:1px solid var(--accent);padding:8px 20px;font-size:13px;">
                <i class="fa fa-save"></i> <span id="btnSubmitText">Enregistrer</span>
            </button>
        </div>
    </form>

</div>
</div>
</div>

<!-- ═══════ MODAL VISUALISATION DES INCIDENTS D'UN ÉLÈVE ═══════ -->
<div class="modal fade" id="viewEleveModal" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">

    <div class="modal-header">
        <h4 id="viewEleveTitle"><i class="fa fa-user" style="color:var(--accent);margin-right:10px;"></i>Incidents de l'élève</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>

    <div class="modal-body" id="viewEleveContent">
        <div class="text-center" style="padding:40px;">
            <i class="fa fa-spinner fa-spin fa-2x" style="color:var(--accent);"></i>
        </div>
    </div>

</div>
</div>
</div>

<script>
// ============================================================
// CHARGEMENT DES ÉLÈVES PAR CLASSE
// ============================================================
function loadEleves(classeId) {
    const eleveSelect = document.getElementById('eleve_input');
    if (!classeId) {
        eleveSelect.innerHTML = '<option value="">— Choisir une classe d\'abord —</option>';
        return;
    }
    
    eleveSelect.innerHTML = '<option value="">Chargement...</option>';
    
    fetch('casier_disciplinaire_process.php?req=get_eleves&classe_id=' + classeId)
        .then(response => response.json())
        .then(data => {
            eleveSelect.innerHTML = '<option value="">— Choisir —</option>';
            if (data.length === 0) {
                eleveSelect.innerHTML = '<option value="">Aucun élève dans cette classe</option>';
            } else {
                data.forEach(e => {
                    eleveSelect.innerHTML += `<option value="${e.id}">${e.sname} ${e.lname} (${e.matricule})</option>`;
                });
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            eleveSelect.innerHTML = '<option value="">Erreur de chargement</option>';
        });
}

// ============================================================
// CHARGEMENT DES ÉLÈVES AVEC SÉLECTION PRÉDÉFINIE
// ============================================================
function loadElevesWithCallback(classeId, selectedEleveId) {
    const eleveSelect = document.getElementById('eleve_input');
    if (!classeId) {
        eleveSelect.innerHTML = '<option value="">— Choisir une classe d\'abord —</option>';
        return;
    }
    
    eleveSelect.innerHTML = '<option value="">Chargement...</option>';
    
    fetch('casier_disciplinaire_process.php?req=get_eleves&classe_id=' + classeId)
        .then(response => response.json())
        .then(data => {
            eleveSelect.innerHTML = '<option value="">— Choisir —</option>';
            if (data.length === 0) {
                eleveSelect.innerHTML = '<option value="">Aucun élève dans cette classe</option>';
            } else {
                data.forEach(e => {
                    const selected = (e.id == selectedEleveId) ? 'selected' : '';
                    eleveSelect.innerHTML += `<option value="${e.id}" ${selected}>${e.sname} ${e.lname} (${e.matricule})</option>`;
                });
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            eleveSelect.innerHTML = '<option value="">Erreur de chargement</option>';
        });
}

// ============================================================
// GESTION DES GROUPES
// ============================================================
$(document).ready(function() {
    $('.user-group-row').on('click', function() {
        var groupId = $(this).data('group');
        var caret = $('.user-group-caret[data-group="' + groupId + '"]');
        var detailRows = $('.fee-detail-row.' + groupId);
        
        if (caret.hasClass('open')) {
            detailRows.addClass('group-hidden');
            caret.removeClass('open');
        } else {
            detailRows.removeClass('group-hidden');
            caret.addClass('open');
        }
    });
    
    $('#searchInput').on('input', function() {
        var query = $(this).val().trim().toLowerCase();
        
        if (query === '') {
            $('.user-group-row').show();
            $('.fee-detail-row').addClass('group-hidden');
            $('.user-group-caret').removeClass('open');
            return;
        }
        
        $('.user-group-row').each(function() {
            var groupRow = $(this);
            var groupId = groupRow.data('group');
            var detailRows = $('.fee-detail-row.' + groupId);
            var groupMatch = (groupRow.data('search') || '').includes(query);
            
            var anyDetailMatch = false;
            detailRows.each(function() {
                var match = ($(this).data('search') || '').includes(query);
                if (match) anyDetailMatch = true;
                $(this).toggleClass('group-hidden', !match);
            });
            
            var showGroup = groupMatch || anyDetailMatch;
            groupRow.toggle(showGroup);
            
            var caret = $('.user-group-caret[data-group="' + groupId + '"]');
            if (anyDetailMatch && !groupMatch) {
                detailRows.removeClass('group-hidden');
                caret.addClass('open');
            }
        });
    });
});

// ============================================================
// OUVERTURE MODAL AJOUT
// ============================================================
function openAddModal() {
    document.getElementById('formReq').value = 'add';
    document.getElementById('formId').value = '';
    document.getElementById('modalTitle').innerHTML = '<i class="fa fa-plus-circle" style="color:var(--accent);margin-right:10px;"></i>Nouvel incident';
    document.getElementById('btnSubmitText').textContent = 'Enregistrer';
    document.getElementById('casierForm').reset();
    document.getElementById('classe_input').value = '';
    document.getElementById('eleve_input').innerHTML = '<option value="">— Choisir une classe d\'abord —</option>';
    document.getElementById('statut_input').value = 'Ouvert';
    document.getElementById('parent_contacte_input').value = '0';
    
    const now = new Date();
    const formatted = now.getFullYear() + '-' + 
                     String(now.getMonth() + 1).padStart(2, '0') + '-' + 
                     String(now.getDate()).padStart(2, '0') + 'T' + 
                     String(now.getHours()).padStart(2, '0') + ':' + 
                     String(now.getMinutes()).padStart(2, '0');
    document.getElementById('date_incident_input').value = formatted;
    
    $('#addCasierModal').modal('show');
}

// ============================================================
// ÉDITION D'UN INCIDENT
// ============================================================
function editIncident(id) {
    document.getElementById('formReq').value = 'edit';
    document.getElementById('formId').value = id;
    document.getElementById('modalTitle').innerHTML = '<i class="fa fa-pencil" style="color:var(--accent);margin-right:10px;"></i>Modifier l\'incident';
    document.getElementById('btnSubmitText').textContent = 'Mettre à jour';
    
    fetch('casier_disciplinaire_process.php?req=get&id=' + id)
        .then(response => response.json())
        .then(c => {
            document.getElementById('classe_input').value = c.classe_id;
            loadElevesWithCallback(c.classe_id, c.eleve_id);
            
            document.getElementById('date_incident_input').value = c.date_incident.replace(' ', 'T');
            document.getElementById('type_incident_input').value = c.type_incident;
            document.getElementById('gravite_input').value = c.gravite;
            document.getElementById('statut_input').value = c.statut;
            document.getElementById('description_input').value = c.description;
            document.getElementById('sanction_input').value = c.sanction_appliquee || '';
            document.getElementById('duree_sanction_input').value = c.duree_sanction || '';
            document.getElementById('decision_input').value = c.decision_direction || '';
            document.getElementById('parent_contacte_input').value = c.parent_contacte;
            
            $('#addCasierModal').modal('show');
        })
        .catch(error => {
            Swal.fire({
                title: 'Erreur',
                text: 'Impossible de charger les données.',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
            console.error(error);
        });
}

// ============================================================
// VOIR TOUS LES INCIDENTS D'UN ÉLÈVE
// ============================================================
function viewEleveDetails(eleveId, eleveNom) {
    document.getElementById('viewEleveTitle').innerHTML = `<i class="fa fa-user" style="color:var(--accent);margin-right:10px;"></i>Casier disciplinaire - ${eleveNom}`;
    document.getElementById('viewEleveContent').innerHTML = `
        <div class="text-center" style="padding:40px;">
            <i class="fa fa-spinner fa-spin fa-2x" style="color:var(--accent);"></i>
        </div>
    `;
    
    fetch('casier_disciplinaire_process.php?req=get_eleve_incidents&eleve_id=' + eleveId)
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                document.getElementById('viewEleveContent').innerHTML = `
                    <div class="text-center" style="padding:40px;color:var(--muted);">
                        <i class="fa fa-inbox" style="font-size:48px;display:block;margin-bottom:12px;opacity:0.3;"></i>
                        <h4>Aucun incident</h4>
                        <p>Cet élève a un casier disciplinaire vide.</p>
                    </div>
                `;
                return;
            }
            
            let html = `
                <div style="overflow-x:auto;">
                    <table class="fee-table" style="font-size:13px;">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date / Heure</th>
                                <th>Type</th>
                                <th>Gravité</th>
                                <th>Sanction</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            data.forEach((incident, index) => {
                html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td style="font-size:12px;">
                            ${incident.date_incident ? new Date(incident.date_incident).toLocaleDateString('fr-FR') : '-'}
                            <br><small style="color:var(--muted);">${incident.date_incident ? new Date(incident.date_incident).toLocaleTimeString('fr-FR', {hour:'2-digit',minute:'2-digit'}) : ''}</small>
                        </td>
                        <td><strong>${incident.type_incident}</strong></td>
                        <td><span class="badge-gravite ${incident.gravite.toLowerCase().replace(' ', '-')}">${incident.gravite}</span></td>
                        <td>${incident.sanction_appliquee || '-'}</td>
                        <td><span class="badge-statut ${incident.statut.toLowerCase().replace(' ', '-')}">${incident.statut}</span></td>
                    </tr>
                `;
            });
            
            html += `</tbody></table></div>`;
            document.getElementById('viewEleveContent').innerHTML = html;
            $('#viewEleveModal').modal('show');
        })
        .catch(error => {
            document.getElementById('viewEleveContent').innerHTML = `
                <div class="alert alert-danger" style="border-radius:10px;padding:20px;border:2px solid #ef4444;">
                    <i class="fa fa-exclamation-triangle"></i> Erreur lors du chargement des incidents
                </div>
            `;
            console.error(error);
        });
}

// ============================================================
// SUPPRIMER UN INCIDENT
// ============================================================
function deleteIncident(id) {
    Swal.fire({
        title: 'Supprimer cet incident ?',
        text: 'Cette action est irréversible.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'casier_disciplinaire_process.php?req=delete&id=' + id;
        }
    });
}
</script>

<?php include_once("footer.php"); ?>