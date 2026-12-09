<?php
require_once("config.php");
session_start();
require_once("permission.php");
protectPage(['DE']);
require_once("session_check.php");
$stuObj   = new student();
$yearObj  = new schoolyear();
$classObj = new classes();

$student_id = $_GET['id'] ?? 0;
if (!$student_id) die("Élève non trouvé");

$student    = $stuObj->fetchOneById($student_id);
$activeYear = $yearObj->getActiveYear();
$classes    = $classObj->fetchClassesByYear($activeYear['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_class'])) {
    $new_class_id = $_POST['class_id'] ?? '';
    if (!$new_class_id) die("Veuillez choisir une classe !");
    $stuObj->changeClass($student_id, $new_class_id);
    header("Location: student?msg=Classe changée avec succès !");
    exit();
}

include_once("head.php");
include_once("nav.php");
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef;
    --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:28px;
    flex-wrap:wrap; gap:12px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }

.btn-back {
    display:inline-flex; align-items:center; gap:7px;
    padding:9px 16px; border-radius:7px; font-size:13px; font-weight:600;
    background:#f0f1f5; color:#444; border:1px solid var(--border);
    text-decoration:none; transition:.15s;
}
.btn-back:hover { background:#e5e7ef; }

.cc-wrap { max-width:560px; margin:0 auto; padding:0 16px 40px; }

.profile-strip {
    display:flex; align-items:center; gap:16px;
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); padding:18px 24px;
    margin-bottom:20px; flex-wrap:wrap;
}
.profile-strip img {
    width:60px; height:60px; border-radius:50%;
    object-fit:cover; border:2px solid var(--border);
}
.profile-strip-name { font-size:17px; font-weight:800; color:var(--navy); margin:0 0 3px; }
.profile-strip-mat  { font-size:13px; color:var(--muted); }

.transition-row {
    display:flex; align-items:center; gap:16px;
    margin:24px 0;
}
.transition-box {
    flex:1; text-align:center;
    border:1.5px solid var(--border); border-radius:10px;
    padding:16px 14px;
}
.transition-box.current { background:#f5f7fb; }
.transition-box.new { background:#f4fdf9; border-color:#9adec0; }
.transition-label {
    font-size:10px; font-weight:800; text-transform:uppercase;
    letter-spacing:.6px; color:var(--muted); margin-bottom:8px;
}
.transition-value { font-size:15px; font-weight:800; color:var(--navy); }
.transition-arrow { font-size:20px; color:var(--accent); flex-shrink:0; }

.form-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.06);
}
.form-card-head {
    padding:16px 24px; border-bottom:1px solid var(--border);
    font-size:12px; font-weight:800; text-transform:uppercase;
    letter-spacing:.6px; color:var(--navy);
}
.form-card-body { padding:24px; }

.field-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); display:block; margin-bottom:6px; }
.field-control {
    width:100%; padding:10px 13px; border:1.5px solid var(--border);
    border-radius:7px; font-size:14px; color:var(--text); background:#fff;
    outline:none; transition:border-color .15s, box-shadow .15s; box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.14); }
.field-control:disabled { background:#f5f7fb; color:var(--muted); cursor:not-allowed; }
select.field-control {
    appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7694' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 12px center; padding-right:34px;
}

.btn-submit {
    width:100%; padding:12px; background:var(--accent); color:#fff;
    border:none; border-radius:8px; font-size:14px; font-weight:700;
    cursor:pointer; display:flex; align-items:center;
    justify-content:center; gap:8px; transition:opacity .15s; margin-top:20px;
}
.btn-submit:hover { opacity:.88; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-exchange" style="color:var(--accent);margin-right:10px;"></i>Changer de classe</h1>
            <span>Transférer l'élève vers une nouvelle classe</span>
        </div>
        <a class="btn-back" href="student">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="cc-wrap">

        <div class="profile-strip">
            <img src="images/student/<?= htmlspecialchars($student['image']) ?>"
                 alt="<?= htmlspecialchars($student['matricule']) ?>">
            <div>
                <div class="profile-strip-name">
                    <?= htmlspecialchars($student['fname'].' '.$student['lname'].' '.$student['sname']) ?>
                </div>
                <div class="profile-strip-mat">Matricule : <strong><?= htmlspecialchars($student['matricule']) ?></strong></div>
            </div>
        </div>

        <div class="form-card">
            <div class="form-card-head">
                <i class="fa fa-graduation-cap" style="margin-right:6px;color:var(--accent);"></i>
                Sélectionner la nouvelle classe
            </div>
            <div class="form-card-body">

                <form id="changeClassForm" method="POST">

                    <div class="transition-row">
                        <div class="transition-box current">
                            <div class="transition-label">Classe actuelle</div>
                            <div class="transition-value">
                                <?= htmlspecialchars($student['class']) ?> <?= htmlspecialchars($student['options']) ?>
                            </div>
                        </div>
                        <i class="fa fa-long-arrow-right transition-arrow"></i>
                        <div class="transition-box new">
                            <div class="transition-label">Nouvelle classe</div>
                            <div class="transition-value" id="newClassPreview">—</div>
                        </div>
                    </div>

                    <label class="field-label">Choisir une classe</label>
                    <select name="class_id" id="classSelect" class="field-control" required>
                        <option value="">— Choisir une classe —</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>" data-label="<?= htmlspecialchars($c['class'].' - '.$c['option_nom']) ?>">
                                <?= htmlspecialchars($c['class']) ?> - <?= htmlspecialchars($c['option_nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                    <input type="hidden" name="change_class" value="1">

                    <button type="button" id="changeBtn" class="btn-submit">
                        <i class="fa fa-exchange"></i> Changer de classe
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
</div>

<script>
const classSelect = document.getElementById('classSelect');
const preview     = document.getElementById('newClassPreview');

classSelect.addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];
    preview.textContent = opt.value ? opt.getAttribute('data-label') : '—';
});

document.getElementById('changeBtn').addEventListener('click', function () {
    const form = document.getElementById('changeClassForm');
    if (!classSelect.value) {
        Swal.fire({ title:'Classe manquante', text:'Veuillez sélectionner une nouvelle classe.', icon:'warning', confirmButtonColor:'#2f6de1' });
        return;
    }
    Swal.fire({
        title:'Confirmer le changement ?',
        text:"Voulez-vous vraiment changer la classe de cet élève ?",
        icon:'warning', showCancelButton:true,
        confirmButtonText:'Oui, changer', cancelButtonText:'Annuler',
        confirmButtonColor:'#2f6de1'
    }).then(r => { if (r.isConfirmed) form.submit(); });
});
</script>

<?php include_once("footer.php"); ?>