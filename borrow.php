<?php
session_start();
require_once("permission.php");
protectPage(['library']);
require_once("session_check.php");
include_once("head.php");
include_once("nav.php");
require_once("config.php");

$library  = new library();
$student  = new student();
$students = $student->fetchByYearActive();
$book_id  = $_GET['id'] ?? 0;
$book = $library->getbook($book_id);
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
    border-bottom:1px solid var(--border); margin-bottom:32px;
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

.borrow-wrap { max-width:560px; margin:0 auto; padding:0 16px 40px; }

.book-info-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); padding:18px 22px;
    margin-bottom:20px;
    display:flex; align-items:center; gap:16px;
}
.book-icon {
    width:48px; height:48px; border-radius:10px;
    background:linear-gradient(135deg,var(--navy),#2d4a9e);
    display:flex; align-items:center; justify-content:center;
    color:#fff; font-size:22px; flex-shrink:0;
}
.book-title  { font-size:16px; font-weight:700; color:var(--navy); margin:0 0 3px; }
.book-author { font-size:13px; color:var(--muted); }

.form-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.06);
}
.form-card-head {
    padding:16px 22px; border-bottom:1px solid var(--border);
    font-size:12px; font-weight:800; text-transform:uppercase;
    letter-spacing:.6px; color:var(--navy);
}
.form-card-body { padding:24px 22px; }

.field-group { margin-bottom:20px; position:relative; }
.field-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); display:block; margin-bottom:6px; }
.field-icon  { position:absolute; left:13px; top:38px; color:var(--muted); font-size:14px; pointer-events:none; }
.field-control {
    width:100%; padding:10px 14px 10px 38px;
    border:1.5px solid var(--border); border-radius:7px;
    font-size:14px; color:var(--text); background:#fff;
    outline:none; transition:border-color .15s, box-shadow .15s; box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.14); }
.field-control::placeholder { color:#bbb; }

#resultList {
    position:fixed; z-index:99999; background:#fff;
    border:1px solid var(--border); border-radius:8px;
    box-shadow:0 8px 28px rgba(26,39,68,.14);
    overflow:hidden; max-height:260px; overflow-y:auto; display:none;
}

.btn-submit {
    width:100%; padding:12px; background:var(--green); color:#fff;
    border:none; border-radius:8px; font-size:14px; font-weight:700;
    cursor:pointer; display:flex; align-items:center;
    justify-content:center; gap:8px; transition:opacity .15s; margin-bottom:10px;
}
.btn-submit:hover { opacity:.88; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-hand-o-right" style="color:var(--accent);margin-right:10px;"></i>Emprunter un livre</h1>
            <span>Assignation d'un livre à un élève</span>
        </div>
        <a class="btn-back" href="books">
            <i class="fa fa-arrow-left"></i> Retour au catalogue
        </a>
    </div>

    <?php include_once("alerts.php"); ?>

    <div class="borrow-wrap">

        <?php if ($book): ?>
        <div class="book-info-card">
            <div class="book-icon"><i class="fa fa-book"></i></div>
            <div>
                <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
                <div class="book-author"><?= htmlspecialchars($book['author']) ?> — Étagère <?= htmlspecialchars($book['shelf']) ?></div>
            </div>
        </div>
        <?php endif; ?>

        <div class="form-card">
            <div class="form-card-head">
                <i class="fa fa-user" style="margin-right:6px;color:var(--accent);"></i>
                Sélectionner l'élève
            </div>
            <div class="form-card-body">
                <form action="borrowprocess.php" method="POST">
                    <input type="hidden" name="book_id" value="<?= (int)$book_id ?>">

                    <div class="field-group">
                        <label class="field-label">Rechercher un élève</label>
                        <i class="fa fa-search field-icon"></i>
                        <input type="text" id="searchStudent" class="field-control"
                               placeholder="Nom ou matricule…" autocomplete="off">
                        <input type="hidden" name="student_id" id="student_id">
                    </div>

                    <button type="submit" name="borrow" class="btn-submit">
                        <i class="fa fa-check"></i> Confirmer l'emprunt
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<div id="resultList"></div>

<script>
const searchInput = document.getElementById("searchStudent");
const resultList  = document.getElementById("resultList");

function positionDropdown() {
    const rect = searchInput.getBoundingClientRect();
    resultList.style.top   = (rect.bottom + window.scrollY + 4) + "px";
    resultList.style.left  = rect.left + "px";
    resultList.style.width = rect.width + "px";
}

searchInput.addEventListener("keyup", function () {
    const query = this.value.trim();
    if (query.length < 2) { resultList.style.display="none"; resultList.innerHTML=""; return; }
    fetch("search_student.php?query=" + encodeURIComponent(query))
        .then(r => r.text())
        .then(data => {
            if (data.trim()) { resultList.innerHTML=data; positionDropdown(); resultList.style.display="block"; }
            else resultList.style.display="none";
        });
});

window.addEventListener("resize",  () => { if(resultList.style.display==="block") positionDropdown(); });
window.addEventListener("scroll",   () => { if(resultList.style.display==="block") positionDropdown(); }, true);
document.addEventListener("click",  e  => { if(!searchInput.contains(e.target)&&!resultList.contains(e.target)) resultList.style.display="none"; });

function selectStudent(id, name, matricule, photo) {
    searchInput.value = matricule + " — " + name;
    document.getElementById("student_id").value = id;
    resultList.style.display = "none";
}
</script>
<?php include_once("footer.php"); ?>