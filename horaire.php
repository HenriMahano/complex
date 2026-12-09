<?php
session_start();
require_once("permission.php");
protectPage(['Admin', 'Prefet', 'DE']);
require_once("session_check.php");
require_once("config.php");
include_once("head.php");

$schedObj = new Schedule();
$classObj = new classes();
$yearObj = new schoolyear();
$gradeObj = new Grade();

$activeYear = $yearObj->getActiveYear();
$year_id = $activeYear['id'];
$allClasses = $classObj->fetchAllclasses();
$allSlots = $schedObj->getAllSlots();
$allTeachers = $schedObj->getAllTeachers();
$DAYS = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

$selected_class = isset($_GET['class_id']) ? (int) $_GET['class_id'] : 0;
$courses = $selected_class ? $gradeObj->getCoursesByClass($selected_class) : [];
$grid = $selected_class ? $schedObj->getScheduleByClass($selected_class, $year_id) : [];

// Couleurs par matière (cycle)
$colors = [
    '#4e73df',
    '#1cc88a',
    '#36b9cc',
    '#f6c23e',
    '#e74a3b',
    '#7b61ff',
    '#fd7e14',
    '#20c997',
    '#e91e8c',
    '#00bcd4'
];
$course_color = [];
foreach ($courses as $i => $c) {
    $course_color[$c['id']] = $colors[$i % count($colors)];
}

include_once("nav.php");
include_once("alerts.php");
?>
<style>
    .schedule-table {
        border-collapse: collapse;
        width: 100%;
        font-size: 12px;
    }

    .schedule-table th,
    .schedule-table td {
        border: 1px solid #dee2e6;
        padding: 6px 8px;
        vertical-align: middle;
        text-align: center;
        min-width: 110px;
    }

    .schedule-table th {
        background: #1a1a2e;
        color: #fff;
        font-size: 11px;
    }

    .schedule-table .slot-label {
        background: #f8f9fa;
        font-weight: 600;
        min-width: 80px;
        font-size: 11px;
    }

    .cell-course {
        border-radius: 6px;
        padding: 5px 6px;
        color: #fff;
        font-weight: 600;
        font-size: 11px;
        cursor: pointer;
        position: relative;
        line-height: 1.3;
    }

    .cell-course:hover {
        opacity: .85;
    }

    .cell-course .delete-btn {
        position: absolute;
        top: 2px;
        right: 3px;
        font-size: 10px;
        cursor: pointer;
        display: none;
    }

    .cell-course:hover .delete-btn {
        display: inline;
    }

    .cell-empty {
        color: #ccc;
        font-size: 10px;
        cursor: pointer;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cell-empty:hover {
        background: #f0f4ff;
    }

    .cell-break {
        background: #fff3cd;
        color: #856404;
        font-style: italic;
        font-size: 10px;
    }

    .legend-dot {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 3px;
        margin-right: 5px;
    }
</style>

<div class="midde_cont">
    <div class="container-fluid" style="padding:20px;">

        <div class="row column_title">
            <div class="col-md-12">
                <div class="page_title">
                    <h2><i class="fa fa-calendar"></i> Grille Horaire</h2>
                </div>
            </div>
        </div>

        <!-- Sélection classe -->
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <form method="GET" class="form-inline">
                            <div class="form-group mr-3">
                                <label class="mr-2 font-weight-bold">Classe :</label>
                                <select name="class_id" class="form-control" onchange="this.form.submit()">
                                    <option value="">-- Choisir --</option>
                                    <?php foreach ($allClasses as $cl): ?>
                                        <option value="<?= $cl['id'] ?>" <?= $selected_class == $cl['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cl['class'] . ' - ' . $cl['option_nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php if ($selected_class): ?>
                                <a href="horaire_pdf.php?class_id=<?= $selected_class ?>" target="_blank"
                                    class="btn btn-danger mr-2" style="border-radius:0;">
                                    <i class="fa fa-file-pdf"></i> Export PDF
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($selected_class): ?>

            <!-- Légende matières -->
            <?php if (!empty($courses)): ?>
                <div class="white_shd full margin_bottom_30" style="padding:14px 20px;">
                    <strong style="font-size:12px;">Matières :</strong>
                    <?php foreach ($courses as $c): ?>
                        <span style="margin-right:10px;font-size:12px;">
                            <span class="legend-dot" style="background:<?= $course_color[$c['id']] ?>;"></span>
                            <?= htmlspecialchars($c['name']) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Grille horaire -->
            <div class="white_shd full margin_bottom_30" style="padding:16px;">
                <div class="table-responsive">
                    <table class="schedule-table" id="scheduleGrid">
                        <thead>
                            <tr>
                                <th style="min-width:90px;">Créneau</th>
                                <?php foreach ($DAYS as $day): ?>
                                    <th><?= $day ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allSlots as $slot):
                                $isBreak = (strpos(strtolower($slot['label'] ?? ''), 'récré') !== false
                                    || strpos(strtolower($slot['label'] ?? ''), 'pause') !== false
                                    || strpos(strtolower($slot['label'] ?? ''), 'déjeuner') !== false);
                                ?>
                                <tr>
                                    <td class="slot-label">
                                        <div><?= htmlspecialchars($slot['label'] ?? '') ?></div>
                                        <small style="color:#aaa;">
                                            <?= substr($slot['start_time'], 0, 5) ?>–<?= substr($slot['end_time'], 0, 5) ?>
                                        </small>
                                    </td>
                                    <?php foreach ($DAYS as $day):
                                        $cell = $grid[$day][$slot['id']] ?? null;
                                        ?>
                                        <td>
                                            <?php if ($isBreak): ?>
                                                <div class="cell-break"><?= htmlspecialchars($slot['label']) ?></div>
                                            <?php elseif ($cell): ?>
                                                <div class="cell-course"
                                                    style="background:<?= $course_color[$cell['course_code']] ?? '#666' ?>;"
                                                    title="<?= htmlspecialchars($cell['teacher_name']) ?><?= $cell['salle'] ? ' — ' . $cell['salle'] : '' ?>"
                                                    onclick="openEdit('<?= $day ?>',<?= $slot['id'] ?>,<?= $selected_class ?>)">
                                                    <div style="font-size:15px;"><?= htmlspecialchars($cell['course_name']) ?></div>
                                                    <div style="font-size:10px;opacity:.9;">
                                                        <?= htmlspecialchars($cell['teacher_short']) ?></div>
                                                    <?php if ($cell['salle']): ?>
                                                        <div style="font-size:9px;opacity:.8;"><?= htmlspecialchars($cell['salle']) ?></div>
                                                    <?php endif; ?>
                                                    <span class="delete-btn"
                                                        onclick="event.stopPropagation();deleteSlot('<?= $day ?>',<?= $slot['id'] ?>,<?= $selected_class ?>)">✕</span>
                                                </div>
                                            <?php else: ?>
                                                <div class="cell-empty"
                                                    onclick="openEdit('<?= $day ?>',<?= $slot['id'] ?>,<?= $selected_class ?>)">
                                                    <i class="fa fa-plus" style="color:#ddd;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php else: ?>
            <div class="alert alert-info">Sélectionnez une classe pour voir et modifier son horaire.</div>
        <?php endif; ?>

        <!-- Gestion créneaux & enseignants -->
        <div class="row">
            <div class="col-md-6">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <h4 style="font-size:14px;font-weight:700;">
                            <i class="fa fa-clock-o"></i> Créneaux horaires
                        </h4>
                        <button class="btn btn-primary btn-sm" style="float:right;border-radius:0;" data-toggle="modal"
                            data-target="#addSlotModal">
                            <i class="fa fa-plus"></i> Ajouter
                        </button>
                    </div>
                    <table class="table table-sm table-bordered" style="font-size:12px;">
                        <thead>
                            <tr style="background:#1a1a2e;color:#fff;">
                                <th>#</th>
                                <th>Début</th>
                                <th>Fin</th>
                                <th>Label</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allSlots as $sl): ?>
                                <tr>
                                    <td><?= $sl['ordre'] ?></td>
                                    <td><?= substr($sl['start_time'], 0, 5) ?></td>
                                    <td><?= substr($sl['end_time'], 0, 5) ?></td>
                                    <td><?= htmlspecialchars($sl['label'] ?? '') ?></td>
                                    <td>
                                        <a href="horaire_process.php?req=del_slot&id=<?= $sl['id'] ?>"
                                            class="btn btn-danger btn-xs" style="border-radius:0;"
                                            onclick="return confirm('Supprimer ce créneau ?')">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <h4 style="font-size:14px;font-weight:700;">
                            <i class="fa fa-user"></i> Enseignants
                        </h4>
                        <button class="btn btn-primary btn-sm" style="float:right;border-radius:0;" data-toggle="modal"
                            data-target="#addTeacherModal">
                            <i class="fa fa-plus"></i> Ajouter
                        </button>
                    </div>
                    <table class="table table-sm table-bordered" style="font-size:12px;">
                        <thead>
                            <tr style="background:#1a1a2e;color:#fff;">
                                <th>Nom</th>
                                <th>Initiales</th>
                                <th>Tel</th>
                                <th>H/sem</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $workload = $schedObj->getTeacherWorkload($year_id);

                            // Construire un tableau indexé par le nom de l'enseignant
                            $wmap = [];

                            foreach ($workload as $w) {
                                $wmap[$w['name']] = [
                                    'heures' => (int) $w['heures'],
                                    'minutes' => (int) $w['minutes']
                                ];
                            }

                            foreach ($allTeachers as $t):

                                $h = $wmap[$t['name']]['heures'] ?? 0;
                                $m = $wmap[$t['name']]['minutes'] ?? 0;

                                $charge = $h . 'h' . str_pad($m, 2, '0', STR_PAD_LEFT);
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($t['name']) ?></td>
                                    <td>
                                        <span class="badge badge-primary">
                                            <?= htmlspecialchars($t['short']) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($t['phone'] ?? '') ?></td>
                                    <td>
                                        <span style="font-weight:700;color:#090788;">
                                            <?= htmlspecialchars($charge) ?>'
                                        </span>
                                    </td>
                                    <td>
                                        <a href="horaire_process.php?req=del_teacher&id=<?= $t['id'] ?>"
                                            class="btn btn-danger btn-xs" style="border-radius:0;"
                                            onclick="return confirm('Supprimer ?')">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- MODAL : Ajouter/modifier un créneau dans la grille    -->
<!-- ═══════════════════════════════════════════════════════ -->
<div class="modal fade" id="editSlotModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-dark">
                    <i class="fa fa-edit"></i> Assigner un cours
                </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form action="horaire_process.php" method="POST" id="slotForm">
                    <input type="hidden" name="req" value="save_slot">
                    <input type="hidden" name="class_id" value="<?= $selected_class ?>">
                    <input type="hidden" name="year_id" value="<?= $year_id ?>">
                    <input type="hidden" name="day" id="inp_day">
                    <input type="hidden" name="slot_id" id="inp_slot">

                    <div class="form-group">
                        <label><strong>Jour / Créneau</strong></label>
                        <div id="slot_info"
                            style="font-weight:600;color:#090788;padding:6px;background:#f0f4ff;border-radius:6px;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Matière</label>
                        <select name="course_id" class="form-control" required>
                            <option value="">-- Choisir --</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Enseignant</label>
                        <select name="teacher_id" class="form-control" required>
                            <option value="">-- Choisir --</option>
                            <?php foreach ($allTeachers as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success btn-block" style="border-radius:0;">
                        <i class="fa fa-save"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL : Ajouter créneau horaire -->
<div class="modal fade" id="addSlotModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-dark">Ajouter un Créneau</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form action="horaire_process.php" method="POST">
                    <input type="hidden" name="req" value="add_slot">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Heure début</label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Heure fin</label>
                            <input type="time" name="end_time" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Label</label>
                        <input type="text" name="label" class="form-control" placeholder="ex: 3ème heure">
                    </div>
                    <div class="form-group">
                        <label>Ordre</label>
                        <input type="number" name="ordre" class="form-control" value="<?= count($allSlots) + 1 ?>">
                    </div>
                    <button type="submit" class="btn btn-success" style="border-radius:0;">
                        <i class="fa fa-plus"></i> Ajouter
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- MODAL : Ajouter enseignant -->
<!-- ═══════════════════════════════════════════════════════ -->
<div class="modal fade" id="addTeacherModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title text-dark">
                    <i class="fa fa-user"></i> Ajouter un Enseignant
                </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">

                <form action="horaire_process.php" method="POST">

                    <input type="hidden" name="req" value="add_teacher">

                    <!-- Choix utilisateur -->
                    <div class="form-group">
                        <label>
                            <strong>Lier à un compte utilisateur</strong>
                        </label>

                        <select name="user_id" id="teacherUser" class="form-control" required>

                            <option value="">-- Sélectionner un utilisateur --</option>

                            <?php
                            $pdo_u = new PDO(
                                DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME,
                                DB_USER,
                                DB_PWD
                            );

                            $users = $pdo_u->query("
                                SELECT
                                    u.id,
                                    u.user_sname,
                                    u.user_lname,
                                    u.fonction,
                                    u.phone
                                FROM user_tb u
                                WHERE u.active = 1
                                AND NOT EXISTS (
                                        SELECT 1
                                        FROM teacher_tb t
                                        WHERE t.user_id = u.id
                                )
                                ORDER BY u.user_sname,u.user_lname
                            ")->fetchAll(PDO::FETCH_ASSOC);
                            if (empty($users)): ?>

                                <div class="alert alert-warning mb-3">
                                    Tous les utilisateurs ont déjà été enregistrés comme enseignants.
                                </div>

                            <?php else:
                            endif;

                            foreach ($users as $u):

                                $initiales =
                                    strtoupper(substr($u['user_sname'], 0, 1)) . '. ' .
                                    strtoupper(substr($u['user_lname'], 0, 10));
                                ?>

                                <option value="<?= $u['id'] ?>"
                                    data-sname="<?= htmlspecialchars($u['user_sname'], ENT_QUOTES) ?>"
                                    data-lname="<?= htmlspecialchars($u['user_lname'], ENT_QUOTES) ?>"
                                    data-phone="<?= htmlspecialchars($u['phone'] ?? '', ENT_QUOTES) ?>"
                                    data-short="<?= $initiales ?>">
                                    <?= htmlspecialchars(
                                        $u['user_sname'] . ' ' .
                                        $u['user_lname'] . ' (' .
                                        $u['fonction'] . ')'
                                    ) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <!-- Nom -->
                    <div class="form-group">
                        <label>Nom affiché</label>

                        <input type="text" id="teacherName" name="name" class="form-control" required
                            placeholder="Prof. Jean KALABA ">
                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Initiales</label>

                            <input type="text" id="teacherShort" name="short" class="form-control" maxlength="5"
                                placeholder="JK">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Téléphone</label>

                            <input type="text" id="teacherPhone" name="phone" class="form-control"
                                placeholder="+243...">
                        </div>

                    </div>

                    <button type="submit" class="btn btn-success btn-block" style="border-radius:0;">

                        <i class="fa fa-save"></i>
                        Ajouter l'enseignant

                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const userSelect = document.getElementById("teacherUser");

        if (!userSelect) return;

        userSelect.addEventListener("change", function () {

            if (this.selectedIndex <= 0) {
                document.getElementById("teacherName").value = "";
                document.getElementById("teacherShort").value = "";
                document.getElementById("teacherPhone").value = "";
                return;
            }

            const opt = this.options[this.selectedIndex];

            const sname = opt.dataset.sname || "";
            const lname = opt.dataset.lname || "";
            const phone = opt.dataset.phone || "";
            const initials = opt.dataset.short || "";

            // Nom affiché
            document.getElementById("teacherName").value =
                "Prof. " + sname + " " + lname.toUpperCase();

            // Initiales
            document.getElementById("teacherShort").value = initials;

            // Téléphone
            document.getElementById("teacherPhone").value = phone;

        });

    });
</script>

<script>
    const SLOTS_INFO = <?= json_encode(array_column($allSlots, null, 'id')) ?>;

    function openEdit(day, slotId, classId) {
        document.getElementById('inp_day').value = day;
        document.getElementById('inp_slot').value = slotId;
        const s = SLOTS_INFO[slotId];
        document.getElementById('slot_info').textContent =
            day + ' — ' + (s ? s.label + ' (' + s.start_time.substr(0, 5) + '–' + s.end_time.substr(0, 5) + ')' : '');
        $('#editSlotModal').modal('show');
    }

    function deleteSlot(day, slotId, classId) {
        if (!confirm('Supprimer ce cours de l\'horaire ?')) return;
        const form = document.createElement('form');
        form.method = 'POST'; form.action = 'horaire_process.php';
        [['req', 'del_schedule'], ['day', day], ['slot_id', slotId],
        ['class_id', classId], ['year_id', '<?= $year_id ?>']].forEach(([n, v]) => {
            const i = document.createElement('input');
            i.type = 'hidden'; i.name = n; i.value = v;
            form.appendChild(i);
        });
        document.body.appendChild(form);
        form.submit();
    }
</script>

<?php include_once("footer.php"); ?>