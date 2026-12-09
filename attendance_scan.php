<?php
session_start();
require_once("permission.php");
protectPage(['DD','attendance']);
require_once("config.php");
include_once("head.php");
?>

<style>
:root {
    --navy:#1a2744; --accent:#2f6de1; --green:#1baa72; --red:#e03a3a;
    --surface:#f5f7fb; --card:#fff; --border:#dde3ef; --text:#1c2333; --muted:#6b7694; --radius:14px;
}
.midde_cont { background:var(--surface); min-height:100vh; }

.scan-wrap { max-width:520px; margin:40px auto; padding:0 16px; }

.scan-card {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 8px 40px rgba(26,39,68,.1); text-align:center;
}

.scan-header {
    background:linear-gradient(135deg,var(--navy) 0%,#2d4a9e 100%);
    padding:32px 24px;
}
.scan-header img { height:48px; width:auto; filter:brightness(0) invert(1); opacity:.92; margin-bottom:14px; }
.scan-header h2 { color:#fff; font-size:17px; font-weight:800; margin:0 0 4px; }
.scan-header p { color:rgba(255,255,255,.6); font-size:12.5px; margin:0; }

.scan-body { padding:40px 28px; }

.scan-circle {
    width:120px; height:120px; border-radius:50%;
    background:#eef4ff; display:flex; align-items:center; justify-content:center;
    margin:0 auto 24px; position:relative;
}
.scan-circle i { font-size:46px; color:var(--accent); }
.scan-pulse {
    position:absolute; inset:0; border-radius:50%;
    border:2px solid var(--accent);
    animation:pulse 1.8s ease-out infinite;
}
@keyframes pulse { 0%{transform:scale(1);opacity:.6;} 100%{transform:scale(1.4);opacity:0;} }

.scan-instruction { font-size:14px; color:var(--muted); margin-bottom:6px; }
.scan-instruction strong { color:var(--navy); }

#rfidInput { position:absolute; left:-9999px; opacity:0; }

.scan-status {
    display:inline-flex; align-items:center; gap:8px;
    font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.6px;
    color:var(--green); margin-top:16px;
}
.scan-status .dot {
    width:8px; height:8px; border-radius:50%; background:var(--green);
    box-shadow:0 0 0 3px rgba(27,170,114,.2);
    animation:blink 1.5s ease-in-out infinite;
}
@keyframes blink { 0%,100%{opacity:1;} 50%{opacity:.3;} }

#scanResult { margin-top:24px; }
.result-card {
    border:1px solid var(--border); border-radius:var(--radius);
    padding:24px; text-align:center;
    animation:fadeIn .35s ease both;
}
@keyframes fadeIn { from{opacity:0;transform:translateY(10px);} to{opacity:1;transform:translateY(0);} }
.result-card.success { border-color:#9adec0; background:#f4fdf9; }
.result-card.error   { border-color:#f5b8b8; background:#fff5f5; }

.result-photo {
    width:90px; height:90px; border-radius:50%;
    object-fit:cover; border:3px solid #fff;
    box-shadow:0 4px 16px rgba(26,39,68,.15); margin:0 auto 14px;
}
.result-name { font-size:17px; font-weight:800; color:var(--navy); margin:0 0 4px; }
.result-meta { font-size:13px; color:var(--muted); margin:0 0 2px; }
.result-badge {
    display:inline-flex; align-items:center; gap:6px;
    margin-top:10px; padding:5px 14px; border-radius:20px;
    font-size:12px; font-weight:700;
}
.result-badge.ok { background:#e6f9f0; color:#0e7044; }
.error-text { color:var(--red); font-weight:700; font-size:14px; margin:0; }
.loading-text { color:var(--muted); font-size:13px; }
</style>

<div class="midde_cont">
    <div class="scan-wrap">
        <div class="scan-card" id="scanContainer">

            <div class="scan-header">
                <img src="images/logo/logo_black.png" alt="Logo">
                <h2>Scanner de présence</h2>
                <p>Institut de Goma — Présence quotidienne</p>
            </div>

            <div class="scan-body">
                <div class="scan-circle">
                    <div class="scan-pulse"></div>
                    <i class="fa fa-id-card"></i>
                </div>

                <p class="scan-instruction">
                    Approchez la <strong>carte d'élève</strong> du lecteur
                </p>
                <p class="scan-instruction" style="font-size:12px;">
                    La présence sera enregistrée automatiquement
                </p>

                <input type="text" id="rfidInput" autofocus required>

                <div class="scan-status">
                    <span class="dot"></span> En attente de scan…
                </div>

                <div id="scanResult"></div>
            </div>

        </div>
    </div>
</div>

<script>
function playBeep(type = 'success') {
    try {
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        const audioCtx = new AudioContext();
        if (audioCtx.state === 'suspended') audioCtx.resume();

        if (type === 'success') {
            const now = audioCtx.currentTime;

            const osc1 = audioCtx.createOscillator();
            const gain1 = audioCtx.createGain();
            osc1.connect(gain1); gain1.connect(audioCtx.destination);
            osc1.type = 'square';
            osc1.frequency.setValueAtTime(1000, now);
            gain1.gain.setValueAtTime(1.5, now);
            gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.5);
            osc1.start(now); osc1.stop(now + 0.5);

            const osc2 = audioCtx.createOscillator();
            const gain2 = audioCtx.createGain();
            osc2.connect(gain2); gain2.connect(audioCtx.destination);
            osc2.type = 'square';
            osc2.frequency.setValueAtTime(1000, now + 0.8);
            gain2.gain.setValueAtTime(1.5, now + 0.8);
            gain2.gain.exponentialRampToValueAtTime(0.001, now + 1.3);
            osc2.start(now + 0.8); osc2.stop(now + 1.3);

        } else {
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.connect(gain); gain.connect(audioCtx.destination);
            osc.type = 'square';
            osc.frequency.setValueAtTime(250, audioCtx.currentTime);
            gain.gain.setValueAtTime(1.5, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 1);
            osc.start(audioCtx.currentTime); osc.stop(audioCtx.currentTime + 1);
        }
    } catch (e) { console.log("Erreur audio:", e); }
}

const resultDiv = document.getElementById('scanResult');
const input = document.getElementById('rfidInput');

input.focus();
input.addEventListener('keypress', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        let rfid = input.value.trim();
        if (rfid === '') return;

        resultDiv.innerHTML = '<p class="loading-text">Vérification en cours…</p>';

        fetch('attendance_ajax.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'rfid=' + encodeURIComponent(rfid)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                playBeep('success');
                resultDiv.innerHTML = `
                    <div class="result-card success">
                        <img src="images/student/${data.student.image}" class="result-photo" alt="Photo">
                        <div class="result-name">${data.student.fname} ${data.student.lname}</div>
                        <div class="result-meta">Matricule : ${data.student.matricule}</div>
                        <div class="result-meta">${data.student.class} — ${data.student.option_name}</div>
                        <span class="result-badge ok"><i class="fa fa-check"></i> Présence enregistrée</span>
                    </div>`;
            } else {
                playBeep('error');
                resultDiv.innerHTML = `
                    <div class="result-card error">
                        <p class="error-text"><i class="fa fa-times-circle"></i> ${data.message}</p>
                    </div>`;
            }
            input.value = '';
            input.focus();
            setTimeout(() => { resultDiv.innerHTML = ''; }, 3000);
        })
        .catch(err => {
            console.error(err);
            resultDiv.innerHTML = `<div class="result-card error"><p class="error-text">Erreur serveur. Vérifiez la console.</p></div>`;
            input.value = '';
            input.focus();
        });
    }
});
</script>

<?php include_once("footer.php"); ?>