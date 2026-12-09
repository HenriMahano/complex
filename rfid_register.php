<?php
session_start();
require_once("permission.php");
protectPage(['DD', 'Admin']);
require_once("session_check.php");
include_once("head.php");
include_once("nav.php");
require_once("config.php");

$data     = new student();
$students = $data->fetchByYearActive();
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef;
    --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:32px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }

.rfid-wrap { max-width:520px; margin:0 auto; padding:0 16px 40px; }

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

.field-group { margin-bottom:20px; position:relative; }
.field-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); display:block; margin-bottom:6px; }
.field-icon { position:absolute; left:13px; top:38px; color:var(--muted); font-size:14px; pointer-events:none; }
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

/* RFID input */
.rfid-input-wrap {
    border:1.5px dashed #c5d5f8;
    border-radius:8px; background:#eef4ff;
    padding:16px 14px; text-align:center;
}
.rfid-input-wrap i { font-size:28px; color:var(--accent); margin-bottom:8px; display:block; }
.rfid-input-wrap p { font-size:12.5px; color:var(--muted); margin:0 0 10px; }
#rfidInput {
    width:100%; padding:10px 14px; text-align:center;
    border:1.5px solid #c5d5f8; border-radius:7px;
    font-size:14px; font-weight:700; color:var(--navy); background:#fff;
    outline:none; box-sizing:border-box; letter-spacing:1px;
    font-family:'Courier New',monospace;
}
#rfidInput:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.15); }

.btn-submit {
    width:100%; padding:12px; background:var(--green); color:#fff;
    border:none; border-radius:8px; font-size:14px; font-weight:700;
    cursor:pointer; display:flex; align-items:center;
    justify-content:center; gap:8px; transition:opacity .15s; margin-top:8px;
}
.btn-submit:hover { opacity:.88; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <h1><i class="fa fa-id-card" style="color:var(--accent);margin-right:10px;"></i>Carte RFID</h1>
        <span>Associer une carte d'élève à son profil</span>
    </div>

    <?php include_once("alerts.php"); ?>

    <div class="rfid-wrap">
        <div class="form-card">
            <div class="form-card-head">
                <i class="fa fa-link" style="margin-right:6px;color:var(--accent);"></i>
                Lier la carte à l'élève
            </div>
            <div class="form-card-body">
                <form action="rfid_process.php" method="POST" id="rfidForm">

                    <div class="field-group">
                        <label class="field-label">Rechercher un élève</label>
                        <i class="fa fa-search field-icon"></i>
                        <input type="text" id="searchStudent" class="field-control"
                               placeholder="Nom ou matricule…" autocomplete="off">
                        <input type="hidden" name="student_id" id="student_id" required>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Carte RFID</label>
                        <div class="rfid-input-wrap">
                            <i class="fa fa-wifi"></i>
                            <p>Approchez la carte du lecteur pour la scanner</p>
                            <input type="text" name="rfid" id="rfidInput" required autofocus placeholder="••••••••••">
                        </div>
                    </div>

                    <button type="submit" name="save" class="btn-submit">
                        <i class="fa fa-check"></i> Enregistrer l'association
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>
</div>

<div id="resultList"></div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("searchStudent");
    const resultList  = document.getElementById("resultList");
    const studentId   = document.getElementById("student_id");
    const form        = document.getElementById("rfidForm");

    searchInput.focus();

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

    window.addEventListener("resize", () => { if(resultList.style.display==="block") positionDropdown(); });
    window.addEventListener("scroll", () => { if(resultList.style.display==="block") positionDropdown(); }, true);
    document.addEventListener("click", e => { if(!searchInput.contains(e.target)&&!resultList.contains(e.target)) resultList.style.display="none"; });

    window.selectStudent = function(id, name, matricule, photo) {
        searchInput.value = matricule + " — " + name;
        studentId.value = id;
        resultList.style.display = "none";
    };

    form.addEventListener("submit", function (e) {
        if (searchInput.value.trim() === "" || studentId.value.trim() === "") {
            e.preventDefault();
            Swal.fire({
                title:'Élève manquant',
                text:"Veuillez sélectionner un élève avant de soumettre.",
                icon:'warning',
                confirmButtonColor:'#2f6de1'
            });
            searchInput.focus();
        }
    });
});
</script>

<?php include_once("footer.php"); ?>