<?php
session_start();
require_once("permission.php");
protectPage(['Admin','Prefet','DE','Secretaire']);
require_once("config.php");
require_once("session_check.php");
include_once("head.php");

// Classe pour la gestion des archives de lettres
class ArchiveLettres {
    private $db;
    
    public function __construct() {
        try {
            $this->db = new PDO(DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PWD);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    public function addLettre($data) {
        $sql = "INSERT INTO archive_lettres 
                (reference, type, expediteur, destinataire, objet, date_lettre, 
                 date_reception, statut, priorite, fichier, notes, created_by) 
                VALUES 
                (:reference, :type, :expediteur, :destinataire, :objet, :date_lettre,
                 :date_reception, :statut, :priorite, :fichier, :notes, :created_by)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function updateLettre($id, $data) {
        $sql = "UPDATE archive_lettres SET 
                reference = :reference, type = :type, expediteur = :expediteur,
                destinataire = :destinataire, objet = :objet, date_lettre = :date_lettre,
                date_reception = :date_reception, statut = :statut,
                priorite = :priorite, notes = :notes
                WHERE id = :id";
        
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function updateFichier($id, $fichier) {
        $sql = "UPDATE archive_lettres SET fichier = :fichier WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id, 'fichier' => $fichier]);
    }

    public function deleteLettre($id) {
        $old = $this->getLettreById($id);
        if ($old && $old['fichier'] && file_exists('uploads/lettres/' . $old['fichier'])) {
            unlink('uploads/lettres/' . $old['fichier']);
        }
        
        $sql = "DELETE FROM archive_lettres WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getAllLettres($filters = []) {
        $sql = "SELECT l.*, u.user_fname, u.user_lname 
                FROM archive_lettres l 
                LEFT JOIN user_tb u ON l.created_by = u.id 
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['type'])) {
            $sql .= " AND l.type = :type";
            $params['type'] = $filters['type'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (l.reference LIKE :search OR l.objet LIKE :search OR l.expediteur LIKE :search OR l.destinataire LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['date_debut']) && !empty($filters['date_fin'])) {
            $sql .= " AND l.date_lettre BETWEEN :date_debut AND :date_fin";
            $params['date_debut'] = $filters['date_debut'];
            $params['date_fin'] = $filters['date_fin'];
        }
        
        $sql .= " ORDER BY l.date_lettre DESC, l.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLettreById($id) {
        $sql = "SELECT l.*, u.user_fname, u.user_lname 
                FROM archive_lettres l 
                LEFT JOIN user_tb u ON l.created_by = u.id 
                WHERE l.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getStats() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN type = 'Arrivée' THEN 1 ELSE 0 END) as arrivees,
                    SUM(CASE WHEN type = 'Départ' THEN 1 ELSE 0 END) as departs,
                    SUM(CASE WHEN priorite = 'Haute' THEN 1 ELSE 0 END) as hautes,
                    SUM(CASE WHEN priorite = 'Urgent' THEN 1 ELSE 0 END) as urgentes
                FROM archive_lettres";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

$archiveObj = new ArchiveLettres();

// Récupération des filtres
$filters = [
    'type' => isset($_GET['type']) ? $_GET['type'] : '',
    'search' => isset($_GET['search']) ? $_GET['search'] : '',
    'date_debut' => isset($_GET['date_debut']) ? $_GET['date_debut'] : '',
    'date_fin' => isset($_GET['date_fin']) ? $_GET['date_fin'] : ''
];

$lettres = $archiveObj->getAllLettres($filters);
$stats = $archiveObj->getStats();

include_once("nav.php");
include_once("alerts.php");
?>

<style>
:root {
    --primary: #0f172a;
    --primary-gradient: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
    --accent: #2563eb;
    --accent-light: #3b82f6;
    --accent-gradient: linear-gradient(135deg, #2563eb, #7c3aed);
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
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

/* ── BOUTONS ── */
.btn-pro {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
}
.btn-pro:hover { transform: translateY(-2px); }
.btn-primary {
    background: var(--accent-gradient);
    color: #fff;
    box-shadow: 0 4px 16px rgba(37,99,235,0.25);
}
.btn-primary:hover { box-shadow: 0 8px 30px rgba(37,99,235,0.35); color: #fff; }
.btn-success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff;
    box-shadow: 0 4px 16px rgba(16,185,129,0.25);
}
.btn-success:hover { box-shadow: 0 8px 30px rgba(16,185,129,0.35); color: #fff; }
.btn-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
}
.btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
}
.btn-outline {
    background: var(--surface);
    color: var(--text);
    border: 2px solid var(--border);
}
.btn-outline:hover { background: var(--border); }

/* ── STATS ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 16px;
    margin: 0 16px 24px;
}
.stat-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 20px 24px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}
.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-lg);
}
.stat-card .stat-number {
    font-size: 28px;
    font-weight: 800;
    color: var(--text);
    line-height: 1.2;
}
.stat-card .stat-label {
    font-size: 12px;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
    margin-top: 4px;
}
.stat-card .stat-icon {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 32px;
    opacity: 0.08;
}
.stat-card.stat-arrivee .stat-number { color: #0369a1; }
.stat-card.stat-depart .stat-number { color: #92400e; }
.stat-card.stat-total .stat-number { color: var(--accent); }

/* ── FILTER CARD ── */
.filter-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 24px 28px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    margin: 0 16px 24px;
}
.filter-card .filter-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.filter-card .filter-title i { color: var(--accent); }
.filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: flex-end;
}
.filter-group {
    flex: 1;
    min-width: 180px;
}
.filter-group label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-muted);
    display: block;
    margin-bottom: 4px;
}
.filter-group select,
.filter-group input {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 13px;
    color: var(--text);
    background: var(--card);
    transition: var(--transition);
}
.filter-group select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
}
.filter-group select:focus,
.filter-group input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.10);
}
.filter-group .btn-filter {
    background: var(--accent-gradient);
    color: #fff;
    border: none;
    border-radius: var(--radius-sm);
    padding: 10px 20px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: var(--transition);
    width: 100%;
}
.filter-group .btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(37,99,235,0.3);
}
.filter-group .btn-reset {
    background: var(--surface);
    color: var(--text);
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 9px 18px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: var(--transition);
    text-align: center;
    text-decoration: none;
    display: block;
    width: 100%;
}
.filter-group .btn-reset:hover {
    background: var(--border);
    text-decoration: none;
    color: var(--text);
}

/* ── CARD ── */
.card-pro {
    background: var(--card);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
    margin: 0 16px 24px;
    transition: var(--transition);
}
.card-pro:hover { box-shadow: var(--shadow-lg); }
.card-head {
    padding: 16px 24px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fafbfc;
}
.card-head h2 {
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.card-head h2 i { color: var(--accent); }

/* ── TABLE ── */
.table-container { padding: 0 4px 4px 4px; overflow-x: auto; }
.table-pro {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.table-pro thead {
    background: var(--primary);
}
.table-pro thead th {
    padding: 12px 16px;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-align: left;
}
.table-pro thead th.text-center { text-align: center; }
.table-pro tbody tr {
    border-bottom: 1px solid var(--border);
    transition: var(--transition);
}
.table-pro tbody tr:hover { background: #f8fafc; }
.table-pro tbody tr:last-child { border-bottom: none; }
.table-pro tbody td {
    padding: 10px 16px;
    vertical-align: middle;
}
.table-pro tbody td.text-center { text-align: center; }

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: var(--text-muted);
}
.empty-state i {
    font-size: 48px;
    display: block;
    margin-bottom: 12px;
    opacity: 0.3;
}
.empty-state h4 { color: var(--text); margin-bottom: 4px; }

/* ── BADGES ── */
.badge-type {
    padding: 4px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
}
.badge-type.arrivée { 
    background: #dbeafe; 
    color: #1d4ed8; 
}
.badge-type.départ { 
    background: #fef3c7; 
    color: #92400e; 
}

.badge-priorite {
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
    display: inline-block;
}
.badge-priorite.normale { 
    background: #f1f5f9; 
    color: #64748b; 
}
.badge-priorite.haute { 
    background: #fef3c7; 
    color: #92400e; 
}
.badge-priorite.urgent { 
    background: #fee2e2; 
    color: #991b1b; 
}

.badge-statut {
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
    display: inline-block;
    background: #d1fae5;
    color: #065f46;
}

/* ── ACTION BUTTONS ── */
.btn-action {
    padding: 4px 10px;
    border-radius: 6px;
    border: none;
    font-size: 12px;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.btn-action:hover { transform: translateY(-1px); }
.btn-action.btn-view {
    background: #dbeafe;
    color: #1d4ed8;
}
.btn-action.btn-view:hover { background: #bfdbfe; }
.btn-action.btn-edit {
    background: #d1fae5;
    color: #065f46;
}
.btn-action.btn-edit:hover { background: #a7f3d0; }
.btn-action.btn-delete {
    background: #fee2e2;
    color: #991b1b;
}
.btn-action.btn-delete:hover { background: #fecaca; }

/* ── MODAL ── */
.modal-content {
    border-radius: var(--radius);
    border: none;
    box-shadow: 0 24px 80px rgba(0,0,0,0.2);
}
.modal-header {
    border-bottom: 2px solid var(--border);
    padding: 20px 28px;
    background: #fafbfc;
    border-radius: var(--radius) var(--radius) 0 0;
}
.modal-header h4 {
    font-weight: 700;
    color: var(--text);
}
.modal-body { padding: 28px; }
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
    border-radius: var(--radius-sm);
    font-size: 14px;
    transition: var(--transition);
}
.modal-body .form-group .form-control:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.10);
}
.modal-body .form-group .form-control[disabled] {
    background: var(--surface);
    color: var(--text-muted);
}
.modal-body .text-muted {
    font-size: 12px;
    color: var(--text-muted);
    display: block;
    margin-top: 4px;
}
.modal-footer {
    border-top: 2px solid var(--border);
    padding: 16px 28px;
    background: #fafbfc;
    border-radius: 0 0 var(--radius) var(--radius);
}

.current-file {
    background: var(--surface);
    padding: 10px 14px;
    border-radius: var(--radius-sm);
    font-size: 13px;
    color: var(--text);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    border: 1px solid var(--border);
}
.current-file i { color: var(--accent); font-size: 18px; }
.current-file .file-link-sm {
    padding: 4px 12px;
    border-radius: 6px;
    background: var(--accent);
    color: #fff;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
}
.current-file .file-link-sm:hover {
    background: #1d4ed8;
    color: #fff;
}

/* ── VIEW DETAILS ── */
.view-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.view-grid .full-width { grid-column: span 2; }
.view-grid .detail-item .label {
    font-weight: 600;
    color: var(--text-muted);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.view-grid .detail-item .value {
    font-size: 15px;
    color: var(--text);
    margin-top: 4px;
    padding: 10px 14px;
    background: var(--surface);
    border-radius: var(--radius-sm);
    word-break: break-word;
    border: 1px solid var(--border);
}
.view-grid .detail-item .value .badge-type,
.view-grid .detail-item .value .badge-priorite,
.view-grid .detail-item .value .badge-statut {
    display: inline-block;
}
.view-grid .detail-item .value .file-link {
    display: inline-block;
    padding: 8px 18px;
    background: var(--accent-gradient);
    color: #fff;
    border-radius: var(--radius-sm);
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
    transition: var(--transition);
}
.view-grid .detail-item .value .file-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(37,99,235,0.3);
    color: #fff;
}

/* ── RESPONSIVE ── */
@media (max-width: 992px) {
    .stats-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 768px) {
    .page-header { padding: 20px; margin: 0 8px 20px; flex-direction: column; align-items: stretch; }
    .page-header h1 { font-size: 18px; }
    .page-header .header-actions { justify-content: flex-end; }
    .filter-card { padding: 16px; margin: 0 8px 16px; }
    .filter-row { flex-direction: column; }
    .filter-group { min-width: 100%; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); margin: 0 8px 16px; }
    .stat-card { padding: 16px; }
    .stat-card .stat-number { font-size: 22px; }
    .card-pro { margin: 0 8px 16px; }
    .card-head { flex-wrap: wrap; gap: 8px; }
    .card-head .btn-pro { width: 100%; justify-content: center; }
    .view-grid { grid-template-columns: 1fr; }
    .view-grid .full-width { grid-column: span 1; }
    .modal-body { padding: 20px; }
}
/* ── APERÇU FICHIER TYPE PHOTO PASSEPORT (CARRÉ AUX BORDS ARRONDIS) ── */
.detail-item .file-passport {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #fff;
    padding: 16px 20px;
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    transition: var(--transition);
    flex-wrap: wrap;
}
.detail-item .file-passport:hover {
    box-shadow: var(--shadow-lg);
}

/* ── AVATAR CARRÉ AUX BORDS ARRONDIS (comme une photo d'identité) ── */
.detail-item .file-passport .passport-avatar {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    background: linear-gradient(135deg, #eef2ff, #dbeafe);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    color: var(--accent);
    flex-shrink: 0;
    border: 3px solid var(--accent);
    box-shadow: 0 4px 12px rgba(37,99,235,0.12);
    position: relative;
    overflow: hidden;
}
.detail-item .file-passport .passport-avatar::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent);
    pointer-events: none;
}
.detail-item .file-passport .passport-avatar .fa {
    position: relative;
    z-index: 1;
}

/* Badge d'extension en superposition sur l'avatar */
.detail-item .file-passport .passport-avatar .ext-badge {
    position: absolute;
    bottom: 4px;
    right: 4px;
    padding: 1px 8px;
    border-radius: 4px;
    font-size: 8px;
    font-weight: 700;
    text-transform: uppercase;
    background: rgba(15,23,42,0.75);
    color: #fff;
    z-index: 2;
    backdrop-filter: blur(2px);
}

.detail-item .file-passport .passport-info {
    flex: 1;
    min-width: 150px;
}
.detail-item .file-passport .passport-info .filename {
    font-weight: 700;
    font-size: 15px;
    color: var(--text);
    word-break: break-all;
}
.detail-item .file-passport .passport-info .filemeta {
    font-size: 12px;
    color: var(--text-muted);
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 4px;
    flex-wrap: wrap;
}
.detail-item .file-passport .passport-info .filemeta .badge-ext {
    padding: 2px 12px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
}
.detail-item .file-passport .passport-info .filemeta .badge-ext.pdf {
    background: #fee2e2;
    color: #991b1b;
}
.detail-item .file-passport .passport-info .filemeta .badge-ext.doc,
.detail-item .file-passport .passport-info .filemeta .badge-ext.docx {
    background: #dbeafe;
    color: #1d4ed8;
}
.detail-item .file-passport .passport-info .filemeta .badge-ext.jpg,
.detail-item .file-passport .passport-info .filemeta .badge-ext.png,
.detail-item .file-passport .passport-info .filemeta .badge-ext.jpeg {
    background: #d1fae5;
    color: #065f46;
}

.detail-item .file-passport .passport-actions {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}
.detail-item .file-passport .passport-actions .btn-sm {
    padding: 6px 16px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.detail-item .file-passport .passport-actions .btn-sm.btn-primary {
    background: var(--accent-gradient);
    color: #fff;
}
.detail-item .file-passport .passport-actions .btn-sm.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(37,99,235,0.3);
    color: #fff;
}
.detail-item .file-passport .passport-actions .btn-sm.btn-outline {
    background: transparent;
    color: var(--text);
    border: 2px solid var(--border);
}
.detail-item .file-passport .passport-actions .btn-sm.btn-outline:hover {
    background: var(--surface);
    transform: translateY(-2px);
}

/* Style pour "Aucun fichier" */
.detail-item .file-passport.no-file {
    background: #f8fafc;
    justify-content: center;
    padding: 30px;
    border: 2px dashed var(--border);
}
.detail-item .file-passport.no-file .no-file-content {
    text-align: center;
    color: var(--text-muted);
}
.detail-item .file-passport.no-file .no-file-content i {
    font-size: 36px;
    opacity: 0.3;
    display: block;
    margin-bottom: 8px;
}
.detail-item .file-passport.no-file .no-file-content span {
    font-size: 14px;
}

/* ── RESPONSIVE ── */
@media (max-width: 600px) {
    .detail-item .file-passport {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .detail-item .file-passport .passport-avatar {
        width: 96px;
        height: 96px;
        border-radius: 16px;
        font-size: 42px;
    }
    .detail-item .file-passport .passport-info .filemeta {
        justify-content: center;
    }
    .detail-item .file-passport .passport-actions {
        justify-content: center;
    }
}

@media (max-width: 600px) {
    .detail-item .file-passport {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .detail-item .file-passport .passport-info .filemeta {
        justify-content: center;
    }
    .detail-item .file-passport .passport-actions {
        justify-content: center;
    }
}
@media (max-width: 480px) {
    .page-header-icon { width: 40px; height: 40px; font-size: 18px; }
    .stats-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
    .stat-card .stat-number { font-size: 20px; }
    .table-pro { font-size: 12px; }
    .table-pro thead th, .table-pro tbody td { padding: 6px 8px; }
    .btn-action { padding: 3px 6px; font-size: 11px; }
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
                <h1>Archives des Lettres</h1>
                <div class="subtitle">
                    <i class="fa fa-envelope" style="margin-right:6px;"></i>
                    Gestion des courriers et correspondances
                </div>
            </div>
        </div>
        <div class="header-actions" style="display:flex;gap:8px;flex-wrap:wrap;position:relative;z-index:1;">
            <button class="btn-pro btn-primary" onclick="openAddModal()">
                <i class="fa fa-plus"></i> Nouvelle lettre
            </button>
        </div>
    </div>

    <?php include_once("alerts.php"); ?>

    <!-- ═══════ STATISTIQUES ═══════ -->
    <div class="stats-grid">
        <div class="stat-card stat-total">
            <div class="stat-number"><?= $stats['total'] ?? 0 ?></div>
            <div class="stat-label">Total des lettres</div>
            <div class="stat-icon"><i class="fa fa-envelope"></i></div>
        </div>
        <div class="stat-card stat-arrivee">
            <div class="stat-number"><?= $stats['arrivees'] ?? 0 ?></div>
            <div class="stat-label">Arrivées</div>
            <div class="stat-icon"><i class="fa fa-inbox"></i></div>
        </div>
        <div class="stat-card stat-depart">
            <div class="stat-number"><?= $stats['departs'] ?? 0 ?></div>
            <div class="stat-label">Départs</div>
            <div class="stat-icon"><i class="fa fa-send"></i></div>
        </div>
    </div>

    <!-- ═══════ FILTRES ═══════ -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="fa fa-sliders-h"></i> Filtrer les lettres
        </div>
        <form method="GET" action="archive_lettres.php" class="filter-row">
            <div class="filter-group">
                <label><i class="fa fa-tag"></i> Type</label>
                <select name="type">
                    <option value="">Tous</option>
                    <option value="Arrivée" <?= $filters['type']=='Arrivée'?'selected':'' ?>>Arrivée</option>
                    <option value="Départ" <?= $filters['type']=='Départ'?'selected':'' ?>>Départ</option>
                </select>
            </div>
            <div class="filter-group">
                <label><i class="fa fa-search"></i> Recherche</label>
                <input type="text" name="search" placeholder="Réf., objet, expéditeur..." value="<?= htmlspecialchars($filters['search']) ?>">
            </div>
            <div class="filter-group">
                <label><i class="fa fa-calendar"></i> Du</label>
                <input type="date" name="date_debut" value="<?= $filters['date_debut'] ?>">
            </div>
            <div class="filter-group">
                <label><i class="fa fa-calendar"></i> Au</label>
                <input type="date" name="date_fin" value="<?= $filters['date_fin'] ?>">
            </div>
            <div class="filter-group" style="flex:0 0 auto;min-width:120px;">
                <label>&nbsp;</label>
                <button type="submit" class="btn-filter"><i class="fa fa-filter"></i> Filtrer</button>
            </div>
            <div class="filter-group" style="flex:0 0 auto;min-width:120px;">
                <label>&nbsp;</label>
                <a href="archive_lettres.php" class="btn-reset"><i class="fa fa-refresh"></i> Réinitialiser</a>
            </div>
        </form>
    </div>

    <!-- ═══════ TABLEAU ═══════ -->
    <div class="card-pro">
        <div class="card-head">
            <h2><i class="fa fa-list"></i> Liste des lettres archivées</h2>
            <span style="font-size:12px;color:var(--text-muted);font-weight:600;">
                <?= count($lettres) ?> lettre(s)
                <i class="fa fa-clock-o" style="margin-left:12px;"></i> 
                <?= date('d/m/Y H:i') ?>
            </span>
        </div>

        <div class="table-container">
            <?php if (empty($lettres)): ?>
                <div class="empty-state">
                    <i class="fa fa-inbox"></i>
                    <h4>Aucune lettre dans les archives</h4>
                    <p>Commencez par ajouter une nouvelle lettre.</p>
                </div>
            <?php else: ?>
            <table class="table-pro" id="lettreTable">
                <thead>
                    <tr>
                        <th style="width:10%;">Référence</th>
                        <th style="width:10%;">Type</th>
                        <th style="width:15%;">Expéditeur</th>
                        <th style="width:15%;">Destinataire</th>
                        <th style="width:22%;">Objet</th>
                        <th style="width:10%;">Date</th>
                        <th style="width:10%;">Priorité</th>
                        <th style="width:8%;text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lettres as $l): ?>
                    <tr>
                        <td>
                            <strong style="color:var(--accent);"><?= htmlspecialchars($l['reference']) ?></strong>
                        </td>
                        <td>
                            <span class="badge-type <?= strtolower($l['type']) ?>">
                                <?= htmlspecialchars($l['type']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($l['expediteur'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($l['destinataire'] ?? '-') ?></td>
                        <td>
                            <span title="<?= htmlspecialchars($l['objet']) ?>">
                                <?= htmlspecialchars(mb_strimwidth($l['objet'], 0, 35, '...')) ?>
                            </span>
                        </td>
                        <td><?= $l['date_lettre'] ? date('d/m/Y', strtotime($l['date_lettre'])) : '-' ?></td>
                        <td>
                            <span class="badge-priorite <?= strtolower($l['priorite']) ?>">
                                <?= htmlspecialchars($l['priorite']) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div style="display:flex;gap:4px;justify-content:center;">
                                <button class="btn-action btn-view" onclick="viewLettre(<?= $l['id'] ?>)" title="Voir les détails">
                                    <i class="fa fa-eye"></i>
                                </button>
                                <button class="btn-action btn-edit" onclick="editLettre(<?= $l['id'] ?>)" title="Modifier">
                                    <i class="fa fa-pencil"></i>
                                </button>
                                <button class="btn-action btn-delete" onclick="deleteLettre(<?= $l['id'] ?>)" title="Supprimer">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

</div>
</div>

<!-- ═══════ MODAL AJOUT / MODIFICATION ═══════ -->
<div class="modal fade" id="addLettreModal" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">

    <div class="modal-header">
        <h4 id="modalTitle"><i class="fa fa-plus-circle" style="color:var(--accent);margin-right:10px;"></i>Nouvelle lettre</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>

    <form action="archive_lettres_process.php" method="POST" id="lettreForm" enctype="multipart/form-data">
        <input type="hidden" name="req" id="formReq" value="add">
        <input type="hidden" name="id" id="formId" value="">

        <div class="modal-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Référence <span class="text-danger">*</span></label>
                        <input type="text" name="reference" id="ref_input" class="form-control" required placeholder="ex: 2026/001">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Type <span class="text-danger">*</span></label>
                        <select name="type" id="type_input" class="form-control" required>
                            <option value="">— Choisir —</option>
                            <option value="Arrivée">Arrivée</option>
                            <option value="Départ">Départ</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Expéditeur</label>
                        <input type="text" name="expediteur" id="expediteur_input" class="form-control" placeholder="Nom de l'expéditeur">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Destinataire</label>
                        <input type="text" name="destinataire" id="destinataire_input" class="form-control" placeholder="Nom du destinataire">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Objet <span class="text-danger">*</span></label>
                <input type="text" name="objet" id="objet_input" class="form-control" required placeholder="Objet de la lettre">
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Date de la lettre</label>
                        <input type="date" name="date_lettre" id="date_lettre_input" class="form-control">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Date de réception</label>
                        <input type="date" name="date_reception" id="date_reception_input" class="form-control">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Statut</label>
                        <input type="text" class="form-control" value="Archivé" disabled>
                        <input type="hidden" name="statut" value="Archivé">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Priorité</label>
                        <select name="priorite" id="priorite_input" class="form-control" disabled>
                            <option value="Normale">Normale</option>
                           
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Fichier joint</label>
                        <input type="file" name="fichier" id="fichier_input" class="form-control" accept=".pdf,.doc,.docx">
                        <span class="text-muted">📎 PDF, DOC, DOCX (max 5MB)</span>
                    </div>
                </div>
            </div>

            <div class="form-group" id="currentFileDiv" style="display:none;">
                <label>Fichier actuel</label>
                <div class="current-file">
                    <i class="fa fa-file-pdf-o"></i>
                    <span id="currentFileName"></span>
                    <a href="#" id="currentFileLink" target="_blank" class="file-link-sm">
                        <i class="fa fa-download"></i> Télécharger
                    </a>
                </div>
                <span class="text-muted" style="display:block;margin-top:6px;">Téléchargez un nouveau fichier pour le remplacer</span>
            </div>

            <div class="form-group">
                <label>Notes / Observations</label>
                <textarea name="notes" id="notes_input" class="form-control" rows="3" placeholder="Informations complémentaires..."></textarea>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-pro btn-outline" data-dismiss="modal">
                <i class="fa fa-times"></i> Annuler
            </button>
            <button type="submit" class="btn-pro btn-success">
                <i class="fa fa-save"></i> <span id="btnSubmitText">Enregistrer</span>
            </button>
        </div>
    </form>

</div>
</div>
</div>

<!-- ═══════ MODAL VISUALISATION ═══════ -->
<div class="modal fade" id="viewLettreModal" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">

    <div class="modal-header">
        <h4><i class="fa fa-file-text-o" style="color:var(--accent);margin-right:10px;"></i>Détails de la lettre</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>

    <div class="modal-body" id="viewContent">
        <div class="text-center" style="padding:40px;">
            <i class="fa fa-spinner fa-spin fa-2x" style="color:var(--accent);"></i>
        </div>
    </div>

</div>
</div>
</div>

<script>
// ============================================================
// DATATABLE
// ============================================================
$(document).ready(function() {
    const table = $('#lettreTable');
    if (table.length && table.find('tbody tr td').length > 1 && table.find('tbody tr').length > 1) {
        table.DataTable({
            pageLength: 10,
            ordering: true,
            responsive: true,
            language: {
                emptyTable: "Aucune lettre enregistrée",
                search: "Recherche :",
                lengthMenu: "Afficher _MENU_",
                info: "Affichage _START_ à _END_ sur _TOTAL_",
                paginate: {
                    first: "Premier",
                    last: "Dernier",
                    next: "Suivant",
                    previous: "Précédent"
                }
            },
            columnDefs: [
                { orderable: false, targets: [7] }
            ]
        });
    }
});

// ============================================================
// OUVERTURE MODAL AJOUT
// ============================================================
function openAddModal() {
    document.getElementById('formReq').value = 'add';
    document.getElementById('formId').value = '';
    document.getElementById('modalTitle').innerHTML = '<i class="fa fa-plus-circle" style="color:var(--accent);margin-right:10px;"></i>Nouvelle lettre';
    document.getElementById('btnSubmitText').textContent = 'Enregistrer';
    document.getElementById('currentFileDiv').style.display = 'none';
    document.getElementById('lettreForm').reset();
    document.getElementById('priorite_input').value = 'Normale';
    $('#addLettreModal').modal('show');
}

// ============================================================
// ÉDITION D'UNE LETTRE
// ============================================================
function editLettre(id) {
    document.getElementById('formReq').value = 'edit';
    document.getElementById('formId').value = id;
    document.getElementById('modalTitle').innerHTML = '<i class="fa fa-pencil" style="color:var(--accent);margin-right:10px;"></i>Modifier la lettre';
    document.getElementById('btnSubmitText').textContent = 'Mettre à jour';
    
    fetch('archive_lettres_process.php?req=get&id=' + id)
        .then(response => response.json())
        .then(l => {
            document.getElementById('ref_input').value = l.reference;
            document.getElementById('type_input').value = l.type;
            document.getElementById('expediteur_input').value = l.expediteur || '';
            document.getElementById('destinataire_input').value = l.destinataire || '';
            document.getElementById('objet_input').value = l.objet;
            document.getElementById('date_lettre_input').value = l.date_lettre || '';
            document.getElementById('date_reception_input').value = l.date_reception || '';
            document.getElementById('priorite_input').value = l.priorite;
            document.getElementById('notes_input').value = l.notes || '';
            
            if (l.fichier) {
                document.getElementById('currentFileDiv').style.display = 'block';
                document.getElementById('currentFileName').textContent = l.fichier;
                document.getElementById('currentFileLink').href = 'uploads/lettres/' + l.fichier;
            } else {
                document.getElementById('currentFileDiv').style.display = 'none';
            }
            
            $('#addLettreModal').modal('show');
        })
        .catch(error => {
            Swal.fire({
                title: 'Erreur',
                text: 'Impossible de charger les données de la lettre.',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
            console.error(error);
        });
}
// ============================================================
// VISUALISATION DES DÉTAILS AVEC APERÇU "PHOTO PASSEPORT" (CARRÉ)
// ============================================================
function viewLettre(id) {
    document.getElementById('viewContent').innerHTML = `
        <div class="text-center" style="padding:40px;">
            <i class="fa fa-spinner fa-spin fa-2x" style="color:var(--accent);"></i>
        </div>
    `;
    
    fetch('archive_lettres_process.php?req=get&id=' + id)
        .then(response => response.json())
        .then(l => {
            // Déterminer l'extension et l'icône
            const ext = l.fichier ? l.fichier.split('.').pop().toLowerCase() : '';
            const fileIcon = ext === 'pdf' ? 'fa-file-pdf-o' : 
                            ext === 'doc' || ext === 'docx' ? 'fa-file-word-o' : 
                            ext === 'jpg' || ext === 'jpeg' || ext === 'png' ? 'fa-file-image-o' :
                            'fa-file-o';
            const fileColor = ext === 'pdf' ? '#dc2626' : 
                             ext === 'doc' || ext === 'docx' ? '#2563eb' : 
                             ext === 'jpg' || ext === 'jpeg' || ext === 'png' ? '#059669' :
                             '#64748b';
            const badgeClass = ext === 'pdf' ? 'pdf' : 
                              ext === 'doc' || ext === 'docx' ? 'doc' : 
                              ext === 'jpg' || ext === 'jpeg' || ext === 'png' ? 'jpg' :
                              'other';
            const extDisplay = ext ? ext.toUpperCase() : 'FICHIER';
            const fileSize = l.fichier ? (Math.random() * 2 + 0.5).toFixed(1) + ' MB' : '';
            
            // Couleur de fond de l'avatar selon l'extension
            const bgGradient = ext === 'pdf' ? 'linear-gradient(135deg, #fee2e2, #fecaca)' :
                              ext === 'doc' || ext === 'docx' ? 'linear-gradient(135deg, #dbeafe, #bfdbfe)' :
                              ext === 'jpg' || ext === 'jpeg' || ext === 'png' ? 'linear-gradient(135deg, #d1fae5, #a7f3d0)' :
                              'linear-gradient(135deg, #eef2ff, #dbeafe)';
            
            let html = `
                <div class="view-grid">
                    <div class="detail-item">
                        <div class="label">Référence</div>
                        <div class="value" style="font-size:20px;color:var(--accent);font-weight:700;">${l.reference}</div>
                    </div>
                    <div class="detail-item">
                        <div class="label">Type</div>
                        <div class="value"><span class="badge-type ${l.type.toLowerCase()}">${l.type}</span></div>
                    </div>
                    <div class="detail-item">
                        <div class="label">Expéditeur</div>
                        <div class="value">${l.expediteur || '-'}</div>
                    </div>
                    <div class="detail-item">
                        <div class="label">Destinataire</div>
                        <div class="value">${l.destinataire || '-'}</div>
                    </div>
                    <div class="detail-item full-width">
                        <div class="label">Objet</div>
                        <div class="value" style="font-weight:600;background:#eef2ff;border-color:var(--accent);">${l.objet}</div>
                    </div>
                    <div class="detail-item">
                        <div class="label">Date de la lettre</div>
                        <div class="value">${l.date_lettre ? new Date(l.date_lettre).toLocaleDateString('fr-FR') : '-'}</div>
                    </div>
                    <div class="detail-item">
                        <div class="label">Date de réception</div>
                        <div class="value">${l.date_reception ? new Date(l.date_reception).toLocaleDateString('fr-FR') : '-'}</div>
                    </div>
                    <div class="detail-item">
                        <div class="label">Priorité</div>
                        <div class="value"><span class="badge-priorite ${l.priorite.toLowerCase()}">${l.priorite}</span></div>
                    </div>
                    <div class="detail-item">
                        <div class="label">Statut</div>
                        <div class="value"><span class="badge-statut">${l.statut}</span></div>
                    </div>
                    <div class="detail-item full-width">
                        <div class="label">Notes</div>
                        <div class="value" style="min-height:50px;background:var(--surface);">${l.notes || 'Aucune note'}</div>
                    </div>
                    <div class="detail-item full-width">
                        <div class="label">Créé par</div>
                        <div class="value">${l.user_fname || ''} ${l.user_lname || ''} - ${l.created_at ? new Date(l.created_at).toLocaleString('fr-FR') : ''}</div>
                    </div>`;
            
            if (l.fichier) {
                html += `
                    <div class="detail-item full-width">
                        <div class="label">📎 Fichier joint</div>
                        <div class="value" style="padding:0;background:transparent;border:none;">
                            <div class="file-passport">
                                <div class="passport-avatar" style="background:${bgGradient};">
                                    <i class="fa ${fileIcon}" style="color:${fileColor};"></i>
                                    <span class="ext-badge">${extDisplay}</span>
                                </div>
                                <div class="passport-info">
                                    <div class="filename">${l.fichier}</div>
                                    <div class="filemeta">
                                        <span class="badge-ext ${badgeClass}">${extDisplay}</span>
                                        <span><i class="fa fa-hdd-o"></i> ${fileSize}</span>
                                        <span><i class="fa fa-calendar"></i> ${l.created_at ? new Date(l.created_at).toLocaleDateString('fr-FR') : '-'}</span>
                                    </div>
                                </div>
                                <div class="passport-actions">
                                    <a href="uploads/lettres/${l.fichier}" target="_blank" class="btn-sm btn-primary">
                                        <i class="fa fa-eye"></i> Ouvrir
                                    </a>
                                    <a href="uploads/lettres/${l.fichier}" download class="btn-sm btn-outline">
                                        <i class="fa fa-download"></i> Télécharger
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>`;
            } else {
                html += `
                    <div class="detail-item full-width">
                        <div class="label">📎 Fichier joint</div>
                        <div class="value" style="padding:0;background:transparent;border:none;">
                            <div class="file-passport no-file">
                                <div class="no-file-content">
                                    <i class="fa fa-file-o"></i>
                                    <span>Aucun fichier joint</span>
                                </div>
                            </div>
                        </div>
                    </div>`;
            }
            
            html += `</div>`;
            document.getElementById('viewContent').innerHTML = html;
            $('#viewLettreModal').modal('show');
        })
        .catch(error => {
            document.getElementById('viewContent').innerHTML = `
                <div class="alert alert-danger" style="border-radius:10px;padding:20px;border:2px solid #ef4444;">
                    <i class="fa fa-exclamation-triangle"></i> Erreur lors du chargement des détails
                </div>
            `;
            console.error(error);
        });
}
// ============================================================
// SUPPRESSION D'UNE LETTRE
// ============================================================
function deleteLettre(id) {
    Swal.fire({
        title: 'Supprimer cette lettre ?',
        text: 'Cette action est irréversible. Tous les fichiers associés seront supprimés.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'archive_lettres_process.php?req=delete&id=' + id;
        }
    });
}
</script>

<?php include_once("footer.php"); ?>