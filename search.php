<?php 
session_start();
require_once("permission.php");
protectPage(['Eleve','Comptable']);
require_once("session_check.php");

include_once("head.php");

if ($_SERVER['REQUEST_METHOD'] == "POST" && !empty($_POST['matricule'])) {
    require_once("config.php");
    $matricule = trim($_POST['matricule']);
    $stuObj = new student();
    $stuObj->setmatricule($matricule);
    $studentData = $stuObj->fetchStudentByMatricule();
    if ($studentData) {
        $_SESSION['student_id'] = $studentData['id'];
        header("Location: student_account");
        exit;
    } else {
        header("Location: search?error=Aucun élève trouvé");
        exit;
    }
}

require_once("config.php");
$data     = new student();
$students = $data->fetchByYearActive();

include_once("nav.php");
?>

<?php include_once("alerts.php"); ?>

<style>
:root {
    --navy:   #1a2744;
    --accent: #111827;
    --surface:#f5f7fb;
    --card:   #ffffff;
    --border: #dde3ef;
    --text:   #1c2333;
    --muted:  #6b7694;
}
.search-page > * {
    position: relative;
    z-index: 1;
}
.search-page {
    min-height: calc(100vh - 60px);
    background-image: url('images/layout_img/login_image.jpg');
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 16px;
    position: relative;
    overflow: hidden;
}

.search-page::before {
    content: '';
    position: absolute;
    inset: 0;

    background: rgba(255,255,255,0.82); /* blanc principal */

    pointer-events: none;
}
.search-page::after {
    content: '';
    position: absolute;
    inset: 0;

    background:
        radial-gradient(ellipse 80% 60% at 20% 10%, rgba(47,109,225,.08) 0%, transparent 70%),
        radial-gradient(ellipse 60% 80% at 80% 90%, rgba(26,39,68,.06) 0%, transparent 70%);

    pointer-events: none;
}

.search-wrapper {
    width: 100%;
    max-width: 460px;
    position: relative;
    z-index: 1;
    animation: fadeUp .4s ease both;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

.search-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 16px;

    box-shadow:
        0 10px 25px rgba(26,39,68,.12),
        0 25px 80px rgba(26,39,68,.18);

    overflow: visible;
}
.search-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 25px 90px rgba(26,39,68,.25);
    transition: all .2s ease;
}

.search-card-header {
    background: linear-gradient(135deg, var(--navy) 0%, #223060 100%);
    padding: 32px 36px 28px;
    text-align: center;
    border-radius: 16px 16px 0 0;
}
.search-card-header img  { height: 48px; width: auto; margin-bottom: 16px; filter: brightness(0) invert(1); }
.search-card-header h1   { font-size: 20px; font-weight: 800; color: #fff; margin: 0 0 4px; letter-spacing: -.3px; }
.search-card-header p    { font-size: 13px; color: rgba(255,255,255,.6); margin: 0; }

.search-card-body { padding: 32px 36px 36px; }

.field-label {
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: var(--muted);
    display: block;
    margin-bottom: 6px;
}

.field-wrap { position: relative; margin-bottom: 22px; }

.field-icon {
    position: absolute;
    left: 13px; top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 14px;
    pointer-events: none;
    z-index: 1;
}

.field-input {
    width: 100%;
    padding: 11px 14px 11px 38px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-size: 14px;
    color: var(--text);
    background: #fff;
    outline: none;
    transition: border-color .15s, box-shadow .15s;
    box-sizing: border-box;
}
.field-input:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(47,109,225,.15);
}
.field-input::placeholder { color: #bbb; }

.submit-btn {
    width: 100%;
    padding: 13px 20px;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: opacity .15s, transform .1s;
}
.submit-btn:hover    { opacity: .88; }
.submit-btn:active   { transform: scale(.98); }
.submit-btn:disabled { opacity: .55; cursor: not-allowed; }

.spinner-wrap {
    display: none;
    text-align: center;
    padding: 16px 0;
}
.btn-spinner {
    width: 28px; height: 28px;
    border: 3px solid rgba(47,109,225,.2);
    border-top-color: var(--accent);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 8px;
}
@keyframes spin { to { transform: rotate(360deg); } }
.spinner-wrap p { font-size: 13px; color: var(--muted); margin: 0; }

/* Dropdown — fixed, hors du flux */
#resultList {
    position: fixed;
    z-index: 99999;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 8px;
    box-shadow: 0 8px 28px rgba(26,39,68,.14);
    overflow: hidden;
    max-height: 260px;
    overflow-y: auto;
    display: none;
}
</style>

<div class="search-page">
    <div class="search-wrapper">
        <div class="search-card">

            <div class="search-card-header">
                <img src="images/logo/logo_black.png" alt="Logo">
                <h1>Comptabilité</h1>
                <p>Recherchez un élève par nom ou matricule</p>
            </div>

            <div class="search-card-body">
                <form method="post" id="searchForm" action="#">

                    <label class="field-label">Élève</label>
                    <div class="field-wrap">
                        <i class="fa fa-search field-icon"></i>
                        <input
                            type="text"
                            id="searchStudent"
                            class="field-input"
                            placeholder="Nom ou matricule…"
                            autocomplete="off">
                        <input type="hidden" name="matricule" id="student_id">
                    </div>

                    <div class="spinner-wrap" id="loadingSpinner">
                        <div class="btn-spinner"></div>
                        <p>Ouverture du compte…</p>
                    </div>

                    <button type="submit" name="search" class="submit-btn" autofocus id="searchBtn">
                        <i class="fa fa-folder-open"></i> Ouvrir le compte
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- Dropdown hors de la card pour éviter tout clipping -->
<div id="resultList"></div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const form        = document.getElementById("searchForm");
    const spinner     = document.getElementById("loadingSpinner");
    const button      = document.getElementById("searchBtn");
    const searchInput = document.getElementById("searchStudent");
    const hiddenInput = document.getElementById("student_id");
    const resultList  = document.getElementById("resultList");

    let selectedIndex = -1;   // index de la ligne surlignée au clavier
    let currentItems  = [];   // liste des résultats affichés

    searchInput.focus();

    /* ── Soumission ── */
    function doSubmit() {
        spinner.style.display = "block";
        button.style.display  = "none";
        form.submit();
    }

    form.addEventListener("submit", function (e) {
        e.preventDefault();
        const val = searchInput.value.trim();
        if (!val) { searchInput.focus(); return; }

        // Si rien n'a été sélectionné via la liste, on utilise
        // la valeur brute du champ comme matricule
        if (!hiddenInput.value) {
            hiddenInput.value = val;
        }
        doSubmit();
    });

    /* ── Positionnement du dropdown ── */
    function positionDropdown() {
        const rect = searchInput.getBoundingClientRect();
        resultList.style.top   = (rect.bottom + window.scrollY + 4) + "px";
        resultList.style.left  = rect.left + "px";
        resultList.style.width = rect.width + "px";
    }

    function closeList() {
        resultList.style.display = "none";
        resultList.innerHTML = "";
        selectedIndex = -1;
        currentItems  = [];
    }

    function highlightItem(idx) {
        const items = resultList.querySelectorAll('a');
        items.forEach((el, i) => {
            el.style.background = i === idx ? '#eef0ff' : '';
        });
    }

    /* ── Clavier : flèches + Entrée ── */
    searchInput.addEventListener("keydown", function (e) {
        const items = resultList.querySelectorAll('a');

        if (e.key === "ArrowDown") {
            e.preventDefault();
            if (resultList.style.display === "none" || !items.length) return;
            selectedIndex = Math.min(selectedIndex + 1, items.length - 1);
            highlightItem(selectedIndex);
            items[selectedIndex]?.scrollIntoView({ block: "nearest" });

        } else if (e.key === "ArrowUp") {
            e.preventDefault();
            selectedIndex = Math.max(selectedIndex - 1, -1);
            highlightItem(selectedIndex);
            if (selectedIndex >= 0) items[selectedIndex]?.scrollIntoView({ block: "nearest" });

        } else if (e.key === "Enter") {
            e.preventDefault();
            if (selectedIndex >= 0 && items[selectedIndex]) {
                // Sélection clavier depuis la liste
                items[selectedIndex].click();
            } else {
                // Entrée directe sans passer par la liste
                const val = searchInput.value.trim();
                if (!val) return;
                hiddenInput.value = val;
                closeList();
                doSubmit();
            }

        } else if (e.key === "Escape") {
            closeList();
        }
    });

    /* ── Autocomplete ── */
    searchInput.addEventListener("input", function () {
        const query = this.value.trim();
        selectedIndex = -1;
        hiddenInput.value = ""; // reset si l'utilisateur retape

        if (query.length < 2) { closeList(); return; }

        fetch("search_student.php?query=" + encodeURIComponent(query))
            .then(r => r.text())
            .then(data => {
                if (data.trim()) {
                    resultList.innerHTML = data;
                    positionDropdown();
                    resultList.style.display = "block";
                    currentItems = Array.from(resultList.querySelectorAll('a'));
                } else {
                    closeList();
                }
            });
    });

    /* ── Repositionner si scroll ou resize ── */
    window.addEventListener("resize", () => {
        if (resultList.style.display === "block") positionDropdown();
    });
    window.addEventListener("scroll", () => {
        if (resultList.style.display === "block") positionDropdown();
    }, true);

    /* ── Fermer si clic ailleurs ── */
    document.addEventListener("click", function (e) {
        if (!searchInput.contains(e.target) && !resultList.contains(e.target)) {
            closeList();
        }
    });
});

/* ── Sélection d'un élève via la liste ── */
function selectStudent(id, name, matricule, photo) {
    document.getElementById("searchStudent").value = matricule + " — " + name;
    document.getElementById("student_id").value    = matricule;
    document.getElementById("resultList").style.display = "none";
    // Soumettre automatiquement après sélection clavier ou clic
    setTimeout(() => {
        document.getElementById("loadingSpinner").style.display = "block";
        document.getElementById("searchBtn").style.display      = "none";
        document.getElementById("searchForm").submit();
    }, 120);
}
</script>

<?php include_once("footer.php"); ?>