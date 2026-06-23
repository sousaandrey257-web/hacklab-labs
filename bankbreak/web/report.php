<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$submitted = false;
$final_flag = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report = $_POST['report'] ?? '';
    $vulns = $_POST['vulns'] ?? [];
    
    // Vérifie que le rapport est complet
    $required_vulns = ['sqli', 'jwt', 'ssh', 'suid'];
    $found = array_intersect($required_vulns, $vulns);
    
    if (count($found) >= 3 && strlen($report) > 200) {
        $submitted = true;
        $final_flag = 'FLAG{r3d_t34m_r3p0rt_b4nkbr34k_m1ss10n_c0mpl3t3}';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>BankBreak — Rapport Pentest</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#0a0e1a;color:#e2e8f0;font-family:'Courier New',monospace;padding:2rem;}
.container{max-width:800px;margin:0 auto;}
h1{color:#00aaff;margin-bottom:0.5rem;font-size:1.4rem;}
.subtitle{color:#4a6fa5;font-size:0.8rem;margin-bottom:2rem;}
.card{background:#0d1117;border:1px solid #1e3a5f;padding:1.5rem;margin-bottom:1.5rem;}
.card h2{color:#00aaff;font-size:1rem;margin-bottom:1rem;}
.form-group{margin-bottom:1rem;}
label{display:block;font-size:0.72rem;color:#4a6fa5;margin-bottom:0.4rem;letter-spacing:0.1em;}
textarea{width:100%;background:#080b0f;border:1px solid #1e3a5f;color:#e2e8f0;font-family:'Courier New',monospace;font-size:0.82rem;padding:0.7rem;outline:none;resize:vertical;min-height:200px;}
textarea:focus{border-color:#00aaff;}
.checkbox-group{display:flex;flex-direction:column;gap:0.5rem;}
.checkbox-item{display:flex;align-items:center;gap:0.75rem;font-size:0.82rem;color:#e2e8f0;}
.checkbox-item input{width:16px;height:16px;cursor:pointer;}
.btn{background:#00aaff;color:#080b0f;font-family:'Courier New',monospace;font-size:0.85rem;font-weight:bold;padding:0.8rem 2rem;border:none;cursor:pointer;letter-spacing:0.1em;width:100%;}
.btn:hover{background:#0088cc;}
.success{background:#0a2a1a;border:1px solid #00ff88;color:#00ff88;padding:1.5rem;margin-bottom:1.5rem;}
.success h2{font-size:1rem;margin-bottom:0.75rem;}
.flag{font-size:1rem;font-weight:bold;background:#080b0f;padding:0.75rem;margin-top:0.75rem;border:1px solid #00ff88;}
.template{background:#080b0f;border:1px solid #1e3a5f;padding:1rem;font-size:0.75rem;color:#4a6fa5;margin-bottom:1rem;line-height:1.8;}
.template h3{color:#00aaff;margin-bottom:0.5rem;font-size:0.8rem;}
</style>
</head>
<body>
<div class="container">
    <h1>📋 RAPPORT DE PENTEST — BREAKBANK</h1>
    <div class="subtitle">Étape finale — Documente tes découvertes comme un vrai red teamer</div>

    <?php if ($submitted): ?>
    <div class="success">
        <h2>🎉 MISSION ACCOMPLIE !</h2>
        <p>Excellent rapport ! Tu as documenté toutes les vulnérabilités découvertes.</p>
        <p>C'est exactement ce qu'un client attend d'un vrai pentest professionnel.</p>
        <div class="flag">FLAG FINAL : <?= $final_flag ?></div>
        <p style="margin-top:1rem;font-size:0.78rem;">
            🏆 Tu as complété la mission BankBreak !<br>
            Soumets ce flag sur HackLab pour débloquer la prochaine mission.
        </p>
    </div>
    <?php endif; ?>

    <div class="card">
        <h2>📌 TEMPLATE DE RAPPORT</h2>
        <div class="template">
            <h3>Structure recommandée :</h3>
            1. RÉSUMÉ EXÉCUTIF — Vue d'ensemble pour le management<br>
            2. MÉTHODOLOGIE — Comment tu as conduit le pentest<br>
            3. VULNÉRABILITÉS TROUVÉES — Description technique de chaque faille<br>
            4. IMPACT — Quel est le risque pour l'entreprise<br>
            5. RECOMMANDATIONS — Comment corriger chaque vulnérabilité<br>
            6. CONCLUSION — Niveau de sécurité global
        </div>
    </div>

    <form method="POST">
        <div class="card">
            <h2>✅ VULNÉRABILITÉS DÉCOUVERTES</h2>
            <p style="font-size:0.78rem;color:#4a6fa5;margin-bottom:1rem;">Coche toutes les vulnérabilités que tu as trouvées :</p>
            <div class="checkbox-group">
                <label class="checkbox-item">
                    <input type="checkbox" name="vulns[]" value="sqli">
                    SQL Injection sur le portail d'authentification
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="vulns[]" value="jwt">
                    JWT Bypass sur l'API interne (algorithme none)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="vulns[]" value="ssh">
                    Mot de passe SSH faible (banking123)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="vulns[]" value="suid">
                    Privilege Escalation via binaire SUID mal configuré
                </label>
            </div>
        </div>

        <div class="card">
            <h2>📝 TON RAPPORT</h2>
            <div class="form-group">
                <label>RÉDIGE TON RAPPORT COMPLET (min. 200 caractères)</label>
                <textarea name="report" placeholder="1. RÉSUMÉ EXÉCUTIF&#10;Durant cette mission de pentest sur l'infrastructure de BreakBank, j'ai découvert plusieurs vulnérabilités critiques...&#10;&#10;2. VULNÉRABILITÉS&#10;...&#10;&#10;3. RECOMMANDATIONS&#10;..."></textarea>
            </div>
        </div>

        <button type="submit" class="btn">SOUMETTRE LE RAPPORT →</button>
    </form>
</div>
</body>
</html>
