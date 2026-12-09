<?php
// Démarrer la bufferisation pour éviter les erreurs de headers
ob_start();

session_start();
require_once("permission.php");
protectPage(['Admin', 'Prefet', 'DE', 'Comptable', 'DD']);
require_once("session_check.php");
require_once("config.php");

// Vérifier que la classe Calendar existe
if (!class_exists('Calendar')) {
    class Calendar
    {
        private $con;
        private $user_id;

        public function __construct()
        {
            try {
                $this->con = new PDO(DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PWD, [
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);
            } catch (PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
            }
            $this->user_id = $_SESSION['id'] ?? 0;
        }

        public function getEvents($start_date = null, $end_date = null)
        {
            try {
                $sql = "SELECT e.*, 
                            CONCAT(u.user_sname,' ',u.user_lname) AS created_by_name
                        FROM events_tb e
                        LEFT JOIN user_tb u ON u.id = e.created_by
                        WHERE e.status = 1";

                $params = [];

                if ($start_date && $end_date) {
                    $sql .= " AND (e.start_date BETWEEN :start AND :end 
                              OR e.end_date BETWEEN :start AND :end
                              OR (e.start_date <= :start AND e.end_date >= :end))";
                    $params[':start'] = $start_date;
                    $params[':end'] = $end_date;
                }

                $sql .= " ORDER BY e.start_date ASC, e.start_time ASC";

                $stmt = $this->con->prepare($sql);
                $stmt->execute($params);
                return $stmt->fetchAll();
            } catch (PDOException $e) {
                return [];
            }
        }

        public function getUpcomingEvents($limit = 10)
        {
            try {
                $sql = "SELECT e.*, 
                            CONCAT(u.user_sname,' ',u.user_lname) AS created_by_name,
                            DATEDIFF(e.start_date, CURDATE()) AS days_until
                        FROM events_tb e
                        LEFT JOIN user_tb u ON u.id = e.created_by
                        WHERE e.status = 1 
                            AND e.start_date >= CURDATE()
                        ORDER BY e.start_date ASC
                        LIMIT :limit";

                $stmt = $this->con->prepare($sql);
                $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetchAll();
            } catch (PDOException $e) {
                return [];
            }
        }

        public function addEvent($data)
        {
            try {
                $sql = "INSERT INTO events_tb 
                        (title, description, event_type, start_date, end_date, 
                         start_time, end_time, location, color, is_recurring, 
                         recurrence_pattern, created_by) 
                        VALUES 
                        (:title, :description, :event_type, :start_date, :end_date,
                         :start_time, :end_time, :location, :color, :is_recurring,
                         :recurrence_pattern, :created_by)";

                $stmt = $this->con->prepare($sql);
                return $stmt->execute([
                    ':title' => $data['title'],
                    ':description' => $data['description'] ?? '',
                    ':event_type' => $data['event_type'] ?? 'other',
                    ':start_date' => $data['start_date'],
                    ':end_date' => $data['end_date'] ?? $data['start_date'],
                    ':start_time' => $data['start_time'] ?? null,
                    ':end_time' => $data['end_time'] ?? null,
                    ':location' => $data['location'] ?? '',
                    ':color' => $data['color'] ?? '#4e73df',
                    ':is_recurring' => $data['is_recurring'] ?? 0,
                    ':recurrence_pattern' => $data['recurrence_pattern'] ?? null,
                    ':created_by' => $this->user_id
                ]);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function deleteEvent($id)
        {
            try {
                $sql = "UPDATE events_tb SET status = 0 WHERE id = :id";
                $stmt = $this->con->prepare($sql);
                return $stmt->execute([':id' => $id]);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function getHolidays($year = null)
        {
            try {
                $year = $year ?: date('Y');
                $sql = "SELECT * FROM holidays_tb WHERE YEAR(date) = :year OR is_recurring = 1 ORDER BY date ASC";
                $stmt = $this->con->prepare($sql);
                $stmt->execute([':year' => $year]);
                return $stmt->fetchAll();
            } catch (PDOException $e) {
                return [];
            }
        }

        public function addHoliday($data)
        {
            try {
                $sql = "INSERT INTO holidays_tb (date, name, description, color, is_recurring) 
                        VALUES (:date, :name, :description, :color, :is_recurring)";
                $stmt = $this->con->prepare($sql);
                return $stmt->execute($data);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function deleteHoliday($id)
        {
            try {
                $sql = "DELETE FROM holidays_tb WHERE id = :id";
                $stmt = $this->con->prepare($sql);
                return $stmt->execute([':id' => $id]);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function getPaymentSettings()
        {
            try {
                $sql = "SELECT * FROM payment_settings_tb ORDER BY id DESC LIMIT 1";
                $stmt = $this->con->prepare($sql);
                $stmt->execute();
                return $stmt->fetch() ?: [
                    'payment_deadline_day' => 15,
                    'late_penalty_rate' => 5.00,
                    'grace_period_days' => 5
                ];
            } catch (PDOException $e) {
                return [
                    'payment_deadline_day' => 15,
                    'late_penalty_rate' => 5.00,
                    'grace_period_days' => 5
                ];
            }
        }

        public function getNotifications($user_id = null)
        {
            try {
                $user_id = $user_id ?: $this->user_id;
                $sql = "SELECT * FROM notifications_tb 
                        WHERE user_id = :user_id 
                        ORDER BY created_at DESC 
                        LIMIT 20";
                $stmt = $this->con->prepare($sql);
                $stmt->execute([':user_id' => $user_id]);
                return $stmt->fetchAll();
            } catch (PDOException $e) {
                return [];
            }
        }

        public function getUnreadNotificationsCount($user_id = null)
        {
            try {
                $user_id = $user_id ?: $this->user_id;
                $sql = "SELECT COUNT(*) FROM notifications_tb 
                        WHERE user_id = :user_id AND is_read = 0";
                $stmt = $this->con->prepare($sql);
                $stmt->execute([':user_id' => $user_id]);
                return (int)$stmt->fetchColumn();
            } catch (PDOException $e) {
                return 0;
            }
        }

        public function markAllNotificationsRead($user_id = null)
        {
            try {
                $user_id = $user_id ?: $this->user_id;
                $sql = "UPDATE notifications_tb SET is_read = 1, read_at = NOW() 
                        WHERE user_id = :user_id AND is_read = 0";
                $stmt = $this->con->prepare($sql);
                return $stmt->execute([':user_id' => $user_id]);
            } catch (PDOException $e) {
                return false;
            }
        }
    }
}

$calendar = new Calendar();

// ─── TRAITEMENT DES FORMULAIRES ───
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_event'])) {
        $result = $calendar->addEvent([
            'title' => $_POST['title'],
            'description' => $_POST['description'] ?? '',
            'event_type' => $_POST['event_type'],
            'start_date' => $_POST['start_date'],
            'end_date' => $_POST['end_date'] ?? $_POST['start_date'],
            'start_time' => $_POST['start_time'] ?? null,
            'end_time' => $_POST['end_time'] ?? null,
            'location' => $_POST['location'] ?? '',
            'color' => $_POST['color'] ?? '#4e73df',
            'is_recurring' => isset($_POST['is_recurring']) ? 1 : 0,
            'recurrence_pattern' => $_POST['recurrence_pattern'] ?? null
        ]);
        header('Location: calendar.php?msg=' . ($result ? 'event_added' : 'error'));
        exit();
    }

    if (isset($_POST['add_holiday'])) {
        $result = $calendar->addHoliday([
            'date' => $_POST['date'],
            'name' => $_POST['name'],
            'description' => $_POST['description'] ?? '',
            'color' => '#e74a3b',
            'is_recurring' => isset($_POST['is_recurring']) ? 1 : 0
        ]);
        header('Location: calendar.php?msg=' . ($result ? 'holiday_added' : 'error'));
        exit();
    }

    if (isset($_POST['mark_all_read'])) {
        $calendar->markAllNotificationsRead();
        header('Location: calendar.php');
        exit();
    }
}

// ─── SUPPRESSIONS ───
if (isset($_GET['delete_event'])) {
    $calendar->deleteEvent((int)$_GET['delete_event']);
    header('Location: calendar.php?msg=event_deleted');
    exit();
}

if (isset($_GET['delete_holiday'])) {
    $calendar->deleteHoliday((int)$_GET['delete_holiday']);
    header('Location: calendar.php?msg=holiday_deleted');
    exit();
}

// ─── RÉCUPÉRATION DES DONNÉES ───
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');

$start_date = date('Y-m-d', strtotime("$year-$month-01"));
$end_date = date('Y-m-d', strtotime("$year-$month-01 +1 month -1 day"));

$events = $calendar->getEvents($start_date, $end_date);
$upcoming = $calendar->getUpcomingEvents(10);
$holidays = $calendar->getHolidays($year);
$notifications = $calendar->getNotifications();
$unreadCount = $calendar->getUnreadNotificationsCount();

// Nettoyer le buffer
ob_clean();

include_once("head.php");
include_once("nav.php");
include_once("alerts.php");
?>

<style>
:root {
    --primary: #090788;
    --primary-light: #2d2bcc;
    --green: #00c48c;
    --red: #ff4d67;
    --yellow: #ffb800;
    --blue: #4e73df;
    --cyan: #00c5dc;
    --purple: #7b61ff;
    --dark: #1a1a2e;
    --surface: #f4f6fb;
    --card-bg: #fff;
    --border: rgba(0, 0, 0, 0.07);
    --shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
    --radius: 16px;
}

.midde_cont {
    background: var(--surface);
    min-height: 100vh;
    padding: 20px;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 12px;
}
.page-header h1 {
    font-size: 22px;
    font-weight: 800;
    color: var(--dark);
    margin: 0;
}
.page-header h1 i {
    color: var(--primary);
    margin-right: 10px;
}
.page-header .subtitle {
    font-size: 13px;
    color: #aaa;
}

.btn-pro {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    transition: all 0.25s ease;
    text-decoration: none;
}
.btn-pro:active {
    transform: scale(0.97);
}
.btn-primary {
    background: var(--primary);
    color: #fff;
}
.btn-primary:hover {
    background: var(--primary-light);
    box-shadow: 0 4px 16px rgba(9, 7, 136, 0.3);
    color: #fff;
}
.btn-success {
    background: var(--green);
    color: #fff;
}
.btn-success:hover {
    box-shadow: 0 4px 16px rgba(0, 196, 140, 0.3);
    color: #fff;
}
.btn-danger {
    background: var(--red);
    color: #fff;
}
.btn-danger:hover {
    box-shadow: 0 4px 16px rgba(255, 77, 103, 0.3);
    color: #fff;
}
.btn-outline {
    background: transparent;
    border: 2px solid var(--border);
    color: var(--dark);
}
.btn-outline:hover {
    background: var(--border);
}
.btn-sm {
    padding: 6px 12px;
    font-size: 11px;
    border-radius: 8px;
}
.btn-delete {
    background: #e03a3a;
    color: #fff;
    border: none;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.btn-delete:hover {
    background: #c0392b;
}
.btn-delete i {
    font-size: 11px;
}

.card-pro {
    background: var(--card-bg);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: transform .25s, box-shadow .25s;
    margin-bottom: 20px;
}
.card-pro:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
}
.card-header {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}
.card-header h5 {
    font-size: 14px;
    font-weight: 700;
    color: var(--dark);
    margin: 0;
}
.card-body {
    padding: 20px;
}
.badge-pill {
    background: #f0f0ff;
    color: var(--primary);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 2px;
}
.calendar-header {
    padding: 10px;
    text-align: center;
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    color: #aaa;
    background: #f8f9fc;
    border-radius: 6px;
}
.calendar-day {
    min-height: 80px;
    padding: 6px 8px;
    background: #fafbfc;
    border-radius: 6px;
    cursor: default;
    transition: background .15s;
    position: relative;
}
.calendar-day:hover {
    background: #f0f2f5;
}
.calendar-day .day-number {
    font-size: 12px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 4px;
}
.calendar-day .day-number.other-month {
    color: #ccc;
}
.calendar-day .day-number.today {
    background: var(--primary);
    color: #fff;
    display: inline-block;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    text-align: center;
    line-height: 28px;
}
.calendar-day .event-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
    margin: 1px;
    cursor: pointer;
}
.calendar-day .day-events {
    display: flex;
    flex-wrap: wrap;
    gap: 2px;
    margin-top: 2px;
}
.calendar-day .day-event-label {
    font-size: 8px;
    padding: 1px 4px;
    border-radius: 3px;
    color: #fff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
}
.calendar-day .day-more {
    font-size: 8px;
    color: #aaa;
    cursor: pointer;
}

.event-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-left: 4px solid var(--primary);
    background: #f8f9fc;
    border-radius: 8px;
    margin-bottom: 8px;
    transition: background .15s;
}
.event-item:hover {
    background: #f0f2f5;
}
.event-item .event-date {
    font-size: 11px;
    font-weight: 600;
    color: #aaa;
    min-width: 60px;
}
.event-item .event-title {
    flex: 1;
    font-weight: 600;
    font-size: 13px;
    color: var(--dark);
}
.event-item .event-title small {
    font-weight: 400;
    color: #aaa;
    font-size: 11px;
}
.event-item .event-badge {
    font-size: 9px;
    padding: 2px 8px;
    border-radius: 12px;
    font-weight: 700;
    text-transform: uppercase;
}
.event-badge.academic {
    background: #e8f0fe;
    color: #1a73e8;
}
.event-badge.holiday {
    background: #fce8e6;
    color: #d93025;
}
.event-badge.exam {
    background: #fef7e0;
    color: #e37400;
}
.event-badge.vacation {
    background: #e6f4ea;
    color: #1e8e3e;
}
.event-badge.payment {
    background: #f3e8fd;
    color: #7b61ff;
}
.event-badge.other {
    background: #f1f3f4;
    color: #5f6368;
}
.event-actions {
    display: flex;
    gap: 4px;
    align-items: center;
    margin-left: auto;
}

.notification-item {
    display: flex;
    gap: 12px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--border);
    transition: background .15s;
    cursor: pointer;
}
.notification-item:hover {
    background: #f8f9fc;
}
.notification-item.unread {
    background: #f0f4ff;
}
.notification-item .notif-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 14px;
}
.notification-item .notif-content {
    flex: 1;
}
.notification-item .notif-title {
    font-weight: 600;
    font-size: 13px;
    color: var(--dark);
}
.notification-item .notif-message {
    font-size: 12px;
    color: #888;
    margin-top: 2px;
}
.notification-item .notif-time {
    font-size: 10px;
    color: #bbb;
    margin-top: 2px;
}
.notification-item .notif-unread-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--primary);
    flex-shrink: 0;
    margin-top: 4px;
}

.modal-content {
    border: none;
    border-radius: var(--radius);
    overflow: hidden;
}
.modal-header-pro {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: #fff;
    padding: 20px 24px;
}
.modal-header-pro h4 {
    margin: 0;
    font-weight: 700;
}
.modal-header-pro .close {
    color: #fff;
    opacity: 0.7;
    font-size: 24px;
    background: none;
    border: none;
    cursor: pointer;
}
.modal-header-pro .close:hover {
    opacity: 1;
}
.modal-body {
    padding: 24px;
}
.field-group {
    margin-bottom: 16px;
}
.field-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    color: #888;
    display: block;
    margin-bottom: 4px;
    letter-spacing: 0.5px;
}
.field-control {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-size: 14px;
    color: var(--dark);
    background: #fff;
    outline: none;
    transition: border .2s, box-shadow .2s;
    box-sizing: border-box;
}
.field-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(9, 7, 136, 0.1);
}
select.field-control {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
}
textarea.field-control {
    resize: vertical;
    min-height: 80px;
}
.btn-submit {
    width: 100%;
    padding: 12px;
    background: var(--primary);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s;
}
.btn-submit:hover {
    background: var(--primary-light);
}
.modal-footer {
    border-top: 1px solid var(--border);
    padding: 16px 24px;
    display: flex;
    justify-content: flex-end;
    gap: 8px;
}

@media (max-width: 768px) {
    .calendar-day {
        min-height: 50px;
        padding: 4px;
    }
    .calendar-day .day-number {
        font-size: 10px;
    }
    .calendar-day .day-event-label {
        font-size: 7px;
        padding: 1px 2px;
    }
    .calendar-day .event-dot {
        width: 4px;
        height: 4px;
    }
    .page-header h1 {
        font-size: 18px;
    }
    .page-header {
        flex-direction: column;
        align-items: flex-start;
    }
    .event-item {
        flex-wrap: wrap;
    }
    .event-actions {
        margin-left: 0 !important;
        width: 100%;
        justify-content: flex-end;
    }
}
</style>

<div class="midde_cont">
    <div class="container-fluid">

        <!-- HEADER -->
        <div class="page-header">
            <div>
                <h1><i class="fa fa-calendar"></i> Calendrier & Planning</h1>
                <div class="subtitle">
                    <?= date('F Y', strtotime("$year-$month-01")) ?> —
                    <?= count($events) ?> événements ce mois-ci
                </div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <?php if ($unreadCount > 0): ?>
                    <form method="POST" style="display:inline;">
                        <button type="submit" name="mark_all_read" class="btn-pro btn-success">
                            <i class="fa fa-check-double"></i> Tout lu (<?= $unreadCount ?>)
                        </button>
                    </form>
                <?php endif; ?>
                <button class="btn-pro btn-primary" data-toggle="modal" data-target="#eventModal">
                    <i class="fa fa-plus"></i> Événement
                </button>
                <button class="btn-pro btn-outline" data-toggle="modal" data-target="#holidayModal">
                    <i class="fa fa-calendar-plus"></i> Jour férié
                </button>
            </div>
        </div>

        <!-- ⚠️ AUCUN MESSAGE ICI — tout est géré par alerts.php -->

        <div class="row">
            <!-- CALENDRIER -->
            <div class="col-lg-8">
                <div class="card-pro">
                    <div class="card-header">
                        <h5><i class="fa fa-calendar-alt" style="color:var(--primary);"></i> <?= date('F Y', strtotime("$year-$month-01")) ?></h5>
                        <div style="display:flex;gap:6px;">
                            <a href="?month=<?= date('m', strtotime("$year-$month-01 -1 month")) ?>&year=<?= date('Y', strtotime("$year-$month-01 -1 month")) ?>" class="btn-pro btn-outline btn-sm">
                                <i class="fa fa-chevron-left"></i>
                            </a>
                            <a href="?month=<?= date('m') ?>&year=<?= date('Y') ?>" class="btn-pro btn-outline btn-sm">
                                Aujourd'hui
                            </a>
                            <a href="?month=<?= date('m', strtotime("$year-$month-01 +1 month")) ?>&year=<?= date('Y', strtotime("$year-$month-01 +1 month")) ?>" class="btn-pro btn-outline btn-sm">
                                <i class="fa fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="calendar-grid">
                            <?php
                            $daysInMonth = date('t', strtotime("$year-$month-01"));
                            $firstDay = date('N', strtotime("$year-$month-01"));
                            $today = date('Y-m-d');
                            $eventsByDate = [];
                            foreach ($events as $e) {
                                $start = $e['start_date'];
                                $end = $e['end_date'];
                                $current = new DateTime($start);
                                $endDate = new DateTime($end);
                                while ($current <= $endDate) {
                                    $dateKey = $current->format('Y-m-d');
                                    if (!isset($eventsByDate[$dateKey])) {
                                        $eventsByDate[$dateKey] = [];
                                    }
                                    $eventsByDate[$dateKey][] = $e;
                                    $current->modify('+1 day');
                                }
                            }

                            $holidaysByDate = [];
                            foreach ($holidays as $h) {
                                $dateKey = $h['date'];
                                if (!isset($holidaysByDate[$dateKey])) {
                                    $holidaysByDate[$dateKey] = [];
                                }
                                $holidaysByDate[$dateKey][] = $h;
                            }

                            $days = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
                            foreach ($days as $d) {
                                echo '<div class="calendar-header">' . $d . '</div>';
                            }

                            for ($i = 1; $i < $firstDay; $i++) {
                                echo '<div class="calendar-day" style="background:transparent;"></div>';
                            }

                            for ($day = 1; $day <= $daysInMonth; $day++) {
                                $dateKey = date('Y-m-d', strtotime("$year-$month-$day"));
                                $isToday = $dateKey === $today;
                                $dayEvents = $eventsByDate[$dateKey] ?? [];
                                $dayHolidays = $holidaysByDate[$dateKey] ?? [];
                                $isHoliday = !empty($dayHolidays);
                                ?>
                                <div class="calendar-day">
                                    <div class="day-number <?= $isToday ? 'today' : '' ?>">
                                        <?= $day ?>
                                        <?php if ($isHoliday): ?>
                                            <span style="font-size:8px;color:var(--red);"></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="day-events">
                                        <?php foreach (array_slice($dayEvents, 0, 3) as $e): ?>
                                            <span class="event-dot" style="background:<?= $e['color'] ?>;cursor:pointer;" 
                                                  title="<?= htmlspecialchars($e['title']) ?> (Cliquez pour supprimer)"
                                                  onclick="if(confirm('Supprimer l\'événement \'<?= addslashes($e['title']) ?>\' ?')) window.location.href='?delete_event=<?= $e['id'] ?>'">
                                            </span>
                                        <?php endforeach; ?>
                                        <?php if (count($dayEvents) > 3): ?>
                                            <span class="day-more">+<?= count($dayEvents) - 3 ?></span>
                                        <?php endif; ?>
                                        <?php foreach ($dayHolidays as $h): ?>
                                            <span class="day-event-label" style="background:<?= $h['color'] ?? '#e74a3b' ?>;">
                                                <?= htmlspecialchars($h['name']) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR DROIT -->
            <div class="col-lg-4">

                <!-- Événements à venir -->
                <div class="card-pro">
                    <div class="card-header">
                        <h5><i class="fa fa-clock" style="color:var(--yellow);"></i> À venir</h5>
                        <span class="badge-pill"><?= count($upcoming) ?></span>
                    </div>
                    <div class="card-body" style="max-height:400px;overflow-y:auto;">
                        <?php if (empty($upcoming)): ?>
                            <div style="text-align:center;color:#aaa;padding:20px;">
                                <i class="fa fa-inbox" style="font-size:24px;display:block;margin-bottom:8px;"></i>
                                Aucun événement à venir
                            </div>
                        <?php else: ?>
                            <?php foreach ($upcoming as $e): ?>
                                <div class="event-item" style="border-left-color:<?= $e['color'] ?>;">
                                    <div class="event-date">
                                        <?= date('d/m', strtotime($e['start_date'])) ?>
                                        <?php if ($e['start_date'] != $e['end_date']): ?>
                                            - <?= date('d/m', strtotime($e['end_date'])) ?>
                                        <?php endif; ?>
                                        <?php if ($e['days_until'] == 0): ?>
                                            <span style="color:var(--red);font-weight:700;">Aujourd'hui</span>
                                        <?php elseif ($e['days_until'] == 1): ?>
                                            <span style="color:var(--yellow);font-weight:700;">Demain</span>
                                        <?php else: ?>
                                            <span style="font-size:9px;color:#aaa;">J-<?= $e['days_until'] ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="event-title">
                                        <?= htmlspecialchars($e['title']) ?>
                                        <small><?= htmlspecialchars($e['location'] ?? '') ?></small>
                                    </div>
                                    <span class="event-badge <?= $e['event_type'] ?>">
                                        <?= $e['event_type'] ?>
                                    </span>
                                    <?php if (hasRoleBtn(['Admin', 'Prefet'])): ?>
                                        <div class="event-actions">
                                            <button class="btn-delete" 
                                                    onclick="deleteEvent(<?= $e['id'] ?>, '<?= addslashes($e['title']) ?>')">
                                                <i class="fa fa-trash"></i> Supprimer
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="card-pro">
                    <div class="card-header">
                        <h5><i class="fa fa-bell" style="color:var(--red);"></i> Notifications</h5>
                        <?php if ($unreadCount > 0): ?>
                            <span class="badge-pill" style="background:var(--red);color:#fff;">
                                <?= $unreadCount ?> non lues
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body" style="max-height:300px;overflow-y:auto;">
                        <?php if (empty($notifications)): ?>
                            <div style="text-align:center;color:#aaa;padding:20px;">
                                <i class="fa fa-bell-slash" style="font-size:24px;display:block;margin-bottom:8px;"></i>
                                Aucune notification
                            </div>
                        <?php else: ?>
                            <?php foreach ($notifications as $n): ?>
                                <div class="notification-item <?= $n['is_read'] ? '' : 'unread' ?>" 
                                     onclick="window.location.href='<?= $n['link'] ?? '#' ?>'">
                                    <div class="notif-icon" style="background:<?= $n['is_read'] ? '#f0f0f0' : '#e8f0fe' ?>;">
                                        <i class="fa fa-<?= $n['type'] == 'event_reminder' ? 'calendar' : ($n['type'] == 'payment_due' ? 'credit-card' : ($n['type'] == 'exam_reminder' ? 'pencil-square' : ($n['type'] == 'attendance_alert' ? 'user-times' : 'bell'))) ?>" 
                                           style="color:<?= $n['is_read'] ? '#aaa' : 'var(--primary)' ?>;"></i>
                                    </div>
                                    <div class="notif-content">
                                        <div class="notif-title"><?= htmlspecialchars($n['title']) ?></div>
                                        <div class="notif-message"><?= htmlspecialchars($n['message']) ?></div>
                                        <div class="notif-time"><?= date('d/m/Y H:i', strtotime($n['created_at'])) ?></div>
                                    </div>
                                    <?php if (!$n['is_read']): ?>
                                        <div class="notif-unread-dot"></div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Jours fériés -->
                <div class="card-pro">
                    <div class="card-header">
                        <h5><i class="fa fa-flag" style="color:var(--red);"></i> Jours fériés <?= $year ?></h5>
                        <button class="btn-pro btn-primary btn-sm" data-toggle="modal" data-target="#holidayModal">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="card-body" style="max-height:200px;overflow-y:auto;">
                        <?php if (empty($holidays)): ?>
                            <div style="text-align:center;color:#aaa;padding:12px;font-size:12px;">Aucun jour férié</div>
                        <?php else: ?>
                            <?php foreach ($holidays as $h): ?>
                                <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border);font-size:13px;align-items:center;">
                                    <span><?= date('d/m/Y', strtotime($h['date'])) ?></span>
                                    <span style="font-weight:600;color:var(--red);"> <?= htmlspecialchars($h['name']) ?></span>
                                    <?php if (hasRoleBtn(['Admin', 'Prefet'])): ?>
                                        <button class="btn-delete" 
                                                onclick="deleteHoliday(<?= $h['id'] ?>, '<?= addslashes($h['name']) ?>')">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL AJOUT ÉVÉNEMENT -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-pro">
                <h4><i class="fa fa-calendar-plus"></i> Nouvel événement</h4>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="field-group">
                        <label class="field-label">Titre *</label>
                        <input type="text" name="title" class="field-control" required placeholder="Titre de l'événement">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Description</label>
                        <textarea name="description" class="field-control" rows="3" placeholder="Description..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Date début *</label>
                                <input type="date" name="start_date" class="field-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Date fin</label>
                                <input type="date" name="end_date" class="field-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Heure début</label>
                                <input type="time" name="start_time" class="field-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Heure fin</label>
                                <input type="time" name="end_time" class="field-control">
                            </div>
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Lieu</label>
                        <input type="text" name="location" class="field-control" placeholder="Salle, adresse...">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Type</label>
                                <select name="event_type" class="field-control">
                                    <option value="academic">Académique</option>
                                    <option value="exam">Examen</option>
                                    <option value="holiday">Jour férié</option>
                                    <option value="vacation">Vacances</option>
                                    <option value="payment">Paiement</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Couleur</label>
                                <input type="color" name="color" class="field-control" value="#4e73df">
                            </div>
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="is_recurring" value="1" id="isRecurring"> 
                            Événement récurrent
                        </label>
                        <select name="recurrence_pattern" class="field-control" style="display:none;" id="recurrencePattern">
                            <option value="weekly">Hebdomadaire</option>
                            <option value="monthly">Mensuel</option>
                            <option value="yearly">Annuel</option>
                        </select>
                    </div>
                    <input type="hidden" name="add_event" value="1">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-pro btn-outline" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-pro btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL AJOUT JOUR FÉRIÉ -->
<div class="modal fade" id="holidayModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-pro">
                <h4><i class="fa fa-flag"></i> Ajouter un jour férié</h4>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="field-group">
                        <label class="field-label">Date *</label>
                        <input type="date" name="date" class="field-control" required>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Nom *</label>
                        <input type="text" name="name" class="field-control" required placeholder="Nom du jour férié">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Description</label>
                        <textarea name="description" class="field-control" rows="3" placeholder="Description..."></textarea>
                    </div>
                    <div class="field-group">
                        <label class="field-label" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="is_recurring" value="1"> 
                            Récurrent chaque année
                        </label>
                    </div>
                    <input type="hidden" name="add_holiday" value="1">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-pro btn-outline" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-pro btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('isRecurring').addEventListener('change', function() {
    document.getElementById('recurrencePattern').style.display = this.checked ? 'block' : 'none';
});

function deleteEvent(id, title) {
    Swal.fire({
        title: 'Supprimer cet événement ?',
        html: 'L\'événement <strong>' + title + '</strong> sera définitivement supprimé.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e03a3a',
        cancelButtonColor: '#2f6de1',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?delete_event=' + id;
        }
    });
}

function deleteHoliday(id, name) {
    Swal.fire({
        title: 'Supprimer ce jour férié ?',
        html: 'Le jour férié <strong>' + name + '</strong> sera définitivement supprimé.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e03a3a',
        cancelButtonColor: '#2f6de1',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?delete_holiday=' + id;
        }
    });
}
</script>

<?php include_once("footer.php"); ?>