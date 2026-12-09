<?php
session_start();
require_once("permission.php");
protectPage(['Admin','Prefet','DE','Secretaire']);
require_once("config.php");

// Dossier d'upload
define('UPLOAD_DIR', 'uploads/lettres/');

// Créer le dossier s'il n'existe pas
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

class ArchiveLettresProcess {
    private $db;
    
    public function __construct() {
        try {
            $this->db = new PDO(DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PWD);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die(json_encode(['success' => false, 'message' => 'Erreur de connexion']));
        }
    }

    public function add($data, $file) {
        // Gestion du fichier
        $filename = null;
        if (!empty($file['name']) && $file['error'] === 0) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['pdf', 'doc', 'docx'];
            if (in_array($ext, $allowed) && $file['size'] <= 5 * 1024 * 1024) {
                $filename = 'lettre_' . date('Ymd_His') . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $filename);
            }
        }

        $sql = "INSERT INTO archive_lettres 
                (reference, type, expediteur, destinataire, objet, date_lettre, 
                 date_reception, statut, priorite, fichier, notes, created_by) 
                VALUES 
                (:reference, :type, :expediteur, :destinataire, :objet, :date_lettre,
                 :date_reception, :statut, :priorite, :fichier, :notes, :created_by)";
        
        $stmt = $this->db->prepare($sql);
        $data['fichier'] = $filename;
        $data['created_by'] = $_SESSION['id'] ?? 1;
        $data['statut'] = 'Archivé';
        return $stmt->execute($data);
    }

    public function update($id, $data, $file) {
        // Récupérer l'ancien fichier
        $old = $this->get($id);
        $filename = $old['fichier'];
        
        // Gestion du nouveau fichier
        if (!empty($file['name']) && $file['error'] === 0) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['pdf', 'doc', 'docx'];
            if (in_array($ext, $allowed) && $file['size'] <= 5 * 1024 * 1024) {
                // Supprimer l'ancien fichier
                if ($filename && file_exists(UPLOAD_DIR . $filename)) {
                    unlink(UPLOAD_DIR . $filename);
                }
                $filename = 'lettre_' . date('Ymd_His') . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $filename);
            }
        }

        $sql = "UPDATE archive_lettres SET 
                reference = :reference, type = :type, expediteur = :expediteur,
                destinataire = :destinataire, objet = :objet, date_lettre = :date_lettre,
                date_reception = :date_reception, statut = :statut,
                priorite = :priorite, fichier = :fichier, notes = :notes
                WHERE id = :id";
        
        $data['id'] = $id;
        $data['fichier'] = $filename;
        $data['statut'] = 'Archivé';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        // Récupérer le fichier pour le supprimer
        $old = $this->get($id);
        if ($old && $old['fichier'] && file_exists(UPLOAD_DIR . $old['fichier'])) {
            unlink(UPLOAD_DIR . $old['fichier']);
        }
        
        $sql = "DELETE FROM archive_lettres WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function get($id) {
        $sql = "SELECT * FROM archive_lettres WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

$process = new ArchiveLettresProcess();
$req = $_REQUEST['req'] ?? '';

switch($req) {
    case 'add':
        $result = $process->add($_POST, $_FILES['fichier'] ?? []);
        $_SESSION['message'] = $result ? 'Lettre ajoutée avec succès.' : 'Erreur lors de l\'ajout.';
        $_SESSION['message_type'] = $result ? 'success' : 'danger';
        header('Location: archive_lettres.php');
        break;

    case 'edit':
        $id = $_POST['id'];
        unset($_POST['req'], $_POST['id']);
        $result = $process->update($id, $_POST, $_FILES['fichier'] ?? []);
        $_SESSION['message'] = $result ? 'Lettre modifiée avec succès.' : 'Erreur lors de la modification.';
        $_SESSION['message_type'] = $result ? 'success' : 'danger';
        header('Location: archive_lettres.php');
        break;

    case 'delete':
        $id = $_GET['id'];
        $result = $process->delete($id);
        $_SESSION['message'] = $result ? 'Lettre supprimée.' : 'Erreur lors de la suppression.';
        $_SESSION['message_type'] = $result ? 'warning' : 'danger';
        header('Location: archive_lettres.php');
        break;

    case 'get':
        $id = $_GET['id'];
        $data = $process->get($id);
        header('Content-Type: application/json');
        echo json_encode($data);
        break;

    default:
        header('Location: archive_lettres.php');
        break;
}
?>