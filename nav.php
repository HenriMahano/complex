<?php
if (!isset($_SESSION['id'])) {
    header("Location: index");
    exit();
}
require_once("config.php");
$expenseObj = new expense();
$pendingExpenses = $expenseObj->countPendingExpenses();
?>
<style>
    /* Menu actif */
    #sidebar ul.components li.active>a,
    #sidebar ul.components li>a.active {
        background-color: #111827;
        color: #fff;
        border-radius: 4px;
    }

    /* Sous-menu actif */
    #sidebar ul.components li>ul li.active>a {
        background-color: #1a2438;
        color: #b8d6f7;
    }

    /* Hover sur les liens */
    #sidebar ul.components li>a:hover {
        background-color: #1e2d4a;
        color: #fff;
    }
</style>

<script>
    // ============================================================
    // GESTION DU MENU ACTIF - Version corrigée
    // ============================================================
    document.addEventListener("DOMContentLoaded", function () {
        // Récupérer le nom de la page actuelle (sans extension)
        const currentPage = window.location.pathname.split('/').pop().replace('.php', '');

        // Parcourir tous les liens du sidebar
        const sidebarLinks = document.querySelectorAll('#sidebar ul.components li a');

        sidebarLinks.forEach(link => {
            const href = link.getAttribute('href');
            // Extraire le nom de la page du lien
            const linkPage = href.split('/').pop().replace('.php', '');

            // Vérifier si c'est une correspondance exacte
            if (linkPage === currentPage) {
                // Supprimer toutes les classes actives existantes
                document.querySelectorAll('#sidebar ul.components li, #sidebar ul.components li a').forEach(el => {
                    el.classList.remove('active');
                });

                // Activer le lien
                link.classList.add('active');

                // Activer le parent <li>
                const parentLi = link.closest('li');
                if (parentLi) parentLi.classList.add('active');

                // Si c'est dans un sous-menu, ouvrir le collapse
                const parentUl = link.closest('ul.collapse');
                if (parentUl) {
                    parentUl.classList.add('show');
                    const parentDropdown = parentUl.closest('li');
                    if (parentDropdown) {
                        parentDropdown.classList.add('active');
                        // S'assurer que le toggle est ouvert
                        const toggle = parentDropdown.querySelector('a[data-toggle="collapse"]');
                        if (toggle) {
                            toggle.setAttribute('aria-expanded', 'true');
                        }
                    }
                }
            }
        });
    });
</script>

<body class="dashboard dashboard_1">
    <div class="full_container">
        <div class="inner_container">
            <!-- Sidebar  -->
            <?php
            if (!isset($_SESSION['id'])) {
                header("Location: index");
                exit();
            }
            require_once("config.php");

            $expenseObj = new expense();
            $pendingExpenses = $expenseObj->countPendingExpenses();

            // Récupérer le nom de la page actuelle pour le menu actif
            $currentPage = basename($_SERVER['PHP_SELF'], ".php");
            ?>

            <body class="dashboard dashboard_1">
                <div class="full_container">
                    <div class="inner_container">
                        <!-- Sidebar  -->
                        <nav id="sidebar">
                            <div class="sidebar_blog_1">
                                <div class="sidebar-header">
                                    <div class="logo_section">
                                        <a href="index"><img style="border-radius: 50%;"
                                                class="logo_icon img-responsive"
                                                src="images/user/<?= $_SESSION['image'] ?>" alt="User image" /></a>
                                    </div>
                                </div>
                                <div class="sidebar_user_info">
                                    <div class="icon_setting"></div>
                                    <div class="user_profle_side">
                                        <div class="user_img"><img class="img-responsive"
                                                src="images/user/<?= $_SESSION['image'] ?>"
                                                alt="<?= $_SESSION['lname'] ?>" /></div>
                                        <div class="user_info">
                                            <h6><?= $_SESSION['sname'] ?> <?= $_SESSION['lname'] ?></h6>
                                            <p><span class="online_animation"></span> Connecté</p><br>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="sidebar_blog_2">
                                <h4>COMPLEX</h4>
                                <ul class="list-unstyled components">
                                    <!-- Tableau de bord -->
                                    <li class="<?= ($currentPage == 'dashboard') ? 'active' : '' ?>">
                                        <a href="dashboard"><i class="fa fa-dashboard yellow_color"></i> <span>Tableau
                                                de bord</span></a>
                                    </li>
                                    <!-- Etablissement -->
                                    <?php if (hasRoleBtn(['DE', 'DD', 'Prefet'])): ?>
                                        <li
                                            class="<?= in_array($currentPage, ['year', 'option', 'class', 'student', 'rfid_register', 'attendance_scan', 'student_mix']) ? 'active' : '' ?>">
                                            <a href="#element" data-toggle="collapse"
                                                aria-expanded="<?= in_array($currentPage, ['year', 'option', 'class', 'student', 'rfid_register', 'attendance_scan', 'student_mix']) ? 'true' : 'false' ?>"
                                                class="dropdown-toggle">
                                                <i class="fa fa-university purple_color"></i> <span>Etablissement</span>
                                            </a>
                                            <ul class="collapse list-unstyled <?= in_array($currentPage, ['year', 'option', 'class', 'student', 'student_mix', 'rfid_register', 'attendance_scan']) ? 'show' : '' ?>"
                                                id="element">
                                                <?php if (hasRoleBtn(['Prefet'])): ?>
                                                    <li class="<?= ($currentPage == 'year') ? 'active' : '' ?>"><a
                                                            href="year"><i class="fa fa-calendar"></i> Années scolaires</a></li>
                                                    <li class="<?= ($currentPage == 'option') ? 'active' : '' ?>"><a
                                                            href="option"><i class="fa fa-list"></i> Gérer les Options</a></li>
                                                <?php endif ?>
                                                <?php if (hasRoleBtn(['DE', 'Prefet'])): ?>
                                                    <li class="<?= ($currentPage == 'class') ? 'active' : '' ?>"><a
                                                            href="class"><i class="fa fa-building"></i> Gérer les classes</a>
                                                    </li>
                                                <?php endif ?>
                                                <?php if (hasRoleBtn(['DE', 'Prefet', 'DD'])): ?>
                                                    <li class="<?= ($currentPage == 'student') ? 'active' : '' ?>"><a
                                                            href="student"><i class="fa fa-users"></i> Gérer les élèves</a></li>
                                                <?php endif ?>
                                                <?php if (hasRoleBtn(['DD'])): ?>
                                                    <li class="<?= ($currentPage == 'rfid_register') ? 'active' : '' ?>"><a
                                                            href="rfid_register"><i class="fa fa-id-card"></i> Carte d'élève</a>
                                                    </li>
                                                <?php endif ?>
                                                <!-- Casier Disciplinaire -->
                                                <?php if (hasRoleBtn(['Prefet','DD'])): ?>
                                                <li class="<?= ($currentPage == 'casier_disciplinaire') ? 'active' : '' ?>">
                                                    <a href="casier_disciplinaire">
                                                        <i class="fa fa-gavel" style="color:#8b5cf6;"></i>
                                                        <span>Casier disciplinaire</span>
                                                    </a>
                                                </li>
                                                <?php endif; ?>
                                                <?php if (hasRoleBtn(['DD'])): ?>
                                                    <li class="<?= ($currentPage == 'student_mix') ? 'active' : '' ?>"><a
                                                            href="student_mix"><i class="fa fa-random"></i> Mixage Examen</a>
                                                    </li>
                                                <?php endif ?>

                                            </ul>
                                        </li>
                                    <?php endif ?>

                                    <!-- Horaires — dans le bloc Etablissement -->
                                    <?php if (hasRoleBtn(['Prefet', 'DE'])): ?>
                                        <li
                                            class="<?= in_array($currentPage, ['horaire', 'horaire_enseignant']) ? 'active' : '' ?>">
                                            <a href="#hor" data-toggle="collapse"
                                                aria-expanded="<?= in_array($currentPage, ['horaire', 'horaire_enseignant']) ? 'true' : 'false' ?>"
                                                class="dropdown-toggle">
                                                <i class="fa fa-calendar blue_color"></i> Horaires
                                            </a>
                                            <ul class="collapse list-unstyled <?= in_array($currentPage, ['horaire', 'horaire_enseignant']) ? 'show' : '' ?>"
                                                id="hor">
                                                <li class="<?= $currentPage == 'horaire' ? 'active' : '' ?>">
                                                    <a href="horaire"><i class="fa fa-th"></i> Grille par Classe</a>
                                                </li>
                                                <li class="<?= $currentPage == 'horaire_enseignant' ? 'active' : '' ?>">
                                                    <a href="horaire_enseignant"><i class="fa fa-user"></i> Vue
                                                        Enseignant</a>
                                                </li>
                                            </ul>
                                        </li>
                                    <?php endif; ?>

                                    <!-- ========================================================= -->
                                    <!-- ARCHIVES & DOCUMENTS (NOUVEAU BLOC)                     -->
                                    <!-- ========================================================= -->
                                    <?php if (hasRoleBtn(['Secretaire'])): ?>
                                        <li class="<?= in_array($currentPage, ['archive_lettres']) ? 'active' : '' ?>">
                                            <a href="#archives" data-toggle="collapse"
                                                aria-expanded="<?= in_array($currentPage, ['archive_lettres']) ? 'true' : 'false' ?>"
                                                class="dropdown-toggle">
                                                <i class="fa fa-archive" style="color:#8b5cf6;"></i>
                                                <span>Archives & Documents</span>
                                            </a>
                                            <ul class="collapse list-unstyled <?= in_array($currentPage, ['archive_lettres']) ? 'show' : '' ?>"
                                                id="archives">
                                                <li class="<?= ($currentPage == 'archive_lettres') ? 'active' : '' ?>">
                                                    <a href="archive_lettres">
                                                        <i class="fa fa-envelope" style="color:#6366f1;"></i>
                                                        Gestion des lettres
                                                    </a>
                                                </li>
                                                <!-- Vous pouvez ajouter d'autres liens ici -->
                                                <!-- 
                                            <li class="<?= ($currentPage == 'archive_documents') ? 'active' : '' ?>">
                                                <a href="archive_documents">
                                                    <i class="fa fa-file-pdf-o" style="color:#dc2626;"></i> 
                                                    Documents divers
                                                </a>
                                            </li>
                                            <li class="<?= ($currentPage == 'archive_rapports') ? 'active' : '' ?>">
                                                <a href="archive_rapports">
                                                    <i class="fa fa-file-text" style="color:#f59e0b;"></i> 
                                                    Rapports archivés
                                                </a>
                                            </li>
                                            -->
                                            </ul>
                                        </li>
                                    <?php endif; ?>

                                    <!-- Marksheet -->
                                    <?php if (hasRoleBtn(['Cyber_IT', 'DE'])): ?>
                                        <li
                                            class="<?= in_array($currentPage, ['matieres', 'periodes', 'points', 'bulletins', 'bulletins_export', 'marks_reports', 'student_report']) ? 'active' : '' ?>">
                                            <a href="#marksheet" data-toggle="collapse"
                                                aria-expanded="<?= in_array($currentPage, ['matieres', 'periodes', 'points', 'bulletins', 'bulletins_export', 'marks_reports', 'student_report']) ? 'true' : 'false' ?>"
                                                class="dropdown-toggle">
                                                <i class="fa fa-solid fa-book blue_color"></i> <span>MarkSheet</span>
                                            </a>
                                            <ul class="collapse list-unstyled <?= in_array($currentPage, ['matieres', 'periodes', 'points', 'bulletins', 'bulletins_export', 'marks_reports', 'student_report']) ? 'show' : '' ?>"
                                                id="marksheet">
                                                <li class="<?= ($currentPage == 'matieres') ? 'active' : '' ?>"><a
                                                        href="matieres"><i class="fa fa-book-open"></i> Matières</a></li>
                                                <?php if (hasRoleBtn(['Cyber_IT'])): ?>
                                                    <li class="<?= ($currentPage == 'points') ? 'active' : '' ?>"><a
                                                            href="points"><i class="fa fa-bar-chart"></i> Points</a></li>
                                                <?php endif ?>
                                                <li class="<?= ($currentPage == 'bulletins') ? 'active' : '' ?>"><a
                                                        href="bulletins"><i class="fa fa-file-text"></i> Bulletins</a></li>
                                                <!-- Export groupé PDF -->
                                                <li class="<?= ($currentPage == 'bulletins_export') ? 'active' : '' ?>">
                                                    <a href="bulletins_export">
                                                        <i class="fa fa-file-pdf" style="color:#e74a3b;"></i>
                                                        Export groupé PDF
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                    <?php endif ?>

                                    <!-- Comptabilité -->
                                    <?php if (hasRoleBtn(['Prefet', 'Comptable', 'Eleve'])): ?>
                                        <li
                                            class="<?= in_array($currentPage, ['motif', 'fees', 'expensesmotif', 'search', 'paymenthistory', 'list', 'expenses', 'editfees', 'feesprocess']) ? 'active' : '' ?>">
                                            <a href="#compt" data-toggle="collapse"
                                                aria-expanded="<?= in_array($currentPage, ['motif', 'fees', 'expensesmotif', 'search', 'paymenthistory', 'list', 'expenses', 'editfees', 'feesprocess']) ? 'true' : 'false' ?>"
                                                class="dropdown-toggle">
                                                <i class="fa fa-calculator green_color"></i> <span>Comptabilité</span>
                                            </a>
                                            <ul class="collapse list-unstyled <?= in_array($currentPage, ['motif', 'fees', 'expensesmotif', 'search', 'paymenthistory', 'list', 'expenses', 'editfees', 'feesprocess']) ? 'show' : '' ?>"
                                                id="compt">
                                                <?php if (hasRoleBtn(['Prefet'])): ?>
                                                    <li class="<?= ($currentPage == 'motif') ? 'active' : '' ?>"><a
                                                            href="motif"><i class="fa fa-info-circle"></i> Motif de paiement</a>
                                                    </li>
                                                    <li
                                                        class="<?= ($currentPage == 'fees' || $currentPage == 'editfees' || $currentPage == 'feesprocess') ? 'active' : '' ?>">
                                                        <a href="fees"><i class="fa fa-tag"></i> Frais Scolaire</a>
                                                    </li>
                                                    <li class="<?= ($currentPage == 'expensesmotif') ? 'active' : '' ?>"><a
                                                            href="expensesmotif"><i class="fa fa-info-circle"></i> Motif de
                                                            Dépenses</a></li>
                                                <?php endif ?>
                                                <?php if (hasRoleBtn(['Comptable', 'Eleve'])): ?>
                                                    <li class="<?= ($currentPage == 'search') ? 'active' : '' ?>"><a
                                                            href="search"><i class="fa fa-dollar"></i> Caisse</a></li>
                                                <?php endif ?>
                                                <?php if (hasRoleBtn(['Comptable', 'Prefet',])): ?>
                                                    <li class="<?= ($currentPage == 'paymenthistory') ? 'active' : '' ?>"><a
                                                            href="paymenthistory"><i class="fa fa-history"></i> Historique de
                                                            paiement</a></li>
                                                    <li class="<?= ($currentPage == 'list') ? 'active' : '' ?>"><a
                                                            href="list"><i class="fa fa-check"></i> Liste d'éligibilité</a></li>
                                                    <li class="<?= ($currentPage == 'expenses') ? 'active' : '' ?>"><a
                                                            href="expenses"><i class="fa fa-wallet"></i> Dépenses</a></li>
                                                <?php endif ?>
                                            </ul>
                                        </li>
                                    <?php endif ?>

                                    <!-- Bibliothèque -->
                                    <?php if (hasRoleBtn(['library'])): ?>
                                        <li
                                            class="<?= in_array($currentPage, ['books', 'borrow_list', 'library_stats']) ? 'active' : '' ?>">
                                            <a href="#lib" data-toggle="collapse"
                                                aria-expanded="<?= in_array($currentPage, ['books', 'borrow_list', 'library_stats']) ? 'true' : 'false' ?>"
                                                class="dropdown-toggle">
                                                <i class="fa fa-solid fa-book blue_color"></i> <span>Bibliothèque</span>
                                            </a>
                                            <ul class="collapse list-unstyled <?= in_array($currentPage, ['books', 'borrow_list', 'library_stats']) ? 'show' : '' ?>"
                                                id="lib">
                                                <li class="<?= ($currentPage == 'books') ? 'active' : '' ?>"><a
                                                        href="books"><i class="fa fa-book"></i> Gestion des livres</a></li>
                                                <li class="<?= ($currentPage == 'borrow_list') ? 'active' : '' ?>"><a
                                                        href="borrow_list"><i class="fa fa-exchange"></i> Livres
                                                        empruntés</a></li>
                                                <li class="<?= ($currentPage == 'library_stats') ? 'active' : '' ?>"><a
                                                        href="library_stats"><i class="fa fa-bar-chart"></i>
                                                        Statistiques</a></li>
                                            </ul>
                                        </li>
                                    <?php endif ?>

                                    <!-- Rapports -->
                                    <?php if (hasRoleBtn(['DE', 'DD', 'Comptable'])): ?>
                                        <li
                                            class="<?= in_array($currentPage, ['student_report', 'compta_report', 'daily_report', 'global_report', 'weekly_attendance', 'absence_report', 'marks_report']) ? 'active' : '' ?>">
                                            <a href="#rapp" data-toggle="collapse"
                                                aria-expanded="<?= in_array($currentPage, ['student_report', 'compta_report', 'daily_report', 'global_report', 'weekly_attendance', 'absence_report', 'marks_report']) ? 'true' : 'false' ?>"
                                                class="dropdown-toggle">
                                                <i class="fa fa-solid fa-paperclip red_color"></i> <span>Rapports</span>
                                            </a>
                                            <ul class="collapse list-unstyled <?= in_array($currentPage, ['student_report', 'compta_report', 'daily_report', 'global_report', 'weekly_attendance', 'absence_report', 'marks_report']) ? 'show' : '' ?>"
                                                id="rapp">
                                                <?php if (hasRoleBtn(['DE'])): ?>
                                                    <li class="<?= ($currentPage == 'student_report') ? 'active' : '' ?>"><a
                                                            href="student_report"><i class="fa fa-list"></i> Rapport des
                                                            Élèves</a>
                                                    </li>
                                                    <li class="<?= ($currentPage == 'marks_report') ? 'active' : '' ?>">
                                                        <a href="marks_report">
                                                            <i class="fa fa-bar-chart" style="color:#f59e0b;"></i>
                                                            Rapport de réussite
                                                        </a>
                                                    </li>
                                                <?php endif ?>
                                                <?php if (hasRoleBtn(['Comptable'])): ?>
                                                    <li class="<?= ($currentPage == 'compta_report') ? 'active' : '' ?>"><a
                                                            href="compta_report"><i class="fa fa-coins"></i> Rapport de
                                                            Paiement</a></li>
                                                    <li class="<?= ($currentPage == 'daily_report') ? 'active' : '' ?>"><a
                                                            href="daily_report"><i class="fa fa-table"></i> Rapport
                                                            financier</a></li>
                                                    <li class="<?= ($currentPage == 'global_report') ? 'active' : '' ?>"><a
                                                            href="global_report"><i class="fa fa-file"></i> Rapport global
                                                            fin.</a></li>
                                                <?php endif ?>
                                                <?php if (hasRoleBtn(['DD'])): ?>
                                                    <li class="<?= ($currentPage == 'weekly_attendance') ? 'active' : '' ?>"><a
                                                            href="weekly_attendance"><i class="fa fa-newspaper"></i> Fiches de
                                                            présence</a></li>
                                                    <li class="<?= ($currentPage == 'absence_report') ? 'active' : '' ?>">
                                                        <a href="absence_report"><i class="fa fa-user-times red_color"></i>
                                                            Rapport Absences</a>
                                                    </li>
                                                <?php endif ?>
                                            </ul>
                                        </li>
                                    <?php endif ?>

                                    <!-- Chat -->
                                    <li class="<?= ($currentPage == 'chat') ? 'active' : '' ?>">
                                        <a href="chat" style="position:relative;">
                                            <i class="fa fa-comments green_color"></i>
                                            <span>Messagerie</span>
                                            <span id="chat-sidebar-badge" style="display:none;position:absolute;top:6px;right:8px;
                                       background:#e74a3b;color:#fff;border-radius:50%;
                                       font-size:9px;min-width:16px;height:16px;
                                       align-items:center;justify-content:center;
                                       font-weight:bold;line-height:1;">0</span>
                                        </a>
                                    </li>

                                    <!-- Palmarès élèves -->
                                    <li class="<?= ($currentPage == 'archive') ? 'active' : '' ?>">
                                        <a href="archive">
                                            <i class="fa fa-archive yellow_color"></i>
                                            <span>Palmarès d'élèves</span>
                                        </a>
                                    </li>

                                    <!-- Paramètres -->
                                    <?php if (hasRoleBtn(['Admin'])): ?>
                                        <li class="<?= in_array($currentPage, ['user', 'userhistory']) ? 'active' : '' ?>">
                                            <a href="#user" data-toggle="collapse"
                                                aria-expanded="<?= in_array($currentPage, ['user', 'userhistory']) ? 'true' : 'false' ?>"
                                                class="dropdown-toggle">
                                                <i class="fa fa-user red_color"></i> <span>Admins</span>
                                            </a>
                                            <ul class="collapse list-unstyled <?= in_array($currentPage, ['user', 'userhistory']) ? 'show' : '' ?>"
                                                id="user">
                                                <li class="<?= ($currentPage == 'user') ? 'active' : '' ?>"><a
                                                        href="user"><i class="fa fa-users"></i> Utilisateurs</a></li>
                                                <li class="<?= ($currentPage == 'userhistory') ? 'active' : '' ?>"><a
                                                        href="userhistory"><i class="fa fa-history"></i> Historique</a></li>
                                            </ul>
                                        </li>
                                    <?php endif ?>

                                    <!-- Élections -->
                                    <?php if (hasRoleBtn(['Prefet', 'DE', 'DD'])): ?>
                                        <li
                                            class="<?= in_array($currentPage, ['vote', 'candidates', 'results', 'results_final']) ? 'active' : '' ?>">
                                            <a href="#elections" data-toggle="collapse"
                                                aria-expanded="<?= in_array($currentPage, ['vote', 'candidates', 'results', 'results_final']) ? 'true' : 'false' ?>"
                                                class="dropdown-toggle">
                                                <i class="fa fa-vote-yea" style="color:#e8a020;"></i>
                                                <span>Élections</span>
                                                <i class="fa fa-chevron-down dropdown-toggle-icon"></i>
                                            </a>
                                            <ul class="collapse list-unstyled <?= in_array($currentPage, ['vote', 'candidates', 'results', 'results_final']) ? 'show' : '' ?>"
                                                id="elections">
                                                <?php if (hasRoleBtn(['voter'])): ?>
                                                    <li class="<?= ($currentPage == 'vote') ? 'active' : '' ?>">
                                                        <a href="vote"><i class="fa fa-check-circle"></i> Voter</a>
                                                    </li>
                                                <?php endif; ?>
                                                <?php if (hasRoleBtn(['DD', 'DE', 'Prefet'])): ?>
                                                    <li class="<?= ($currentPage == 'candidates') ? 'active' : '' ?>">
                                                        <a href="candidates"><i class="fa fa-user-cog"></i> Gérer les
                                                            candidatures</a>
                                                    </li>
                                                <?php endif; ?>
                                                <?php if (hasRoleBtn(['DE', 'Prefet'])): ?>
                                                    <li class="<?= ($currentPage == 'results') ? 'active' : '' ?>">
                                                        <a href="results"><i class="fa fa-trophy"></i> Résultats</a>
                                                    </li>
                                                    <li class="<?= ($currentPage == 'results_final') ? 'active' : '' ?>">
                                                        <a href="results_final"><i class="fa fa-file-text"></i> Résultats
                                                            définitifs</a>
                                                    </li>
                                                <?php endif; ?>
                                            </ul>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </nav>
                        <!-- end sidebar -->
                        <!-- end sidebar -->
                        <!-- right content -->
                        <div id="content">
                            <!-- topbar -->
                            <div class="topbar">
                                <nav class="navbar navbar-expand-lg navbar-light">
                                    <div class="full">
                                        <button type="button" id="sidebarCollapse" class="sidebar_toggle"><i
                                                class="fa fa-bars"></i></button>
                                        <div class="logo_section">
                                            <a href="dashboard"><img class="img-responsive"
                                                    src="images/logo/logo_instigo.png" alt="Instigo_Logo" /></a>
                                        </div>
                                        <div class="right_topbar">
                                            <div class="icon_info">
                                                <ul>
                                                    <!-- Badge messagerie -->
                                                    <li>
                                                        <a href="chat" style="position:relative;">
                                                            <i class="fa fa-comments" style="font-size:18px;"></i>
                                                            <span id="chat-nav-badge" style="display:none;position:absolute;top:-6px;right:-8px;
                                                    background:#e74a3b;color:#fff;border-radius:50%;
                                                    font-size:9px;min-width:16px;height:16px;
                                                    align-items:center;justify-content:center;
                                                    font-weight:bold;line-height:1;">0</span>
                                                        </a>
                                                    </li>
                                                    <?php
                                                    if (hasRoleBtn(['library',])):
                                                        $library = new library();
                                                        $lateBooks = $library->getLateBooks();

                                                        if (count($lateBooks) > 0): ?>
                                                            <li><a href="late_books"><i class="fa fa-book"></i><span
                                                                        class="badge"><?= count($lateBooks) ?></span></a></li>
                                                        <?php endif;
                                                    endif; ?>

                                                    <?php
                                                    if (hasRoleBtn(['Prefet',])):

                                                        if ($pendingExpenses > 0): ?>
                                                            <li><a href="expenses"><i class="fa fa-wallet"></i><span
                                                                        style="background-color: red;"
                                                                        class="badge"><?= $pendingExpenses ?></span></a></li>
                                                        <?php endif;
                                                    endif; ?>


                                                </ul>

                                                <ul class="user_profile_dd">
                                                    <li>
                                                        <a class="dropdown-toggle" data-toggle="dropdown"><img
                                                                class="img-responsive rounded-circle"
                                                                src="images/user/<?= $_SESSION['image'] ?>"
                                                                alt="<?= $_SESSION['lname'] ?>" /><span
                                                                class="name_user"><?= $_SESSION['sname'] ?>
                                                                <?= $_SESSION['lname'] ?></span></a>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="profile">Mon Profile</a>
                                                            <a class="dropdown-item" href="password">Mot de passe</a>
                                                            <a class="dropdown-item"
                                                                href="logout"><span>Déconnexion</span> <i
                                                                    class="fa fa-sign-out"></i></a>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </nav>
                            </div>

                            <!-- Loader centré sur le contenu principal -->
                            <div id="content-loader">
                                <div class="spinner"></div>
                            </div>

                            <style>
                                /* Overlay sur le contenu principal (hors navbar) */
                                #content-loader {
                                    position: fixed;
                                    top: 0;
                                    left: 280px;
                                    /* largeur de la navbar */
                                    width: calc(100% - 250px);
                                    /* reste de l'écran */
                                    height: 100vh;
                                    background: rgba(19, 18, 18, 0.5);
                                    /* semi-transparent */
                                    z-index: 9999;
                                    display: flex;
                                    justify-content: center;
                                    /* centre horizontal dans le contenu */
                                    align-items: center;
                                    /* centre vertical */
                                }

                                /* Spinner */
                                .spinner {
                                    width: 50px;
                                    height: 50px;
                                    border: 6px solid #ddd;
                                    border-top: 6px solid #007bff;
                                    border-radius: 50%;
                                    animation: spin 1s linear infinite;
                                }

                                @keyframes spin {
                                    100% {
                                        transform: rotate(360deg);
                                    }
                                }

                                /* Disparition fluide */
                                .fade-out {
                                    opacity: 0;
                                    visibility: hidden;
                                    transition: opacity 0.5s ease, visibility 0.5s;
                                }
                            </style>
                            <script>
                                (function () {

                                    let timer = null;

                                    async function updateChatBadge() {
                                        try {
                                            const response = await fetch(
                                                'chat_api.php?action=unread_count',
                                                {
                                                    cache: 'no-store'
                                                }
                                            );

                                            if (!response.ok) return;

                                            const data = await response.json();
                                            const nb = Number(data.total) || 0;

                                            const badges = [
                                                document.getElementById('chat-nav-badge'),
                                                document.getElementById('chat-sidebar-badge')
                                            ];

                                            badges.forEach(badge => {
                                                if (badge) {
                                                    badge.textContent = nb;
                                                    badge.style.display = nb > 0 ? 'flex' : 'none';
                                                }
                                            });

                                        } catch (e) {
                                            console.warn('Badge chat indisponible');
                                        }
                                    }


                                    // premier chargement
                                    updateChatBadge();


                                    // seulement si l'utilisateur regarde la page
                                    function startPolling() {
                                        if (!timer) {
                                            timer = setInterval(updateChatBadge, 15000);
                                        }
                                    }

                                    function stopPolling() {
                                        clearInterval(timer);
                                        timer = null;
                                    }


                                    document.addEventListener('visibilitychange', () => {
                                        if (document.hidden) {
                                            stopPolling();
                                        } else {
                                            updateChatBadge();
                                            startPolling();
                                        }
                                    });


                                    startPolling();

                                })();
                            </script>

                            <script>
                                window.addEventListener("load", function () {
                                    const loader = document.getElementById("content-loader");

                                    // Ici le loader disparaît seulement après que la page soit totalement chargée
                                    loader.classList.add("fade-out");

                                    setTimeout(() => {
                                        loader.style.display = "none";
                                    }, 500); // durée de l'animation
                                });
                            </script>