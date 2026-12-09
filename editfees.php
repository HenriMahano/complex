<?php
session_start();
require_once("config.php");
require_once("permission.php");
protectPage(['Prefet']);
require_once("session_check.php");
$feesObj = new schoolfees();
$id = $_GET['id'];
$feesObj->setId($id);

if (isset($_POST['update_fees'])) {
    $id        = $_POST['id'];
    $motif_id  = $_POST['motif_id'];
    $option_id = $_POST['option_id'] ?: NULL;
    $class_id  = $_POST['class_id'] ?: NULL;
    $amount    = $_POST['amount'];
    if ($feesObj->checkfees($class_id, $option_id, $motif_id, $year_id)) {
        header("Location: fees.php?error= Ces frais existent déjà pour cette année scolaire !");
        exit();
    } else {
        $feesObj->updateFees($id, $motif_id, $option_id, $class_id, $amount);
        header("Location: fees.php?msg=Frais modifié avec succès !");
        exit();
    }
}

$motifObj  = new motifs();
$motifs    = $motifObj->fetchAllActive();
$optionObj = new option();
$options   = $optionObj->fetchAllActive();
$classObj  = new classes();
$classes   = $classObj->fetchAllClasses();

$record = $feesObj->fetchOnefees();
$vale   = $record[0];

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

.form-wrap { max-width:520px; margin:0 auto; padding:0 16px 40px; }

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
select.field-control {
    appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7694' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 12px center; padding-right:34px;
}
.field-hint { font-size:11px; color:var(--muted); margin-top:4px; }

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
            <h1><i class="fa fa-pencil" style="color:var(--accent);margin-right:10px;"></i>Modifier les frais</h1>
            <span><?= htmlspecialchars($vale['motif_name']) ?></span>
        </div>
        <a class="btn-back" href="fees">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="form-wrap">
        <div class="form-card">
            <div class="form-card-head">
                <i class="fa fa-tag" style="margin-right:6px;color:var(--accent);"></i>
                Détails des frais
            </div>
            <div class="form-card-body">
                <form action="" method="post">
                    <input type="hidden" name="id" value="<?= $vale['id']; ?>">

                    <div class="field-group">
                        <label class="field-label">Motif de paiement *</label>
                        <select name="motif_id" class="field-control" required>
                            <option value="<?= $vale['motif_id'] ?>" selected>— Actuel : <?= htmlspecialchars($vale['motif_name']) ?> —</option>
                            <?php foreach ($motifs as $m): ?>
                                <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Option</label>
                        <select name="option_id" class="field-control">
                            <option value="<?= $vale['option_id'] ?>" selected>— Actuel : <?= htmlspecialchars($vale['option_name'] ?: 'Aucune') ?> —</option>
                            <?php foreach ($options as $o): ?>
                                <option value="<?= $o['id'] ?>"><?= htmlspecialchars($o['options']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="field-hint">Si vous choisissez une option, ne sélectionnez pas de classe.</div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Classe</label>
                        <select name="class_id" class="field-control">
                            <option value="<?= $vale['class_id'] ?>" selected>— Actuel : <?= htmlspecialchars($vale['class_name'] ?: 'Aucune') ?> —</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['class'].' '.$c['option_nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="field-hint">Si vous choisissez une classe, ne sélectionnez pas d'option.</div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Montant (USD) *</label>
                        <input type="number" step="0.01" min="0.1" class="field-control" name="amount"
                               value="<?= $vale['amount']; ?>" required>
                    </div>

                    <button type="submit" name="update_fees" class="btn-submit">
                        <i class="fa fa-check"></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
<?php include_once("footer.php"); ?>