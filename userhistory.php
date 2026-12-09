<?php
session_start();
require_once("permission.php");
protectPage(['Admin']);
require_once("session_check.php");
require_once("config.php");
include_once("head.php");
$userObj  = new User();
$sessions = $userObj->getUserSessions();
include_once("nav.php");

// Regrouper les sessions par utilisateur
$usersGrouped = [];
foreach ($sessions as $session) {
    $userKey = $session['user_id'];
    if (!isset($usersGrouped[$userKey])) {
        $usersGrouped[$userKey] = [
            'user_id'    => $session['user_id'],
            'username'   => $session['username'],
            'fname'      => $session['user_fname'],
            'lname'      => $session['user_lname'],
            'sname'      => $session['user_sname'],
            'sessions'   => [],
            'is_online'  => false
        ];
    }
    $usersGrouped[$userKey]['sessions'][] = $session;
    if ($session['logout_time'] == NULL) {
        $usersGrouped[$userKey]['is_online'] = true;
    }
}
// Convertir en tableau indexé
$usersGrouped = array_values($usersGrouped);
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72; --red:#e03a3a;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef;
    --text:#1c2333; --muted:#6b7694; --radius:10px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.page-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:22px 32px 18px; background:var(--card);
    border-bottom:1px solid var(--border); margin-bottom:28px; flex-wrap:wrap; gap:12px;
}
.page-header h1 { font-size:20px; font-weight:700; color:var(--navy); margin:0 0 2px; }
.page-header span { font-size:13px; color:var(--muted); }

.card-pro {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 1px 6px rgba(26,39,68,.06);
}
.card-head {
    padding:16px 24px; border-bottom:1px solid var(--border);
    display:flex; align-items:center; justify-content:space-between;
}
.card-head h2 { font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.6px; color:var(--navy); margin:0; }

.fee-table { width:100%; border-collapse:collapse; font-size:13.5px; }
.fee-table thead tr { background:var(--navy); }
.fee-table thead th { padding:12px 14px; color:#fff; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; text-align:left; white-space:nowrap; }

.user-group-row {
    cursor:pointer; background:#f7f9fd;
    border-top:1px solid var(--border); border-bottom:1px solid var(--border);
    transition:background .12s;
}
.user-group-row:hover { background:#eef2fb; }
.user-group-row td:first-child { text-align:center; }

.user-group-caret {
    color:var(--accent); font-size:11px;
    transition:transform .2s;
    display:inline-block;
}
.user-group-caret.open { transform:rotate(90deg); }

.user-status-online {
    display:inline-flex; align-items:center; gap:6px;
    background:#e6f9f0; color:#0e7044; border:1px solid #9adec0;
    border-radius:20px; padding:3px 10px; font-size:11px; font-weight:700;
}
.user-status-offline {
    display:inline-flex; align-items:center; gap:6px;
    background:#f5f5f5; color:var(--muted); border:1px solid #ddd;
    border-radius:20px; padding:3px 10px; font-size:11px; font-weight:700;
}
.dot-online {
    width:7px; height:7px; border-radius:50%;
    background:#1baa72; box-shadow:0 0 0 2px rgba(27,170,114,.25);
    flex-shrink:0;
}
.dot-offline {
    width:7px; height:7px; border-radius:50%;
    background:#ccc; flex-shrink:0;
}
.user-name { font-size:13.5px; color:var(--navy); }
.user-sub { font-size:11.5px; color:var(--muted); margin-top:2px; }
.user-sessions-count { font-weight:700; font-family:'Courier New',monospace; color:var(--navy); }

.fee-detail-row { background:#fff; border-bottom:1px solid #f0f2f7; }
.fee-detail-row:hover { background:#fafbff; }
.fee-detail-scope { color:var(--text); font-size:13px; padding-left:38px !important; }
.fee-detail-scope i { color:var(--accent); margin-right:7px; width:14px; text-align:center; }

.ip-badge {
    font-size:11px; font-family:'Courier New',monospace;
    background:#f0f1f5; color:var(--muted); border:1px solid var(--border);
    border-radius:6px; padding:2px 8px;
}
.duration-cell { font-size:12px; color:var(--muted); font-family:'Courier New',monospace; }
.status-pill {
    display:inline-block; font-size:11px; font-weight:700;
    padding:3px 10px; border-radius:20px;
}
.status-online-pill { background:#e6f9f0; color:#0e7044; border:1px solid #9adec0; }
.status-offline-pill { background:#f5f5f5; color:var(--muted); border:1px solid #ddd; }

.group-hidden { display: none !important; }

/* Badge en ligne dans l'en-tête du groupe */
.user-badge-online {
    display:inline-flex; align-items:center; gap:6px;
    background:#e6f9f0; color:#0e7044; border:1px solid #9adec0;
    border-radius:20px; padding:2px 10px; font-size:10px; font-weight:700;
    margin-left:8px;
}
.user-badge-offline {
    display:inline-flex; align-items:center; gap:6px;
    background:#f5f5f5; color:var(--muted); border:1px solid #ddd;
    border-radius:20px; padding:2px 10px; font-size:10px; font-weight:700;
    margin-left:8px;
}
.user-badge-dot {
    width:6px; height:6px; border-radius:50%; flex-shrink:0;
}
.user-badge-dot.online { background:#1baa72; }
.user-badge-dot.offline { background:#ccc; }

.empty-state {
    text-align:center; padding:50px; color:var(--muted);
}
.empty-state i { font-size:34px; display:block; margin-bottom:10px; opacity:.4; }

.action-group { display:flex; gap:6px; justify-content:center; }
.btn-pro {
    display:inline-flex; align-items:center; gap:7px;
    padding:9px 16px; border-radius:7px; font-size:13px; font-weight:600;
    border:none; cursor:pointer; transition:opacity .15s, transform .1s; text-decoration:none;
}
.btn-pro:active { transform:scale(.97); }
.btn-activate   { background:#fff8ec; color:#9a6000; border:1px solid #f0c060; font-size:12px; padding:6px 12px; }
.btn-activate:hover { background:#fff0d0; }
.btn-deactivate { background:#e6f9f0; color:#0e7044; border:1px solid #9adec0; font-size:12px; padding:6px 12px; }
.btn-deactivate:hover { background:#d0f5e6; }
.btn-edit  { background:#eef4ff; color:var(--accent); border:1px solid #c5d5f8; font-size:12px; padding:6px 10px; }
.btn-edit:hover { background:#dde8ff; }
.btn-del   { background:#fff0f0; color:var(--red); border:1px solid #f5b8b8; font-size:12px; padding:6px 10px; }
.btn-del:hover { background:#ffe0e0; }
</style>

<div class="midde_cont">
<div class="container-fluid px-0">

    <div class="page-header">
        <div>
            <h1><i class="fa fa-history" style="color:var(--accent);margin-right:10px;"></i>Historique des connexions</h1>
            <span>Activité et sessions des utilisateurs — <?= count($sessions) ?> session(s) — <?= count($usersGrouped) ?> utilisateur(s)</span>
        </div>
        <button class="btn-pro btn-primary-pro" onclick="window.location.reload();">
            <i class="fa fa-refresh"></i> Actualiser
        </button>
    </div>

    <div class="px-3 px-md-4">
        <?php include_once("alerts.php"); ?>

        <div class="card-pro">
            <div class="card-head">
                <h2>Sessions par utilisateur</h2>
                <span style="font-size:13px;color:var(--muted);">
                    <?= count($usersGrouped) ?> utilisateur(s) · 
                    <?php 
                    $onlineCount = 0;
                    foreach ($usersGrouped as $u) {
                        if ($u['is_online']) $onlineCount++;
                    }
                    echo $onlineCount . ' en ligne';
                    ?>
                </span>
            </div>
            <div style="padding:14px 24px;">
                <input type="text" id="sessionSearch" class="form-control" placeholder="Rechercher un utilisateur ou une adresse IP...">
            </div>
            <div class="table-responsive">
                <table class="fee-table" id="sessionTable">
                    <thead>
                        <tr>
                            <th style="width:30px;"></th>
                            <th>Utilisateur</th>
                            <th>Username</th>
                            <th>Statut</th>
                            <th>Sessions</th>
                            <th style="text-align:center;">Dernière activité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($usersGrouped)): ?>
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <i class="fa fa-inbox"></i>
                                    Aucune session trouvée
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($usersGrouped as $index => $user): 
                                $groupId = 'user-' . $index;
                                $totalSessions = count($user['sessions']);
                                $lastSession = $user['sessions'][0]; // Déjà trié par date desc
                                $searchData = htmlspecialchars(strtolower($user['fname'] . ' ' . $user['lname'] . ' ' . $user['username']));
                            ?>
                                <!-- Ligne d'en-tête de l'utilisateur -->
                                <tr class="user-group-row" data-group="<?= $groupId ?>" data-search="<?= $searchData ?>">
                                    <td>
                                        <i class="fa fa-chevron-right user-group-caret" data-group="<?= $groupId ?>"></i>
                                    </td>
                                    <td>
                                        <strong class="user-name">
                                            <?= htmlspecialchars($user['fname'] . ' ' . $user['lname']) ?>
                                        </strong>
                                        <div class="user-sub"><?= htmlspecialchars($user['sname']) ?></div>
                                    </td>
                                    <td style="font-size:13px;color:var(--muted);">@<?= htmlspecialchars($user['username']) ?></td>
                                    <td>
                                        <?php if ($user['is_online']): ?>
                                            <span class="user-status-online">
                                                <span class="dot-online"></span> En ligne
                                            </span>
                                        <?php else: ?>
                                            <span class="user-status-offline">
                                                <span class="dot-offline"></span> Hors ligne
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="user-sessions-count"><?= $totalSessions ?> session(s)</td>
                                    <td style="text-align:center;font-size:12px;color:var(--muted);">
                                        <?= date("d/m/Y H:i", strtotime($lastSession['login_time'])) ?>
                                    </td>
                                </tr>

                                <!-- Lignes détail des sessions -->
                                <?php foreach ($user['sessions'] as $session): 
                                    $detailSearch = $searchData . ' ' . strtolower($session['ip_address']);
                                ?>
                                    <tr class="fee-detail-row <?= $groupId ?> group-hidden" data-search="<?= htmlspecialchars($detailSearch) ?>">
                                        <td></td>
                                        <td colspan="5" style="padding-left:38px !important;">
                                            <div style="display:flex;align-items:center;gap:15px;flex-wrap:wrap;">
                                                <span style="font-weight:600;color:var(--muted);font-size:11px;min-width:70px;">
                                                    <i class="fa fa-clock-o" style="color:var(--accent);margin-right:5px;"></i>
                                                    Session
                                                </span>
                                                <span class="ip-badge">
                                                    <i class="fa fa-laptop" style="margin-right:5px;"></i>
                                                    <?= htmlspecialchars($session['ip_address']) ?>
                                                </span>
                                                <span style="font-size:12px;color:var(--muted);">
                                                    <i class="fa fa-sign-in" style="color:var(--green);margin-right:3px;"></i>
                                                    <?= date("d/m/Y H:i", strtotime($session['login_time'])) ?>
                                                </span>
                                                <?php if ($session['logout_time']): ?>
                                                    <span style="font-size:12px;color:var(--muted);">
                                                        <i class="fa fa-sign-out" style="color:var(--red);margin-right:3px;"></i>
                                                        <?= date("d/m/Y H:i", strtotime($session['logout_time'])) ?>
                                                    </span>
                                                    <span class="duration-cell">
                                                        <i class="fa fa-hourglass-half" style="margin-right:3px;"></i>
                                                        <?php
                                                        $dur = strtotime($session['logout_time']) - strtotime($session['login_time']);
                                                        echo gmdate("H:i:s", $dur);
                                                        ?>
                                                    </span>
                                                    <span class="status-offline-pill" style="font-size:10px;padding:2px 8px;">
                                                        <i class="fa fa-circle" style="font-size:6px;margin-right:4px;color:#ccc;"></i>
                                                        Terminée
                                                    </span>
                                                <?php else: ?>
                                                    <span class="status-online-pill" style="font-size:10px;padding:2px 8px;">
                                                        <i class="fa fa-circle" style="font-size:6px;margin-right:4px;color:#1baa72;"></i>
                                                        Active
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<script>
$(document).ready(function() {
    // Gestion des clics sur les lignes de groupe
    $('.user-group-row').on('click', function() {
        var groupId = $(this).data('group');
        var caret = $('.user-group-caret[data-group="' + groupId + '"]');
        var detailRows = $('.fee-detail-row.' + groupId);
        
        // Vérifier si le groupe est ouvert
        var isOpen = caret.hasClass('open');
        
        // Basculer l'affichage
        if (isOpen) {
            detailRows.addClass('group-hidden');
            caret.removeClass('open');
        } else {
            detailRows.removeClass('group-hidden');
            caret.addClass('open');
        }
    });
    
    // Recherche
    $('#sessionSearch').on('input', function() {
        var query = $(this).val().trim().toLowerCase();
        
        if (query === '') {
            // Réinitialiser
            $('.user-group-row').show();
            $('.fee-detail-row').addClass('group-hidden');
            $('.user-group-caret').removeClass('open');
            return;
        }
        
        $('.user-group-row').each(function() {
            var groupRow = $(this);
            var groupId = groupRow.data('group');
            var detailRows = $('.fee-detail-row.' + groupId);
            var groupMatch = (groupRow.data('search') || '').includes(query);
            
            var anyDetailMatch = false;
            detailRows.each(function() {
                var match = ($(this).data('search') || '').includes(query);
                if (match) anyDetailMatch = true;
                $(this).toggleClass('group-hidden', !match);
            });
            
            // Afficher ou masquer le groupe
            var showGroup = groupMatch || anyDetailMatch;
            groupRow.toggle(showGroup);
            
            // Ouvrir automatiquement si des détails correspondent
            var caret = $('.user-group-caret[data-group="' + groupId + '"]');
            if (anyDetailMatch && !groupMatch) {
                detailRows.removeClass('group-hidden');
                caret.addClass('open');
            }
        });
    });
});
</script>

<?php include_once("footer.php"); ?>