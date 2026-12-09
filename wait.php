<?php
session_start();
require_once("config.php");
$userObj = new User();

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $pwd      = trim($_POST['pwd']);

    $user = $userObj->login($username, $pwd);

    if ($user) {
        if ($userObj->isUserLoggedIn($user['id'])) {
            header("Location: index?error=Vous êtes déjà connecté sur un autre navigateur.");
            exit();
        }
    }

    if ($user) {
        $_SESSION['id']            = $user['id'];
        $_SESSION['username']      = $user['username'];
        $_SESSION['fname']         = $user['user_fname'];
        $_SESSION['lname']         = $user['user_lname'];
        $_SESSION['sname']         = $user['user_sname'];
        $_SESSION['fonction']      = $user['fonction'];
        $_SESSION['image']         = $user['image'];
        $_SESSION['last_activity'] = time();

        $ip = $_SERVER['REMOTE_ADDR'];
        $_SESSION['session_id'] = $userObj->addUserSession($user['id'], $ip);

        // ── Détection du rôle ──
        $fonction = strtolower(trim($user['fonction'] ?? ''));
        $forceChange = !empty($user['force_password_change']);

        // ── Si l'utilisateur est un simple votant → redirection directe vers vote.php ──
        if ($fonction === 'voter') {
            // Même si le mot de passe doit être changé, on ne l'embête pas sur un kiosque de vote
            $_SESSION['force_password_change'] = 0;
            header("Location: vote.php");
            exit();
        }
         if ($fonction === 'attendance') {
            $_SESSION['force_password_change'] = 0;
            header("Location: attendance_scan.php");
            exit();
        }

        // ── Pour les autres rôles (DD, DE, Admin, etc.) ──
        $_SESSION['force_password_change'] = $forceChange ? 1 : 0;
        $redirectTarget = $forceChange ? 'password' : 'dashboard';

        $fname = htmlspecialchars($user['user_sname']);
        $lname = htmlspecialchars($user['user_lname']);
        $role  = htmlspecialchars($user['fonction']);

        $messages = $forceChange
            ? ["Vérification des permissions…", "Chargement de votre profil…", "Configuration de sécurité requise…", "Redirection vers le changement de mot de passe…"]
            : ["Vérification des permissions…", "Chargement de votre profil…", "Préparation du tableau de bord…", "Presque prêt…"];

        echo '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion en cours…</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
            background: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .bg-dots {
            position: fixed; inset: 0; z-index: 0;
            background-image: radial-gradient(rgba(26,39,68,.07) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
        }

        .bg-glow {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 60% 50% at 10% 15%, rgba(47,109,225,.05) 0%, transparent 70%),
                radial-gradient(ellipse 50% 60% at 90% 85%, rgba(27,170,114,.04) 0%, transparent 70%);
        }

        .orb {
            position: fixed; border-radius: 50%; z-index: 0; pointer-events: none;
            animation: orbFloat 9s ease-in-out infinite;
        }
        .orb-1 { width: 360px; height: 360px; border: 1px solid rgba(47,109,225,.08); top: -100px; left: -100px; animation-delay: 0s; }
        .orb-2 { width: 220px; height: 220px; border: 1px solid rgba(27,170,114,.07); bottom: -60px; right: -60px; animation-delay: -4s; }
        .orb-3 { width: 100px; height: 100px; border: 1px solid rgba(26,39,68,.05); top: 25%; right: 10%; animation-delay: -7s; }
        @keyframes orbFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-16px); } }

        .content {
            position: relative; z-index: 1;
            display: flex; flex-direction: column; align-items: center; text-align: center;
            padding: 32px 24px;
            animation: fadeUp .55s cubic-bezier(.22,.68,0,1.15) both;
        }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }

        .logo { height: 44px; width: auto; margin-bottom: 52px; }

        .logo-sep {
            width: 40px; height: 3px; border-radius: 99px;
            background: linear-gradient(90deg, #2f6de1, #1baa72);
            margin: -38px auto 44px;
        }

        .avatar {
            width: 76px; height: 76px; border-radius: 50%;
            background: linear-gradient(135deg, #1a2744 0%, #2d4a9e 100%);
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; font-weight: 800; color: #fff; letter-spacing: -.5px;
            margin-bottom: 22px;
            box-shadow: 0 4px 20px rgba(26,39,68,.15);
        }

        .welcome-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.4px; color: #6b7694; margin-bottom: 7px; }
        .welcome-name  { font-size: 26px; font-weight: 800; color: #1a2744; letter-spacing: -.4px; margin-bottom: 10px; }
        .welcome-role {
            display: inline-block; background: #eef4ff; color: #2f6de1;
            border: 1px solid #c5d5f8; border-radius: 20px; padding: 4px 16px;
            font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px;
            margin-bottom: 48px;
        }

        .progress-wrap { width: 260px; background: #edf0f7; border-radius: 99px; height: 4px; overflow: hidden; margin-bottom: 14px; }
        .progress-bar {
            height: 100%; width: 0%; border-radius: 99px;
            background: linear-gradient(90deg, #2f6de1 0%, #1baa72 100%);
            animation: fillBar 5.6s cubic-bezier(.4,0,.2,1) forwards;
        }
        @keyframes fillBar { 0% {width:0%;} 15% {width:28%;} 40% {width:55%;} 70% {width:76%;} 90% {width:91%;} 100% {width:100%;} }

        .status-text { font-size: 12.5px; color: #aab0c0; font-weight: 500; min-height: 20px; transition: opacity .3s; letter-spacing: .2px; }

        .dots span {
            display: inline-block; width: 5px; height: 5px; border-radius: 50%;
            background: #2f6de1; margin: 0 2px; vertical-align: middle;
            animation: dotBounce 1.2s infinite ease-in-out;
        }
        .avatar { display: none; }
        .dots span:nth-child(2) { animation-delay: .2s; }
        .dots span:nth-child(3) { animation-delay: .4s; }
        @keyframes dotBounce { 0%, 80%, 100% { transform: scale(.5); opacity: .3; } 40% { transform: scale(1); opacity: 1; } }

        .footer { position: fixed; bottom: 22px; left: 0; right: 0; text-align: center; font-size: 11px; color: #c8ccd8; letter-spacing: .4px; z-index: 1; }
    </style>
</head>
<body>

    <div class="bg-dots"></div>
    <div class="bg-glow"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="content">

        <img src="images/logo/logo_black.png" class="logo" alt="Logo">
        <div class="logo-sep"></div>

        <div class="avatar" id="avatarEl"></div>

        <div class="welcome-label">Bienvenue</div>
        <div class="welcome-name">' . $fname . ' ' . $lname . '</div>
        <span class="welcome-role">' . $role . '</span>

        <div class="progress-wrap">
            <div class="progress-bar"></div>
        </div>

        <div class="status-text" id="statusText">
            Initialisation <span class="dots"><span></span><span></span><span></span></span>
        </div>

    </div>

    <div class="footer">COMPLEX / Institut de Goma &mdash; Session sécurisée</div>

    <script>
        const fname = ' . json_encode($fname) . ';
        const lname = ' . json_encode($lname) . ';
        document.getElementById("avatarEl").textContent =
            (fname.charAt(0) + lname.charAt(0)).toUpperCase();

        const messages = ' . json_encode($messages) . ';
        const statusEl = document.getElementById("statusText");
        const delays   = [800, 2000, 3500, 4800];

        delays.forEach((delay, i) => {
            setTimeout(() => {
                statusEl.style.opacity = "0";
                setTimeout(() => {
                    statusEl.innerHTML = messages[i];
                    statusEl.style.opacity = "1";
                }, 300);
            }, delay);
        });

        setTimeout(() => { window.location.href = "' . $redirectTarget . '"; }, 6000);
    </script>

</body>
</html>';
        exit();

    } else {
        header("Location: index?error=Utilisateur introuvable ou mot de passe incorrect 😔");
        exit();
    }
}
?>