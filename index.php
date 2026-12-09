<?php 
session_start();
if(isset($_SESSION['id']))
{
    header("Location: dashboard");
    exit();
}
include_once("head.php");
?>

<link href="fonts/fonts.css" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Inter", sans-serif;
}

body{
    height:100vh;
    overflow:hidden;
}

/* BACKGROUND */
.bg{
    position:fixed;
    inset:0;
    background:url("images/layout_img/login_image.jpg") center/cover no-repeat;
    filter:brightness(0.55);
    z-index:-2;
}

.overlay{
    position:fixed;
    inset:0;
    background:linear-gradient(135deg, rgba(238, 240, 243, 0.81), rgba(2, 12, 41, 0.45));
    z-index:-1;
}

/* LAYOUT */
.wrapper{
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 8%;
    gap:40px;
}

/* LEFT BRAND */
.left{
    flex:1;
    color:white;
}

.left h1{
    font-size:64px;
    font-weight:800;
    letter-spacing:2px;
}

.left h1 span{
    color:#60a5fa;
}

.left p{
    margin-top:15px;
    font-size:16px;
    color:#e2e8f0;
    max-width:400px;
}

/* RIGHT CARD */
.right{
    width:420px;
}

/* CARD */
/* CARD (WHITE SOLID) */
.card{
    background:#ffffff;
    border-radius:18px;
    padding:30px;
    color:#0f172a;

    box-shadow:
        0 10px 25px rgba(0,0,0,0.12),
        0 40px 90px rgba(0,0,0,0.30);
}
.card:hover{
    transform: translateY(-5px);
    transition: 0.25s ease;
    box-shadow:
        0 15px 35px rgba(0,0,0,0.15),
        0 60px 120px rgba(0,0,0,0.35);
}

/* HEADER */
.logo h2{
    font-size:16px;
    font-weight:800;
    letter-spacing:1px;
    color:#0f172a;
}

.badge{
    font-size:12px;
    padding:6px 10px;
    border-radius:8px;
    background:#e2e8f0;
    color:#0f172a;
}

/* INFO BOX */
.info{
    font-size:13px;
    color:#334155;
    margin-bottom:18px;
    line-height:1.4;
    background:#f1f5f9;
    padding:10px;
    border-radius:10px;
    border:1px solid #e2e8f0;
}

/* LABEL */
label{
    font-size:12px;
    margin-bottom:6px;
    display:block;
    color:#334155;
}

/* INPUT */
input{
    width:100%;
    padding:12px 14px;
    border-radius:12px;
    border:1px solid #e2e8f0;
    background:#f8fafc;
    color:#0f172a;
    outline:none;
}

input::placeholder{
    color:#94a3b8;
}

input:focus{
    border-color:#3b82f6;
    background:#ffffff;
}

/* BUTTON (keep strong) */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#1d4ed8,#3b82f6);
    color:white;
    font-weight:700;
    cursor:pointer;
    margin-top:10px;
    transition:0.2s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(59,130,246,0.35);
}

/* LINKS */
.links a{
    color:#2563eb;
}
/* LINKS */
.links{
    text-align:center;
    margin-top:15px;
    font-size:12px;
}

.links a{
    color:#93c5fd;
    text-decoration:none;
}

/* RESPONSIVE */
@media(max-width:900px){
    .wrapper{
        flex-direction:column;
        justify-content:center;
        text-align:center;
    }

    .right{
        width:100%;
    }

    .left h1{
        font-size:42px;
    }
}
</style>
<?php include_once("alerts.php"); ?>
<div class="bg"></div>
<div class="overlay"></div>

<div class="wrapper">

    <!-- LEFT BRAND -->
    <div class="left">
        <center>
            <img src="images/logo/logo.png" width="400px" alt="Logo Instigo">
        </center>
    </div>

    <!-- RIGHT LOGIN -->
    <div class="right">

        <div class="card">

            <div class="header">
                <div class="logo">
                    <img src="images/logo/logo_black.png" width="100px" alt="Logo">
                    <h2 style="float: right;">COMPLEX</h2>
                </div>
            </div><br>
            <hr>

            <h3 class="center text-primary">CONNEXION</h3>
            <p style="font-size: smaller; color: #334155;" class="center">
                Veuillez vous connecter pour continuer.
            </p>
            <br>
            <hr>
            <form action="wait" method="post">

                <div class="field">
                    <label>Utilisateur</label>
                    <input type="text" name="username" placeholder="Ex : Nom d'utilisateur" required>
                </div>

                <div class="field">
                    <label>Mot de passe</label>
                    <input type="password" name="pwd" placeholder="********" required>
                </div>

                <button type="submit" name="login">
                    SE CONNECTER
                </button>

            </form>
            <div class="links">
                <a href="#">Mot de passe oublié ?</a>
            </div>
        </div>
    </div>
</div>
<p style="font-size:13px; text-align: center;">© Copyright-<?= date('Y') ?> <a href="mailto:reagwasiv@gmail.com">INSTIGO-Tous les droits sont réservés</a>
</p>
