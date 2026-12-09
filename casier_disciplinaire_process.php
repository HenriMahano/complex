<?php
session_start();
require_once("permission.php");
protectPage(['Admin','Prefet','DE','Secretaire','DD']);
require_once("config.php");

class CasierDisciplinaireProcess {
    private $db;
    
    public function __construct() {
        try {
            $this->db = new PDO(DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PWD);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die(json_encode(['success' => false, 'message' => 'Erreur de connexion']));
        }
    }

    public function getActiveYear() {
        $sql = "SELECT id FROM year_tb WHERE active = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : 0;
    }

    public function add($data) {
        // Filtrer les données pour ne garder que les champs de la table
        $allowed = ['eleve_id', 'classe_id', 'date_incident', 'type_incident', 
                    'gravite', 'description', 'sanction_appliquee', 'duree_sanction', 
                    'decision_direction', 'parent_contacte', 'statut', 'created_by'];
        
        $filtered = array_intersect_key($data, array_flip($allowed));
        $filtered['created_by'] = $_SESSION['id'] ?? 1;
        
        $sql = "INSERT INTO casier_disciplinaire 
                (eleve_id, classe_id, date_incident, type_incident, 
                 gravite, description, sanction_appliquee, duree_sanction, 
                 decision_direction, parent_contacte, statut, created_by) 
                VALUES 
                (:eleve_id, :classe_id, :date_incident, :type_incident,
                 :gravite, :description, :sanction_appliquee, :duree_sanction,
                 :decision_direction, :parent_contacte, :statut, :created_by)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($filtered);
    }

    public function update($id, $data) {
        // Filtrer les données pour ne garder que les champs de la table
        $allowed = ['eleve_id', 'classe_id', 'date_incident', 'type_incident', 
                    'gravite', 'description', 'sanction_appliquee', 'duree_sanction', 
                    'decision_direction', 'parent_contacte', 'statut'];
        
        $filtered = array_intersect_key($data, array_flip($allowed));
        $filtered['id'] = $id;
        
        $sql = "UPDATE casier_disciplinaire SET 
                eleve_id = :eleve_id, classe_id = :classe_id, 
                date_incident = :date_incident, type_incident = :type_incident,
                gravite = :gravite, description = :description, 
                sanction_appliquee = :sanction_appliquee, duree_sanction = :duree_sanction,
                decision_direction = :decision_direction, parent_contacte = :parent_contacte, 
                statut = :statut
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($filtered);
    }

    public function delete($id) {
        $sql = "DELETE FROM casier_disciplinaire WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function get($id) {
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

    public function getElevesByClasse($classe_id) {
        $year_id = $this->getActiveYear();
        $sql = "SELECT s.id, s.sname, s.lname, s.matricule 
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
}

$process = new CasierDisciplinaireProcess();
$req = $_REQUEST['req'] ?? '';

switch($req) {
    case 'add':
        $result = $process->add($_POST);
        $_SESSION['message'] = $result ? 'Incident ajouté avec succès.' : 'Erreur lors de l\'ajout.';
        $_SESSION['message_type'] = $result ? 'success' : 'danger';
        header('Location: casier_disciplinaire.php');
        break;

    case 'edit':
        $id = $_POST['id'];
        unset($_POST['req'], $_POST['id']);
        $result = $process->update($id, $_POST);
        $_SESSION['message'] = $result ? 'Incident modifié avec succès.' : 'Erreur lors de la modification.';
        $_SESSION['message_type'] = $result ? 'success' : 'danger';
        header('Location: casier_disciplinaire.php');
        break;

    case 'delete':
        $id = $_GET['id'];
        $result = $process->delete($id);
        $_SESSION['message'] = $result ? 'Incident supprimé.' : 'Erreur lors de la suppression.';
        $_SESSION['message_type'] = $result ? 'warning' : 'danger';
        header('Location: casier_disciplinaire.php');
        break;

    case 'get':
        $id = $_GET['id'];
        $data = $process->get($id);
        header('Content-Type: application/json');
        echo json_encode($data);
        break;

    case 'get_eleve_incidents':
        $eleve_id = $_GET['eleve_id'];
        $data = $process->getIncidentsByEleve($eleve_id);
        header('Content-Type: application/json');
        echo json_encode($data);
        break;

    case 'get_eleves':
        $classe_id = $_GET['classe_id'];
        $data = $process->getElevesByClasse($classe_id);
        header('Content-Type: application/json');
        echo json_encode($data);
        break;

    default:
        header('Location: casier_disciplinaire.php');
        break;
}
?>