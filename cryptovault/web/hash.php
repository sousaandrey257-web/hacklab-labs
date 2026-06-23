<?php
session_start();
$flag = '';
$error = '';

// Hash MD5 de "password123"
$hash = "482c811da5d5b4bc6d497ffa98491e38";
$bon_mot = "password123";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $soumission = trim($_POST['password'] ?? '');
    if (md5($soumission) === $hash) {
        $flag = 'FLAG{md5_h4sh_cr4ck3d_crypt0v4ult}';
        $_SESSION['hash_done'] = true;
    } else {
        $error = "Mauvais mot de passe — le hash ne correspond pas.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>CryptoVault — Hash Cracking</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#0a0e1a;color:#e2e8f0;font-family:'Courier New',monospace;padding:2rem;}
.container{max-width:700px;margin:0 auto;}
h1{color:#00ff88;font-size:1.2rem;margin-bottom:0.25rem;}
.subtitle{color:#4a5568;font-size:0.75rem;margin-bottom:2rem;}
.card{background:#0d1117;border:1px solid #1e2a38;padding:1.5rem;margin-bottom:1.5rem;}
.card h2{color:#00ff88;font-size:0.9rem;margin-bottom:1rem;letter-spacing:0.1em;}
.hash{background:#080b0f;border:1px solid #1e2a38;padding:1rem;font-size:0.85rem;color:#fbbf24;word-break:break-all;}
.hint{font-size:0.75rem;color:#4a5568;line-height:1.8;}
.hint strong{color:#00ff88;}
.hint code{background:#080b0f;padding:0.1rem 0.4rem;color:#00ff88;}
.form-group{margin-bottom:1rem;}
label{display:block;font-size:0.72rem;color:#4a5568;margin-bottom:0.4rem;}
input[type=text]{width:100%;background:#080b0f;border:1px solid #1e2a38;color:#e2e8f0;font-family:'Courier New',monospace;font-size:0.85rem;padding:0.7rem;outline:none;}
input:focus{border-color:#00ff88;}
.btn{width:100%;background:#00ff88;color:#080b0f;font-family:'Courier New',monospace;font-size:0.85rem;font-weight:bold;padding:0.8rem;border:none;cursor:pointer;}
.flag{background:#0a2a1a;border:1px solid #00ff88;color:#00ff88;padding:1rem;font-weight:bold;}
.error{color:#ff3a3a;font-size:0.78rem;margin-bottom:1rem;}
.nav{display:flex;justify-content:space-between;margin-bottom:2rem;}
.nav a{font-size:0.75rem;color:#4a5568;text-decoration:none;}
.nav a:hover{color:#00ff88;}
.wordlist{background:#080b0f;border:1px solid #1e2a38;padding:1rem;font-size:0.72rem;color:#4a5568;line-height:2;}
</style>
</head>
<body>
<div class="container">
    <div class="nav">
        <a href="base64.php">← Étape précédente</a>
        <span style="color:#00ff88;font-size:0.75rem;">ÉTAPE 03 / 04</span>
    </div>

    <h1>🔑 HASH CRACKING MD5</h1>
    <div class="subtitle">// Hash intercepté — trouve le mot de passe original</div>

    <div class="card">
        <h2>📡 HASH INTERCEPTÉ</h2>
        <div class="hash"><?= $hash ?></div>
    </div>

    <div class="card">
        <h2>💡 THÉORIE</h2>
        <div class="hint">
            MD5 est une fonction de hachage — elle transforme un texte en une empreinte fixe.<br>
            <strong>MD5 est irréversible</strong> — on ne peut pas décoder un hash directement.<br><br>
            <strong>Méthodes pour cracker un hash MD5 :</strong><br>
            1. <strong>Dictionnaire</strong> : tester des mots de passe courants<br>
            2. <strong>Rainbow tables</strong> : bases de données de hash précalculés<br>
            3. <strong>Sites en ligne</strong> : crackstation.net, hashes.com<br><br>
            <strong>Indice :</strong> C'est un mot de passe très courant...<br>
            Essaie sur <code>crackstation.net</code> ou teste la wordlist ci-dessous.
        </div>
    </div>

    <div class="card">
        <h2>📋 WORDLIST COURANTE</h2>
        <div class="wordlist">
            123456 · password · 123456789 · 12345678 · 12345<br>
            password123 · admin · letmein · qwerty · abc123<br>
            monkey · master · dragon · 111111 · baseball
        </div>
    </div>

    <div class="card">
        <h2>🔓 SOUMETTRE LE MOT DE PASSE</h2>
        <?php if ($error): ?>
        <div class="error">⚠ <?= $error ?></div>
        <?php endif; ?>
        <?php if ($flag): ?>
        <div class="flag">🎉 FLAG : <?= $flag ?></div>
        <p style="margin-top:1rem;font-size:0.75rem;color:#4a5568;">
            Dernière étape : <a href="steg.php" style="color:#00ff88;">Stéganographie →</a>
        </p>
        <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label>MOT DE PASSE ORIGINAL</label>
                <input type="text" name="password" placeholder="Tape le mot de passe en clair..." />
            </div>
            <button type="submit" class="btn">VALIDER →</button>
        </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
