<?php
session_start();
require_once("permission.php");
protectPage(['Prefet','DE']);
require_once("session_check.php");
require_once("config.php");
$data = new schoolyear();
$id   = $_GET['id'];
$data->setId($id);

if (isset($_POST['edit'])) {
    $data->setid($_POST['id']);
    $data->setstart_date($_POST['start_date']);
    $data->setend_date($_POST['end_date']);
    if ($data->checkActive($_POST['id'])) {
        header("Location: year.php?error=Impossible, Année en cours!");
        exit();
    } else {
        echo $data->update();
        header("Location: year.php?msg= Année modifiée !");
        exit();
    }
}

$record = $data->fetchOne();
$val    = $record[0];

include_once("head.php");
include_once("nav.php");
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef; --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:32px;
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

.form-wrap { max-width:480px; margin:0 auto; padding:0 16px 40px; }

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

.field-group { margin-bottom:18px; }
.field-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); display:block; margin-bottom:6px; }
.field-control {
    width:100%; padding:10px 13px; border:1.5px solid var(--border);
    border-radius:7px; font-size:14px; color:var(--text); background:#fff;
    outline:none; transition:border-color .15s, box-shadow .15s; box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.14); }
.field-control:disabled { background:#f5f7fb; color:var(--muted); cursor:not-allowed; font-weight:700; }

.btn-submit {
    width:100%; padding:12px; background:var(--accent); color:#fff;
    border:none; border-radius:8px; font-size:14px; font-weight:700;
    cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px;
    transition:opacity .15s; margin-top:8px;
}
.btn-submit:hover { opacity:.88; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-pencil" style="color:var(--accent);margin-right:10px;"></i>Modifier l'année scolaire</h1>
            <span><?= htmlspecialchars($val['year']) ?></span>
        </div>
        <a class="btn-back" href="year">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="form-wrap">
        <div class="form-card">
            <div class="form-card-head">
                <i class="fa fa-calendar" style="margin-right:6px;color:var(--accent);"></i>
                Période de l'année scolaire
            </div>
            <div class="form-card-body">
                <form action="" method="post">
                    <input type="hidden" value="<?= $val['id']; ?>" name="id">

                    <div class="field-group">
                        <label class="field-label">Année scolaire</label>
                        <input type="text" class="field-control" value="<?= htmlspecialchars($val['year']); ?>" disabled>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Date de début *</label>
                        <input type="date" name="start_date" class="field-control" value="<?= $val['start_date']; ?>" required>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Date de fin *</label>
                        <input type="date" name="end_date" class="field-control" value="<?= $val['end_date']; ?>" required>
                    </div>

                    <button type="submit" class="btn-submit" name="edit">
                        <i class="fa fa-check"></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
<?php include_once("footer.php"); ?>