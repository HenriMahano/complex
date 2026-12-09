<?php
session_start();

require_once("permission.php");
protectPage(['Admin', 'Prefet', 'DE']);
require_once("session_check.php");
require_once("config.php");
include_once("head.php");

/* =========================================
   OBJET GRADE
========================================= */
$gradeObj = new Grade();

/* =========================================
   ID + CLASS_ID (depuis matieres.php)
========================================= */
if (!isset($_GET['id']) || empty($_GET['id'])) {

    $_SESSION['error'] = "Matière introuvable";
    header("Location: matieres.php");
    exit;
}

$id = (int) $_GET['id'];
$class_id = isset($_GET['class_id']) ? (int) $_GET['class_id'] : 0;

/* =========================================
   RECUPERATION MATIERE
========================================= */
$course = $gradeObj->getCourseById($id);

/* =========================================
   SI INEXISTANT
========================================= */
if (!$course) {

    $_SESSION['error'] = "Matière introuvable";
    header("Location: matieres.php?class_id=".$class_id);
    exit;
}

/* =========================================
   VARIABLES
========================================= */
$name         = $course['name'];
$code         = $course['code'];
$max_periode  = (int)$course['max_periode'];
$coefficient  = (int)$course['coefficient'];
$ordre        = (int)$course['ordre'];

$max_exam     = $max_periode * 2;
$max_semestre = $max_periode * 4;
?>

<?php include_once("nav.php"); ?>

<div class="midde_cont">
<div class="container-fluid">

    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
                <h2>Modifier une Matière</h2>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <?php include_once("alerts.php"); ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">

            <div class="white_shd full margin_bottom_30">

                <div class="full graph_head">
                    <h2>Modification de la Matière</h2>
                </div>

                <div class="padding_infor_info">

                    <div class="alert alert-info">
                        Examen = double du max période
                    </div>

                    <form action="gradeprocess.php" method="POST">

                        <input type="hidden" name="course_id" value="<?= $id ?>">
                        <input type="hidden" name="class_id" value="<?= $class_id ?>">

                        <div class="form-group">
                            <label>Nom</label>
                            <input type="text" name="name"
                                class="form-control"
                                value="<?= htmlspecialchars($name) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Code</label>
                            <input type="text" name="code"
                                class="form-control"
                                value="<?= htmlspecialchars($code) ?>" required>
                        </div>

                        <div class="form-row">

                            <div class="form-group col-md-4">
                                <label>Max période</label>
                                <input type="number"
                                    id="max_periode"
                                    name="max_periode"
                                    class="form-control"
                                    value="<?= $max_periode ?>"
                                    min="1"
                                    oninput="updatePreview()">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Coefficient</label>
                                <input type="number"
                                    name="coefficient"
                                    class="form-control"
                                    value="<?= $coefficient ?>">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Ordre</label>
                                <input type="number"
                                    name="ordre"
                                    class="form-control"
                                    value="<?= $ordre ?>">
                            </div>

                        </div>

                        <div class="alert alert-secondary">
                            Examen : <b id="exam_preview"><?= $max_exam ?></b><br>
                            Semestre : <b id="sem_preview"><?= $max_semestre ?></b>
                        </div>

                        <div class="text-center">

                            <button type="submit"
                                name="editCourse"
                                class="btn btn-warning">

                                Mettre à jour
                            </button>

                            <a href="matieres.php?class_id=<?= $class_id ?>"
                                class="btn btn-secondary">

                                Retour
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>
</div>

<script>
function updatePreview()
{
    let mp = parseInt(document.getElementById('max_periode').value) || 0;

    document.getElementById('exam_preview').innerHTML = mp * 2;
    document.getElementById('sem_preview').innerHTML = mp * 4;
}
</script>

<?php include_once("footer.php"); ?>