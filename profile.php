<?php
session_start();
require_once("permission.php");
protectPage(['Prefet','DE','DD','Comptable','Admin','library','Cyber_IT','Secretaire']);
require_once("session_check.php");
require_once("config.php");
$userObj = new User();
 
if (!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }
$users = $userObj->getUserById($_SESSION['id']);
 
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
    padding:22px 32px 18px;
    background:var(--card); border-bottom:1px solid var(--border);
    margin-bottom:32px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }
 
.profile-grid {
    display:grid;
    grid-template-columns:340px 1fr;
    gap:20px;
    padding:0 16px 40px;
    align-items:start;
}
@media(max-width:900px){ .profile-grid { grid-template-columns:1fr; } }
 
/* Left card */
.profile-id-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:16px; overflow:hidden;
    box-shadow:0 4px 24px rgba(26,39,68,.08);
}
.profile-banner {
    height:90px;
    background:linear-gradient(135deg,var(--navy) 0%,#2d4a9e 100%);
    position:relative;
}
.profile-banner-accent {
    position:absolute; inset:0;
    background:linear-gradient(135deg,transparent,rgba(47,109,225,.3));
}
.profile-avatar-wrap { padding:0 24px; margin-top:-44px; position:relative; z-index:1; }
.profile-avatar {
    width:88px; height:88px; border-radius:50%;
    object-fit:cover;
    border:4px solid var(--card);
    box-shadow:0 4px 16px rgba(26,39,68,.16);
}
.profile-info-body { padding:12px 24px 24px; }
.profile-fullname { font-size:19px; font-weight:800; color:var(--navy); margin:0 0 3px; }
.profile-username { font-size:13px; color:var(--muted); margin:0 0 12px; }
.profile-badge {
    display:inline-block; background:#eef4ff; color:var(--accent);
    border:1px solid #c5d5f8; border-radius:20px;
    padding:3px 14px; font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:.4px;
}
 
.info-list { list-style:none; padding:0; margin:20px 0 0; }
.info-list li {
    display:flex; align-items:center; gap:10px;
    padding:10px 0; border-bottom:1px solid var(--border);
    font-size:13.5px; color:var(--text);
}
.info-list li:last-child { border-bottom:none; }
.info-list li i { width:18px; text-align:center; color:var(--muted); font-size:14px; }
.info-list li strong { margin-left:auto; color:var(--navy); font-weight:700; font-size:13px; }
 
/* Right form card */
.form-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:16px; overflow:hidden;
    box-shadow:0 4px 24px rgba(26,39,68,.08);
}
.form-card-head {
    padding:18px 24px; border-bottom:1px solid var(--border);
    font-size:12px; font-weight:800;
    text-transform:uppercase; letter-spacing:.6px; color:var(--navy);
}
.form-card-body { padding:24px; }
 
.field-group { margin-bottom:18px; }
.field-label {
    font-size:11px; font-weight:700; text-transform:uppercase;
    letter-spacing:.5px; color:var(--muted); display:block; margin-bottom:5px;
}
.field-control {
    width:100%; padding:10px 13px;
    border:1.5px solid var(--border); border-radius:7px;
    font-size:14px; color:var(--text); background:#fff;
    outline:none; transition:border-color .15s, box-shadow .15s;
    box-sizing:border-box;
}
.field-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(47,109,225,.14); }
 
.btn-save {
    display:inline-flex; align-items:center; gap:8px;
    padding:11px 24px; border-radius:8px;
    background:var(--accent); color:#fff;
    font-size:14px; font-weight:700;
    border:none; cursor:pointer; transition:opacity .15s;
    width:100%; justify-content:center; margin-top:8px;
}
.btn-save:hover { opacity:.88; }
 
/* Photo upload zone */
.photo-upload-zone {
    display:flex; align-items:center; gap:18px;
    padding:16px; background:#f8faff;
    border:2px dashed var(--border); border-radius:10px;
    cursor:pointer; transition:border-color .15s, background .15s;
    position:relative;
}
.photo-upload-zone:hover {
    border-color:var(--accent); background:#eef4ff;
}
.photo-preview {
    width:72px; height:72px; border-radius:50%;
    object-fit:cover;
    border:3px solid var(--card);
    box-shadow:0 2px 10px rgba(26,39,68,.15);
    flex-shrink:0;
}
.photo-upload-text { flex:1; }
.photo-upload-text strong { display:block; font-size:13.5px; color:var(--navy); font-weight:700; margin-bottom:3px; }
.photo-upload-text span { font-size:11.5px; color:var(--muted); }
.photo-upload-btn {
    background:var(--accent); color:#fff;
    border:none; border-radius:6px;
    padding:7px 14px; font-size:12px; font-weight:600;
    cursor:pointer; white-space:nowrap;
}
#photoInput { display:none; }
</style>
 
<div class="midde_cont">
<div class="container-fluid px-0">
 
    <div class="page-header">
        <h1><i class="fa fa-user-circle" style="color:var(--accent);margin-right:10px;"></i>Mon profil</h1>
        <span>Informations de votre compte</span>
    </div>
    <div class="profile-grid">
 
        <!-- Carte identité -->
        <div class="profile-id-card">
            <div class="profile-banner"><div class="profile-banner-accent"></div></div>
            <div class="profile-avatar-wrap">
                <img class="profile-avatar" id="sideAvatar"
                     src="images/user/<?= htmlspecialchars($users['image']) ?>"
                     alt="<?= htmlspecialchars($users['user_fname']) ?>">
            </div>
            <div class="profile-info-body">
                <div class="profile-fullname">
                    <?= htmlspecialchars($users['user_fname'].' '.$users['user_lname'].' '.$users['user_sname']) ?>
                </div>
                <div class="profile-username">@<?= htmlspecialchars($users['username']) ?></div>
                <span class="profile-badge"><?= htmlspecialchars($users['fonction']) ?></span>
 
                <ul class="info-list">
                    <li>
                        <i class="fa fa-user"></i> Nom d'utilisateur
                        <strong><?= htmlspecialchars($users['username']) ?></strong>
                    </li>
                    <li>
                        <i class="fa fa-phone"></i> Téléphone
                        <strong><?= htmlspecialchars($users['phone'] ?: '—') ?></strong>
                    </li>
                    <li>
                        <i class="fa fa-briefcase"></i> Fonction
                        <strong><?= htmlspecialchars($users['fonction']) ?></strong>
                    </li>
                </ul>
            </div>
        </div>
 
        <!-- Formulaire modification -->
        <div class="form-card">
            <div class="form-card-head">
                <i class="fa fa-pencil" style="margin-right:6px;color:var(--accent);"></i>
                Modifier les informations
            </div>
            <div class="form-card-body">
                <form action="userprocess" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $users['id'] ?>">
 
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Nom *</label>
                                <input type="text" name="user_fname" class="field-control"
                                       value="<?= htmlspecialchars($users['user_fname']) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Post-nom *</label>
                                <input type="text" name="user_lname" class="field-control"
                                       value="<?= htmlspecialchars($users['user_lname']) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Prénom</label>
                                <input type="text" name="user_sname" class="field-control"
                                       value="<?= htmlspecialchars($users['user_sname']) ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Téléphone</label>
                                <input type="text" name="phone" class="field-control"
                                       value="<?= htmlspecialchars($users['phone']) ?>">
                            </div>
                        </div>
 
                        <!-- Photo de profil -->
                        <div class="col-md-12">
                            <div class="field-group">
                                <label class="field-label">Photo de profil</label>
                                <div class="photo-upload-zone" onclick="document.getElementById('photoInput').click()">
                                    <img class="photo-preview" id="photoPreview"
                                         src="images/user/<?= htmlspecialchars($users['image']) ?>"
                                         alt="Photo actuelle">
                                    <div class="photo-upload-text">
                                        <strong>Changer la photo</strong>
                                        <span>JPG, PNG ou GIF · Max 5 Mo<br>Cliquez pour sélectionner une image</span>
                                    </div>
                                    <button type="button" class="photo-upload-btn">
                                        <i class="fa fa-camera"></i> Parcourir
                                    </button>
                                </div>
                                <input type="file" name="image" id="photoInput" accept="image/*">
                            </div>
                        </div>
                    </div>
 
                    <button type="submit" name="edit" class="btn-save">
                        <i class="fa fa-check"></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>
 
    </div>
 
</div>
</div>
 
<script>
document.getElementById('photoInput').addEventListener('change', function() {
    if (!this.files || !this.files[0]) return;
    var reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('photoPreview').src = e.target.result;
        document.getElementById('sideAvatar').src   = e.target.result;
    };
    reader.readAsDataURL(this.files[0]);
});
</script>
 
<?php include_once("footer.php"); ?>
 