<?php
/**
 * chat_api.php — API AJAX pour le système de chat
 * Actions : get_users, get_messages, send_message, mark_read,
 *           get_groups, get_group_messages, send_group_message,
 *           create_group, unread_count
 */
session_start();
require_once("config.php");

if (!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'Non authentifié']); exit();
}

header('Content-Type: application/json');
$me = (int)$_SESSION['id'];

// Connexion PDO directe
$pdo = new PDO(
    DB_TYPE.":host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
    DB_USER,
    DB_PWD,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]
);

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Auto-join groupe "Tout le Personnel" (id=1) à chaque connexion
$pdo->prepare("INSERT IGNORE INTO chat_group_members_tb (group_id,user_id) VALUES (1,?)")
    ->execute([$me]);

switch ($action) {

    // ----------------------------------------------------------
// LISTE DES UTILISATEURS (pour chat privé)
// ----------------------------------------------------------
case 'get_users':
    $stmt = $pdo->prepare("
        SELECT u.id,
               CONCAT(u.user_sname,' ',u.user_lname) AS name,
               u.image, u.fonction,
               -- Nb messages non lus de cet utilisateur vers moi
               (SELECT COUNT(*) FROM chat_messages_tb
                WHERE sender_id=u.id AND receiver_id=? AND is_read=0) AS unread,
               -- Dernier message entre nous
               (SELECT message FROM chat_messages_tb
                WHERE (sender_id=u.id AND receiver_id=?)
                   OR (sender_id=? AND receiver_id=u.id)
                ORDER BY created_at DESC LIMIT 1) AS last_msg,
               (SELECT created_at FROM chat_messages_tb
                WHERE (sender_id=u.id AND receiver_id=?)
                   OR (sender_id=? AND receiver_id=u.id)
                ORDER BY created_at DESC LIMIT 1) AS last_time
        FROM user_tb u
        WHERE u.id != ? 
          AND u.active = 1
          AND u.force_password_change = 0
        ORDER BY last_time DESC, name ASC
    ");
    $stmt->execute([$me,$me,$me,$me,$me,$me]);
    echo json_encode($stmt->fetchAll());
    break;

    // ----------------------------------------------------------
    // MESSAGES PRIVÉS entre moi et un autre utilisateur
    // ----------------------------------------------------------
    case 'get_messages':
        $with = (int)($_GET['with'] ?? 0);
        if (!$with) { echo json_encode([]); break; }
        $stmt = $pdo->prepare("
            SELECT m.id, m.sender_id, m.message, m.is_read,
                   DATE_FORMAT(m.created_at,'%H:%i') AS time,
                   DATE_FORMAT(m.created_at,'%Y-%m-%d') AS date_full,
                   DATE_FORMAT(m.created_at,'%d/%m/%Y') AS date_fr,
                   DATE(m.created_at) AS date_only,
                   m.created_at,
                   CONCAT(u.user_fname,' ',u.user_lname) AS sender_name,
                   u.image AS sender_image
            FROM chat_messages_tb m
            JOIN user_tb u ON u.id = m.sender_id
            WHERE (m.sender_id=? AND m.receiver_id=?)
               OR (m.sender_id=? AND m.receiver_id=?)
            ORDER BY m.created_at ASC
            LIMIT 100
        ");
        $stmt->execute([$me,$with,$with,$me]);
        echo json_encode($stmt->fetchAll());
        break;

    // ----------------------------------------------------------
    // ENVOYER UN MESSAGE PRIVÉ
    // ----------------------------------------------------------
    case 'send_message':
        $to  = (int)($_POST['to'] ?? 0);
        $msg = trim($_POST['message'] ?? '');
        if (!$to || !$msg) { echo json_encode(['ok'=>false]); break; }
        $stmt = $pdo->prepare("INSERT INTO chat_messages_tb (sender_id,receiver_id,message) VALUES (?,?,?)");
        $ok = $stmt->execute([$me,$to,$msg]);
        echo json_encode(['ok'=>$ok, 'id'=>$pdo->lastInsertId()]);
        break;

    // ----------------------------------------------------------
    // MARQUER LES MESSAGES COMME LUS
    // ----------------------------------------------------------
    case 'mark_read':
        $from = (int)($_POST['from'] ?? 0);
        if (!$from) { echo json_encode(['ok'=>false]); break; }
        $stmt = $pdo->prepare("UPDATE chat_messages_tb SET is_read=1 WHERE sender_id=? AND receiver_id=? AND is_read=0");
        $stmt->execute([$from,$me]);
        echo json_encode(['ok'=>true]);
        break;

    // ----------------------------------------------------------
    // LISTE DES GROUPES dont je suis membre
    // ----------------------------------------------------------
    case 'get_groups':
        $stmt = $pdo->prepare("
            SELECT g.id, g.name, g.avatar,
                   -- Nb messages non lus
                   (SELECT COUNT(*) FROM chat_group_messages_tb gm
                    LEFT JOIN chat_group_reads_tb gr ON gr.group_id=gm.group_id AND gr.user_id=?
                    WHERE gm.group_id=g.id AND gm.sender_id!=?
                      AND (gr.last_read IS NULL OR gm.created_at > gr.last_read)) AS unread,
                   -- Dernier message
                   (SELECT message FROM chat_group_messages_tb WHERE group_id=g.id ORDER BY created_at DESC LIMIT 1) AS last_msg,
                   (SELECT created_at FROM chat_group_messages_tb WHERE group_id=g.id ORDER BY created_at DESC LIMIT 1) AS last_time
            FROM chat_groups_tb g
            JOIN chat_group_members_tb gm ON gm.group_id=g.id AND gm.user_id=?
            ORDER BY last_time DESC, g.name ASC
        ");
        $stmt->execute([$me,$me,$me]);
        echo json_encode($stmt->fetchAll());
        break;

    // ----------------------------------------------------------
    // MESSAGES D'UN GROUPE
    // ----------------------------------------------------------
    case 'get_group_messages':
        $gid = (int)($_GET['group_id'] ?? 0);
        if (!$gid) { echo json_encode([]); break; }
        $stmt = $pdo->prepare("
            SELECT m.id, m.sender_id, m.message,
                   DATE_FORMAT(m.created_at,'%H:%i') AS time,
                   DATE_FORMAT(m.created_at,'%Y-%m-%d') AS date_full,
                   DATE_FORMAT(m.created_at,'%d/%m/%Y') AS date_fr,
                   DATE(m.created_at) AS date_only,
                   m.created_at,
                   CONCAT(u.user_fname,' ',u.user_lname) AS sender_name,
                   u.image AS sender_image,
                   u.fonction
            FROM chat_group_messages_tb m
            JOIN user_tb u ON u.id=m.sender_id
            WHERE m.group_id=?
            ORDER BY m.created_at ASC
            LIMIT 100
        ");
        $stmt->execute([$gid]);
        // Marquer comme lu
        $pdo->prepare("INSERT INTO chat_group_reads_tb (group_id,user_id,last_read)
                       VALUES (?,?,NOW()) ON DUPLICATE KEY UPDATE last_read=NOW()")
            ->execute([$gid,$me]);
        echo json_encode($stmt->fetchAll());
        break;

    // ----------------------------------------------------------
    // ENVOYER UN MESSAGE DE GROUPE
    // ----------------------------------------------------------
    case 'send_group_message':
        $gid = (int)($_POST['group_id'] ?? 0);
        $msg = trim($_POST['message'] ?? '');
        if (!$gid || !$msg) { echo json_encode(['ok'=>false]); break; }
        // Vérifier que je suis membre
        $chk = $pdo->prepare("SELECT 1 FROM chat_group_members_tb WHERE group_id=? AND user_id=?");
        $chk->execute([$gid,$me]);
        if (!$chk->fetch()) { echo json_encode(['ok'=>false,'error'=>'Non membre']); break; }
        $stmt = $pdo->prepare("INSERT INTO chat_group_messages_tb (group_id,sender_id,message) VALUES (?,?,?)");
        $ok = $stmt->execute([$gid,$me,$msg]);
        // Mettre à jour ma lecture
        $pdo->prepare("INSERT INTO chat_group_reads_tb (group_id,user_id,last_read)
                       VALUES (?,?,NOW()) ON DUPLICATE KEY UPDATE last_read=NOW()")
            ->execute([$gid,$me]);
        echo json_encode(['ok'=>$ok, 'id'=>$pdo->lastInsertId()]);
        break;

    // ----------------------------------------------------------
    // CRÉER UN GROUPE
    // ----------------------------------------------------------
    case 'create_group':
        $name    = trim($_POST['name'] ?? '');
        $members = $_POST['members'] ?? [];
        $avatar  = trim($_POST['avatar'] ?? '👥');
        if (!$name) { echo json_encode(['ok'=>false]); break; }
        $pdo->prepare("INSERT INTO chat_groups_tb (name,avatar,created_by) VALUES (?,?,?)")
            ->execute([$name,$avatar,$me]);
        $gid = $pdo->lastInsertId();
        // Ajouter le créateur + les membres
        $members = array_unique(array_merge([(int)$me], array_map('intval',$members)));
        foreach ($members as $uid) {
            $pdo->prepare("INSERT IGNORE INTO chat_group_members_tb (group_id,user_id) VALUES (?,?)")
                ->execute([$gid,$uid]);
        }
        echo json_encode(['ok'=>true,'group_id'=>$gid]);
        break;

    // ----------------------------------------------------------
    // TOTAL NON LUS (pour badge nav)
    // ----------------------------------------------------------
    case 'unread_count':
        $stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM chat_messages_tb WHERE receiver_id=? AND is_read=0");
        $stmt->execute([$me]);
        $priv = (int)$stmt->fetchColumn();

        $stmt2 = $pdo->prepare("
            SELECT COUNT(*) FROM chat_group_messages_tb gm
            JOIN chat_group_members_tb mem ON mem.group_id=gm.group_id AND mem.user_id=?
            LEFT JOIN chat_group_reads_tb gr ON gr.group_id=gm.group_id AND gr.user_id=?
            WHERE gm.sender_id!=?
              AND (gr.last_read IS NULL OR gm.created_at > gr.last_read)
        ");
        $stmt2->execute([$me,$me,$me]);
        $grp = (int)$stmt2->fetchColumn();

        echo json_encode(['total'=>$priv+$grp, 'private'=>$priv, 'group'=>$grp]);
        break;

    // ----------------------------------------------------------
    // NOUVEAUX MESSAGES (polling — depuis un certain ID ou timestamp)
    // ----------------------------------------------------------
    case 'new_private':
        $with       = (int)($_GET['with'] ?? 0);
        $last_id    = (int)($_GET['last_id'] ?? 0);
        $stmt = $pdo->prepare("
            SELECT m.id, m.sender_id, m.message,
                   DATE_FORMAT(m.created_at,'%H:%i') AS time,
                   DATE_FORMAT(m.created_at,'%Y-%m-%d') AS date_full,
                   DATE_FORMAT(m.created_at,'%d/%m/%Y') AS date_fr,
                   DATE(m.created_at) AS date_only,
                   m.created_at,
                   CONCAT(u.user_fname,' ',u.user_lname) AS sender_name,
                   u.image AS sender_image
            FROM chat_messages_tb m
            JOIN user_tb u ON u.id=m.sender_id
            WHERE ((m.sender_id=? AND m.receiver_id=?) OR (m.sender_id=? AND m.receiver_id=?))
              AND m.id > ?
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([$me,$with,$with,$me,$last_id]);
        echo json_encode($stmt->fetchAll());
        break;

    case 'new_group':
        $gid     = (int)($_GET['group_id'] ?? 0);
        $last_id = (int)($_GET['last_id'] ?? 0);
        $stmt = $pdo->prepare("
            SELECT m.id, m.sender_id, m.message,
                   DATE_FORMAT(m.created_at,'%H:%i') AS time,
                   DATE_FORMAT(m.created_at,'%Y-%m-%d') AS date_full,
                   DATE_FORMAT(m.created_at,'%d/%m/%Y') AS date_fr,
                   DATE(m.created_at) AS date_only,
                   m.created_at,
                   CONCAT(u.user_fname,' ',u.user_lname) AS sender_name,
                   u.image AS sender_image, u.fonction
            FROM chat_group_messages_tb m
            JOIN user_tb u ON u.id=m.sender_id
            WHERE m.group_id=? AND m.id > ?
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([$gid,$last_id]);
        $rows = $stmt->fetchAll();
        if (!empty($rows)) {
            $pdo->prepare("INSERT INTO chat_group_reads_tb (group_id,user_id,last_read)
                           VALUES (?,?,NOW()) ON DUPLICATE KEY UPDATE last_read=NOW()")
                ->execute([$gid,$me]);
        }
        echo json_encode($rows);
        break;

    // ----------------------------------------------------------
    // LISTER LES MEMBRES D'UN GROUPE + TOUS LES UTILISATEURS
    // ----------------------------------------------------------
    case 'get_group_members':
        $gid = (int)($_GET['group_id'] ?? 0);
        if (!$gid) { echo json_encode([]); break; }
        // Membres actuels du groupe
        $stmt = $pdo->prepare("
            SELECT u.id,
                   CONCAT(u.user_sname,' ',u.user_lname) AS name,
                   u.image, u.fonction
            FROM chat_group_members_tb gm
            JOIN user_tb u ON u.id = gm.user_id
            WHERE gm.group_id = ?
            ORDER BY name ASC
        ");
        $stmt->execute([$gid]);
        $members = $stmt->fetchAll();

        // Tous les utilisateurs actifs (pour la liste "à ajouter")
        $stmt2 = $pdo->prepare("
            SELECT u.id,
                   CONCAT(u.user_sname,' ',u.user_lname) AS name,
                   u.image, u.fonction
            FROM user_tb u
            WHERE u.active = 1
            ORDER BY name ASC
        ");
        $stmt2->execute();
        $all = $stmt2->fetchAll();

        echo json_encode(['members' => $members, 'all_users' => $all]);
        break;

    // ----------------------------------------------------------
    // AJOUTER UN OU PLUSIEURS MEMBRES AU GROUPE
    // ----------------------------------------------------------
    case 'add_member':
        $gid     = (int)($_POST['group_id'] ?? 0);
        $userIds = $_POST['user_ids'] ?? [];   // tableau d'ids
        if (!$gid || empty($userIds)) { echo json_encode(['ok'=>false]); break; }
        $added = 0;
        foreach ($userIds as $uid) {
            $uid = (int)$uid;
            if (!$uid) continue;
            $pdo->prepare("INSERT IGNORE INTO chat_group_members_tb (group_id,user_id) VALUES (?,?)")
                ->execute([$gid, $uid]);
            $added++;
        }
        echo json_encode(['ok'=>true, 'added'=>$added]);
        break;

    // ----------------------------------------------------------
    // RETIRER UN MEMBRE DU GROUPE (sauf groupe 1 = tout le staff)
    // ----------------------------------------------------------
    case 'remove_member':
        $gid = (int)($_POST['group_id'] ?? 0);
        $uid = (int)($_POST['user_id']  ?? 0);
        if (!$gid || !$uid) { echo json_encode(['ok'=>false]); break; }
        if ($gid === 1) { echo json_encode(['ok'=>false,'error'=>'Impossible de retirer du groupe principal']); break; }
        $pdo->prepare("DELETE FROM chat_group_members_tb WHERE group_id=? AND user_id=?")
            ->execute([$gid, $uid]);
        echo json_encode(['ok'=>true]);
        break;

    // ----------------------------------------------------------
    // AUTO-AJOUTER AU GROUPE PRINCIPAL (appelé à la création d'un user)
    // ----------------------------------------------------------
    case 'auto_join_main':
        $uid = (int)($_POST['user_id'] ?? 0);
        if (!$uid) { echo json_encode(['ok'=>false]); break; }
        $pdo->prepare("INSERT IGNORE INTO chat_group_members_tb (group_id,user_id) VALUES (1,?)")
            ->execute([$uid]);
        echo json_encode(['ok'=>true]);
        break;

    default:
        echo json_encode(['error'=>'Action inconnue']);
}