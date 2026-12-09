<?php
session_start();
require_once("permission.php");
protectPage(['DE', 'DD']);
require_once("session_check.php");
require_once("config.php");

$data = new student();
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("ID invalide");
$data->setId($id);

if (isset($_POST['edit'])) {
    $data->setfname($_POST['fname'] ?? '');
    $data->setlname($_POST['lname'] ?? '');
    $data->setsname($_POST['sname'] ?? '');
    $data->setsex($_POST['sex'] ?? '');
    $data->setpob($_POST['pob'] ?? '');
    $data->setdob($_POST['dob'] ?? '');
    $data->setphone($_POST['phone'] ?? '');
    $data->setfather($_POST['father'] ?? '');
    $data->setfatherprofession($_POST['fatherprofession'] ?? '');
    $data->setmother($_POST['mother'] ?? '');
    $data->setmotherprofession($_POST['motherprofession'] ?? '');
    $data->setaddress($_POST['address'] ?? '');
    $data->setprovschool($_POST['provschool'] ?? '');
    $result = $data->update();
    if ($result === true) header("Location: student.php?msg=Information mise à jour avec succès !");
    else header("Location: student.php?error=" . urlencode($result));
    exit();
}

$student = $data->fetchOneById($id);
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
    padding:22px 32px 18px;
    background:var(--card); border-bottom:1px solid var(--border);
    margin-bottom:28px; gap:12px; flex-wrap:wrap;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }

.btn-back {
    display:inline-flex; align-items:center; gap:7px;
    padding:9px 16px; border-radius:7px;
    font-size:13px; font-weight:600;
    background:#f0f1f5; color:#444;
    border:1px solid var(--border); text-decoration:none;
    transition:.15s;
}
.btn-back:hover { background:#e5e7ef; }

/* Profile strip */
.profile-strip {
    display:flex; align-items:center; gap:16px;
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); padding:18px 24px;
    margin:0 16px 24px; flex-wrap:wrap;
}
.profile-strip img {
    width:60px; height:60px; border-radius:50%;
    object-fit:cover; border:2px solid var(--border);
}
.profile-strip-name { font-size:17px; font-weight:800; color:var(--navy); margin:0 0 3px; }
.profile-strip-mat  { font-size:13px; color:var(--muted); }
.badge-class {
    display:inline-block; background:#eef4ff; color:var(--accent);
    border:1px solid #c5d5f8; border-radius:20px;
    padding:2px 12px; font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:.4px; margin-top:4px;
}

/* Form card */
.form-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.06);
    margin:0 16px 32px;
}
.form-card-section {
    padding:18px 24px 4px;
    border-bottom:1px solid var(--border);
}
.form-card-section:last-of-type { border-bottom:none; }
.section-title {
    font-size:11px; font-weight:800;
    text-transform:uppercase; letter-spacing:.7px;
    color:var(--muted); margin:0 0 18px;
    display:flex; align-items:center; gap:8px;
}
.section-title i { color:var(--accent); font-size:13px; }

.field-group { margin-bottom:18px; }
.field-label {
    font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:.5px;
    color:var(--muted); display:block; margin-bottom:5px;
}
.field-control {
    width:100%; padding:10px 13px;
    border:1.5px solid var(--border); border-radius:7px;
    font-size:14px; color:var(--text); background:#fff;
    outline:none; transition:border-color .15s, box-shadow .15s;
    box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.14); }
.field-control:disabled { background:#f5f7fb; color:var(--muted); cursor:not-allowed; }
select.field-control {
    appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7694' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 12px center; padding-right:34px;
}

.form-footer {
    padding:20px 24px;
    border-top:1px solid var(--border);
    background:var(--surface);
    display:flex; justify-content:flex-end;
}
.btn-save {
    display:inline-flex; align-items:center; gap:8px;
    padding:11px 28px; border-radius:8px;
    background:var(--green); color:#fff;
    font-size:14px; font-weight:700;
    border:none; cursor:pointer; transition:opacity .15s;
}
.btn-save:hover { opacity:.88; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-pencil" style="color:var(--accent);margin-right:10px;"></i>Modifier l'élève</h1>
            <span>Mise à jour des informations personnelles</span>
        </div>
        <a class="btn-back" href="student">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>

    <!-- Profile strip -->
    <div class="profile-strip">
        <img src="images/student/<?= htmlspecialchars($student['image']) ?>"
             alt="<?= htmlspecialchars($student['matricule']) ?>">
        <div>
            <div class="profile-strip-name">
                <?= htmlspecialchars($student['fname'].' '.$student['lname'].' '.$student['sname']) ?>
            </div>
            <div class="profile-strip-mat">Matricule : <strong><?= htmlspecialchars($student['matricule']) ?></strong></div>
            <span class="badge-class"><?= htmlspecialchars($student['class']) ?> — <?= htmlspecialchars($student['options']) ?></span>
        </div>
    </div>

    <div class="form-card">
        <form method="POST">

            <!-- Identité -->
            <div class="form-card-section">
                <div class="section-title"><i class="fa fa-user"></i> Identité</div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="field-group">
                            <label class="field-label">Nom *</label>
                            <input type="text" name="fname" class="field-control"
                                   value="<?= htmlspecialchars($student['fname']) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="field-group">
                            <label class="field-label">Post-nom *</label>
                            <input type="text" name="lname" class="field-control"
                                   value="<?= htmlspecialchars($student['lname']) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="field-group">
                            <label class="field-label">Prénom</label>
                            <input type="text" name="sname" class="field-control"
                                   value="<?= htmlspecialchars($student['sname']) ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="field-group">
                            <label class="field-label">Sexe *</label>
                            <select name="sex" class="field-control" required>
                                <option value="M" <?= $student['sex']=='M'?'selected':'' ?>>Masculin</option>
                                <option value="F" <?= $student['sex']=='F'?'selected':'' ?>>Féminin</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="field-group">
                            <label class="field-label">Lieu de naissance</label>
                            <input type="text" name="pob" class="field-control"
                                   value="<?= htmlspecialchars($student['pob']) ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="field-group">
                            <label class="field-label">Date de naissance *</label>
                            <input type="date" name="dob" id="idate" class="field-control"
                                   value="<?= $student['dob'] ?>" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="field-group">
                            <label class="field-label">Classe</label>
                            <input type="text" class="field-control" disabled
                                   value="<?= htmlspecialchars($student['class'].' '.$student['options']) ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact & adresse -->
            <div class="form-card-section">
                <div class="section-title"><i class="fa fa-map-marker"></i> Contact & Adresse</div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="field-group">
                            <label class="field-label">Téléphone responsable</label>
                            <input type="text" name="phone" class="field-control"
                                   value="<?= htmlspecialchars($student['phone']) ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="field-group">
                            <label class="field-label">Adresse</label>
                            <input type="text" name="address" class="field-control"
                                   value="<?= htmlspecialchars($student['address']) ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="field-group">
                            <label class="field-label">École de provenance</label>
                            <input type="text" name="provschool" class="field-control"
                                   value="<?= htmlspecialchars($student['provschool']) ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Parents -->
            <div class="form-card-section">
                <div class="section-title"><i class="fa fa-users"></i> Informations parentales</div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">Nom du père</label>
                            <input type="text" name="father" class="field-control"
                                   value="<?= htmlspecialchars($student['father']) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">Profession du père</label>
                            <input type="text" name="fatherprofession" class="field-control"
                                   value="<?= htmlspecialchars($student['fatherprofession']) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">Nom de la mère</label>
                            <input type="text" name="mother" class="field-control"
                                   value="<?= htmlspecialchars($student['mother']) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">Profession de la mère</label>
                            <input type="text" name="motherprofession" class="field-control"
                                   value="<?= htmlspecialchars($student['motherprofession']) ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" name="edit" class="btn-save">
                    <i class="fa fa-check"></i> Enregistrer les modifications
                </button>
            </div>

        </form>
    </div>

</div>
</div>

<script>
flatpickr("#idate", { dateFormat: "d/m/Y", maxDate: "today" });
</script>
<?php include_once("footer.php"); ?>