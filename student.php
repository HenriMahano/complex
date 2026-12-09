<?php
session_start();
require_once("permission.php");
protectPage(['Prefet', 'DE', 'DD']);
require_once("session_check.php");
include_once("head.php");
include_once("nav.php");
?>
<?php
require_once("config.php");
$stuObj = new student();
$students = $stuObj->fetchByYearActive();
 
$yearObj = new schoolyear();
$activeYear = $yearObj->getActiveYear();
 
$classObj = new classes();
$classes = $classObj->fetchClassesByYear($activeYear['id']);
?>
 
<style>
    /* ── Design tokens ── */
    :root {
        --navy:   #1a2744;
        --navy-light: #223060;
        --accent: #2f6de1;
        --accent-hover: #1e57c8;
        --gold:   #e8a020;
        --surface:#f5f7fb;
        --card:   #ffffff;
        --border: #dde3ef;
        --text:   #1c2333;
        --muted:  #6b7694;
        --radius: 10px;
    }
 
    .midde_cont { background: var(--surface); min-height: 100vh; }
 
    /* ── Page header ── */
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 28px 32px 20px;
        border-bottom: 1px solid var(--border);
        background: var(--card);
        margin-bottom: 28px;
    }
    .page-header-left h1 {
        font-size: 22px;
        font-weight: 700;
        color: var(--navy);
        margin: 0 0 2px;
        letter-spacing: -.3px;
    }
    .page-header-left span {
        font-size: 13px;
        color: var(--muted);
    }
 
    /* ── Card ── */
    .card-pro {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: 0 1px 6px rgba(26,39,68,.06);
    }
    .card-head {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--card);
    }
    .card-head h2 {
        font-size: 15px;
        font-weight: 700;
        color: var(--navy);
        margin: 0;
        text-transform: uppercase;
        letter-spacing: .6px;
    }
 
    /* ── Btn ── */
    .btn-pro {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: background .18s, transform .1s;
        text-decoration: none;
    }
    .btn-pro:active { transform: scale(.97); }
    .btn-primary-pro  { background: var(--accent);  color: #fff; }
    .btn-primary-pro:hover  { background: var(--accent-hover); color: #fff; }
    .btn-warning-pro  { background: #fff8ec; color: #b07000; border: 1px solid #f0c060; }
    .btn-warning-pro:hover  { background: #fff2d0; }
    .btn-edit-pro     { background: #eef3ff; color: var(--accent); border: 1px solid #c5d5f8; }
    .btn-edit-pro:hover     { background: #dde8ff; }
    .btn-grey-pro     { background: #f0f1f5; color: #444; border: 1px solid #d8dbe8; }
    .btn-grey-pro:hover     { background: #e5e7ef; }
    .btn-danger-pro   { background: #fff0f0; color: #c0392b; border: 1px solid #f5b8b8; }
    .btn-danger-pro:hover   { background: #ffe0e0; }
 
    /* ── Table ── */
    #studentTable { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    #studentTable thead tr {
        background: var(--navy);
        color: #fff;
    }
    #studentTable thead th {
        padding: 13px 14px;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap;
    }
    #studentTable tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background .12s;
    }
    #studentTable tbody tr:hover { background: #f0f4ff; }
    #studentTable tbody td {
        padding: 11px 14px;
        color: var(--text);
        vertical-align: middle;
    }
 
    .student-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--border);
    }
    .avatar-placeholder {
        width: 42px; height: 42px;
        border-radius: 50%;
        background: #e8ecf8;
        display: flex; align-items: center; justify-content: center;
        color: var(--muted); font-size: 18px;
    }
 
    .badge-sex {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-M { background: #e6f0ff; color: #1a5fd1; }
    .badge-F { background: #fce8f3; color: #b0278a; }
 
    .action-group { display: flex; gap: 5px; justify-content: center; }
 
    /* ── Wizard modal ── */
    .modal-content { border: none; border-radius: 14px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.18); }
    .modal-header-pro {
        background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
        padding: 22px 28px;
        display: flex; align-items: center; justify-content: space-between;
    }
    .modal-header-pro h4 { color: #fff; font-size: 17px; font-weight: 700; margin: 0; }
    .modal-header-pro .close { color: rgba(255,255,255,.7); font-size: 24px; background: none; border: none; line-height: 1; cursor: pointer; }
    .modal-header-pro .close:hover { color: #fff; }
    .modal-body { padding: 32px 28px; }
 
    /* Progress bar */
    .wizard-progress { margin-bottom: 32px; }
    .wizard-progress-track {
        display: flex; justify-content: space-between;
        position: relative;
    }
    .wizard-progress-track::before {
        content: '';
        position: absolute;
        top: 18px; left: 0; right: 0; height: 3px;
        background: var(--border);
        z-index: 0;
    }
    .wiz-step { flex: 1; text-align: center; position: relative; z-index: 1; }
    .wiz-circle {
        width: 36px; height: 36px; border-radius: 50%;
        background: var(--border); color: var(--muted);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 8px;
        font-weight: 700; font-size: 14px;
        border: 3px solid var(--card);
        transition: .25s;
    }
    .wiz-step.active   .wiz-circle { background: var(--accent); color: #fff; box-shadow: 0 0 0 4px rgba(47,109,225,.2); }
    .wiz-step.completed .wiz-circle { background: #1baa72; color: #fff; }
    .wiz-label { font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: .4px; }
    .wiz-step.active .wiz-label { color: var(--accent); }
    .wiz-step.completed .wiz-label { color: #1baa72; }
 
    /* Form fields */
    .form-label-pro { font-size: 12px; font-weight: 700; color: var(--navy); text-transform: uppercase; letter-spacing: .4px; margin-bottom: 5px; display: block; }
    .form-control-pro {
        width: 100%; padding: 10px 13px;
        border: 1.5px solid var(--border);
        border-radius: 7px; font-size: 14px; color: var(--text);
        background: #fff; transition: border-color .15s, box-shadow .15s;
        outline: none;
    }
    .form-control-pro:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(47,109,225,.15); }
    select.form-control-pro { -webkit-appearance: none; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7694' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; padding-right: 34px; }
 
    .field-group { margin-bottom: 18px; }
    .alert-info-pro { background: #eef4ff; border: 1px solid #c5d5f8; border-radius: 8px; padding: 14px 16px; font-size: 13px; color: var(--navy); }
 
    .modal-footer-pro { padding: 16px 28px; border-top: 1px solid var(--border); background: var(--surface); font-size: 12px; color: var(--muted); text-align: center; }
</style>
 
<div class="midde_cont">
    <div class="container-fluid px-0">
 
        <!-- Page header -->
        <div class="page-header">
            <div class="page-header-left">
                <h1><i class="fa fa-users" style="color:var(--accent);margin-right:10px;"></i>Élèves</h1>
                <span>Gestion des inscriptions — Année scolaire <?= htmlspecialchars($activeYear['year'] ?? '') ?></span>
            </div>
            <?php if (hasRoleBtn(['DD'])): ?>
                <button class="btn-pro btn-primary-pro model_bt" data-toggle="modal" data-target="#myModal" title="Inscrire un nouvel élève">
                    <i class="fa fa-user-plus"></i> Inscrire un élève
                </button>
            <?php endif; ?>
        </div>
 
        <div class="px-3 px-md-4">
            <?php include_once("alerts.php"); ?>
 
            <div class="card-pro">
                <div class="card-head">
                    <h2>Liste des élèves inscrits</h2>
                    <span style="font-size:13px;color:var(--muted);"><?= count($students) ?> élève(s)</span>
                </div>
                <div class="table-responsive">
                    <table id="studentTable" class="table">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Matricule</th>
                                <th>Nom</th>
                                <th>Post-nom</th>
                                <th>Prénom</th>
                                <th>Sexe</th>
                                <th>Naissance</th>
                                <th>Classe</th>
                                <th>N° Responsable</th>
                                <?php if (hasRoleBtn(['DE', 'DD', 'Prefet'])): ?>
                                    <th style="text-align:center;">Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $s): ?>
                                <tr>
                                    <td>
                                        <?php if ($s['image']): ?>
                                            <img src="images/student/<?= htmlspecialchars($s['image']) ?>" class="student-avatar" alt="">
                                        <?php else: ?>
                                            <div class="avatar-placeholder"><i class="fa fa-user"></i></div>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= htmlspecialchars($s['matricule']) ?></strong></td>
                                    <td><?= htmlspecialchars($s['fname']) ?></td>
                                    <td><?= htmlspecialchars($s['lname']) ?></td>
                                    <td><?= htmlspecialchars($s['sname']) ?></td>
                                    <td>
                                        <span class="badge-sex badge-<?= htmlspecialchars($s['sex']) ?>">
                                            <?= $s['sex'] === 'M' ? 'Masc.' : 'Fém.' ?>
                                        </span>
                                    </td>
                                    <td style="color:var(--muted);font-size:13px;">
                                        <?= htmlspecialchars($s['pob']) ?><br>
                                        <span style="font-size:12px;"><?= htmlspecialchars($s['dob']) ?></span>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($s['class']) ?></strong>
                                        <span style="color:var(--muted);font-size:12px;"> <?= htmlspecialchars($s['options']) ?></span>
                                    </td>
                                    <td style="font-size:13px;"><?= htmlspecialchars($s['phone']) ?></td>
 
                                    <?php if (hasRoleBtn(['DE', 'DD', 'Prefet'])): ?>
                                        <td>
                                            <div class="action-group">
                                                <a class="btn-pro btn-warning-pro" title="Voir la fiche"
                                                   href="studentview?id=<?= $s['id'] ?>">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <?php if (hasRoleBtn(['DE', 'DD'])): ?>
                                                    <a class="btn-pro btn-edit-pro" title="Modifier"
                                                       href="editstudent?id=<?= $s['id'] ?>">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if (hasRoleBtn(['DE'])): ?>
                                                    <a class="btn-pro btn-grey-pro" title="Changer de classe"
                                                       href="student_change_class?id=<?= $s['id'] ?>">
                                                        <i class="fa fa-exchange"></i>
                                                    </a>
                                                    <button class="btn-pro btn-danger-pro" title="Renvoyer l'élève"
                                                        onclick="confirmerSuppression(<?= $s['id'] ?>, '<?= htmlspecialchars($s['fname'], ENT_QUOTES) ?>','<?= htmlspecialchars($s['lname'], ENT_QUOTES) ?>')">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div><!-- /container -->
</div>
 
<!-- ══════════════════════════════════════════
     MODAL — Inscription multi-étapes
══════════════════════════════════════════ -->
<div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
 
            <div class="modal-header-pro">
                <h4><i class="fa fa-user-plus" style="margin-right:8px;"></i>Inscription d'un élève</h4>
                <button class="close" data-dismiss="modal" aria-label="Fermer">&times;</button>
            </div>
 
            <div class="modal-body">
 
                <!-- Progress wizard -->
                <div class="wizard-progress">
                    <div class="wizard-progress-track">
                        <div class="wiz-step active" data-step="0">
                            <div class="wiz-circle">1</div>
                            <div class="wiz-label">Identité</div>
                        </div>
                        <div class="wiz-step" data-step="1">
                            <div class="wiz-circle">2</div>
                            <div class="wiz-label">Infos Parentales</div>
                        </div>
                        <div class="wiz-step" data-step="2">
                            <div class="wiz-circle">3</div>
                            <div class="wiz-label">Classe & Adresses</div>
                        </div>
                        <div class="wiz-step" data-step="3">
                            <div class="wiz-circle">4</div>
                            <div class="wiz-label">Validation</div>
                        </div>
                    </div>
                    <div style="height:4px;background:var(--border);border-radius:2px;margin-top:24px;">
                        <div id="wizBar" style="height:100%;background:var(--accent);border-radius:2px;transition:width .3s;width:25%;"></div>
                    </div>
                </div>
 
                <form action="studentprocess.php" method="POST" enctype="multipart/form-data" id="multiStepForm">
 
                    <!-- Étape 1 — Identité -->
                    <div class="step" id="step-0">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="field-group">
                                    <label class="form-label-pro">Nom *</label>
                                    <input type="text" name="fname" class="form-control-pro" required placeholder="Nom de famille">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="field-group">
                                    <label class="form-label-pro">Post-nom *</label>
                                    <input type="text" name="lname" class="form-control-pro" required placeholder="Post-nom">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="field-group">
                                    <label class="form-label-pro">Prénom</label>
                                    <input type="text" name="sname" class="form-control-pro" placeholder="Prénom">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="field-group">
                                    <label class="form-label-pro">Sexe *</label>
                                    <select name="sex" class="form-control-pro" required>
                                        <option value="">Sélectionner</option>
                                        <option value="M">Masculin</option>
                                        <option value="F">Féminin</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="field-group">
                                    <label class="form-label-pro">Lieu de naissance *</label>
                                    <input type="text" name="pob" class="form-control-pro" required placeholder="Ville / Territoire">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="field-group">
                                    <label class="form-label-pro">Date de naissance *</label>
                                    <input type="date" id="idate" name="dob" class="form-control-pro" required>
                                </div>
                            </div>
                        </div>
                           
                    </div>
 
                    <!-- Étape 2 — Naissance -->
                    <div class="step d-none" id="step-1">
                        <div class="row">
                           <div class="col-md-6">
                                <label>Nom du père*</label>
                                <input type="text" name="father" placeholder="Nom du père" class="form-control-pro">
                            </div>
                            <div class="col-md-6">
                                <label>Profession du père*</label>
                                <input type="text" name="fatherprofession" placeholder="Profession du père" class="form-control-pro">
                            </div>
                            <div class="col-md-6">
                                <label>Nom de la mère*</label>
                                <input type="text" name="mother" placeholder="Nom de la mère" class="form-control-pro">
                            </div>
                            <div class="col-md-6">
                                <label>Profession de la mère*</label>
                                <input type="text" name="motherprofession" placeholder="Profession de la mère" class="form-control-pro">
                            </div>
                        </div>
                    </div>
                    
 
                    <!-- Étape 3 — Classe & Responsable -->
                    <div class="step d-none" id="step-2">
                        <div class="row">
                            <div class="col-md-6">
                            <div class="field-group">
                                <label class="form-label-pro">Classe *</label>
                                <select name="class_id" class="form-control-pro" required>
                                    <option value="">Choisir une classe</option>
                                    <?php foreach ($classes as $c): ?>
                                        <option value="<?= $c['id'] ?>">
                                            <?= htmlspecialchars($c['class']) ?> — <?= htmlspecialchars($c['option_nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="form-label-pro">Téléphone du responsable</label>
                                <input type="text" name="phone" class="form-control-pro" placeholder="+243 XXX XXX XXX">
                            </div>
                        </div>
                        <div class="col-md-6">
                                <label>Adresse*</label>
                                <input type="text" name="address" placeholder="Ex: Goma, Q.Murara, Av de la plaine 25" class="form-control-pro" required>
                        </div>
                        <div class="col-md-6">
                                <label>Ecole de provenance*</label>
                                <input type="text" name="provschool" placeholder="Ecole de provenance" class="form-control-pro" required>
                        </div>
                        </div>
                    </div>
                        
                    
 
                    <!-- Étape 4 — Validation & Photo -->
                    <div class="step d-none" id="step-3">
                        <div class="field-group">
                            <label class="form-label-pro">Photo de l'élève <span style="font-weight:500;color:var(--muted);text-transform:none;">(facultative)</span></label>
                            <input type="file" name="image" class="form-control-pro" accept="image/*">
                        </div>
                        <div class="alert-info-pro">
                            <i class="fa fa-info-circle" style="margin-right:6px;color:var(--accent);"></i>
                            Vérifiez toutes les informations avant de confirmer l'inscription. Cette action est définitive.
                        </div>
                    </div>
 
                    <!-- Navigation -->
                    <div style="display:flex;justify-content:space-between;margin-top:32px;padding-top:20px;border-top:1px solid var(--border);">
                        <button type="button" id="prevBtn" class="btn-pro btn-grey-pro" style="display:none;">
                            <i class="fa fa-arrow-left"></i> Précédent
                        </button>
                        <div></div>
                        <button type="button" id="nextBtn" class="btn-pro btn-primary-pro">
                            Suivant <i class="fa fa-arrow-right"></i>
                        </button>
                        <button type="submit" name="submit" id="submitBtn" class="btn-pro btn-primary-pro" style="display:none;background:#1baa72;">
                            <i class="fa fa-check"></i> Confirmer l'inscription
                        </button>
                    </div>
 
                </form>
            </div>
 
            <div class="modal-footer-pro">
                Institut de Goma / COMPLEX
            </div>
 
        </div>
    </div>
</div>
 
<script>
    $(document).ready(function () {
        $('#studentTable').DataTable({
            order: [[1, "desc"]],
            columnDefs: [{ orderable: false, targets: [0, 9] }],
            paging: true, searching: true, info: true, pageLength: 50,
            language: {
                search: "Rechercher :",
                lengthMenu: "Afficher _MENU_ élèves",
                info: "_START_ à _END_ sur _TOTAL_ élèves",
                paginate: { next: "Suivant", previous: "Précédent" }
            }
        });
        $("[data-toggle=tooltip]").tooltip();
    });
 
    /* ─ Wizard ─ */
    let currentStep = 0;
    const totalSteps = 4;
    const nextBtn   = document.getElementById("nextBtn");
    const prevBtn   = document.getElementById("prevBtn");
    const submitBtn = document.getElementById("submitBtn");
    const wizBar    = document.getElementById("wizBar");
 
    function showStep(step) {
        document.querySelectorAll('.step').forEach((el, i) => {
            el.classList.toggle('d-none', i !== step);
        });
        document.querySelectorAll('.wiz-step').forEach((el, i) => {
            el.classList.remove('active', 'completed');
            if (i < step)  el.classList.add('completed');
            if (i === step) el.classList.add('active');
        });
        prevBtn.style.display  = step === 0              ? 'none' : 'inline-flex';
        nextBtn.style.display  = step === totalSteps - 1 ? 'none' : 'inline-flex';
        submitBtn.style.display= step === totalSteps - 1 ? 'inline-flex' : 'none';
        wizBar.style.width     = ((step + 1) / totalSteps * 100) + '%';
    }
 
    const wizForm = document.getElementById("multiStepForm");
 
    // Valide uniquement les champs de l'étape affichée
    function validateStep(step) {
        const fields = document.querySelectorAll('#step-' + step + ' input, #step-' + step + ' select, #step-' + step + ' textarea');
        for (const f of fields) {
            if (!f.checkValidity()) { f.reportValidity(); return false; }
        }
        return true;
    }
 
    function goNext() {
        if (currentStep < totalSteps - 1 && validateStep(currentStep)) showStep(++currentStep);
    }
 
    nextBtn.addEventListener('click', goNext);
    prevBtn.addEventListener('click', () => { if (currentStep > 0) showStep(--currentStep); });
 
    // Entrée = étape suivante (pas d'envoi prématuré du formulaire)
    wizForm.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
            if (currentStep < totalSteps - 1) goNext();
        }
    });
 
    // À l'envoi : si un champ obligatoire d'une étape masquée est vide,
    // on revient sur cette étape au lieu de bloquer sans message.
    // La photo est facultative : aucune vérification dessus.
    wizForm.addEventListener('submit', function (e) {
        for (let s = 0; s < totalSteps; s++) {
            if (!validateStep(s)) {
                e.preventDefault();
                currentStep = s;
                showStep(s);
                validateStep(s);
                return;
            }
        }
    });
 
    showStep(0);
 
    /* ─ Flatpickr ─ */
    flatpickr("#idate", { dateFormat: "d/m/Y", maxDate: "today" });
 
    /* ─ Suppression ─ */
    function confirmerSuppression(id, fname, lname) {
        Swal.fire({
            title: 'Renvoyer cet élève ?',
            html: `<strong>${fname} ${lname}</strong> sera retiré de la liste. Cette action est irréversible.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, renvoyer',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#c0392b',
            cancelButtonColor: '#2f6de1'
        }).then(r => { if (r.isConfirmed) window.location.href = `studentprocess?id=${id}&req=delete`; });
    }
</script>
 
<?php include_once("footer.php"); ?>
 