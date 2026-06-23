<?php
session_start();
$flag = '';
$result = '';
$error = '';

$encoded = base64_encode(base64_encode(base64_encode("Le mot de passe secret est : VAULT_K3Y_2024")));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $soumission = trim($_POST['texte'] ?? '');
    if (strpos($soumission, 'VAULT_K3Y_2024') !== false) {
        $flag = 'FLAG{b4s3_64_d3c0d3d_crypt0v4ult}';
        $_SESSION['base64_done'] = true;
    } else {
        $error = "Pas encore... Continue à décoder !";
        // Aide l'étudiant en décodant une couche
        try {
            $result = base64_decode($soumission);
        } catch (Exception $e) {
            $result = "Erreur de décodage";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>CryptoVault — Base64</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#0a0e1a;color:#e2e8f0;font-family:'Courier New',monospace;padding:2rem;}
.container{max-width:700px;margin:0 auto;}
h1{color:#00ff88;font-size:1.2rem;margin-bottom:0.25rem;}
.subtitle{color:#4a5568;font-size:0.75rem;margin-bottom:2rem;}
.card{background:#0d1117;border:1px solid #1e2a38;padding:1.5rem;margin-bottom:1.5rem;}
.card h2{color:#00ff88;font-size:0.9rem;margin-bottom:1rem;letter-spacing:0.1em;}
.encoded{background:#080b0f;border:1px solid #1e2a38;padding:1rem;font-size:0.78rem;color:#fbbf24;word-break:break-all;line-height:1.8;}
.hint{font-size:0.75rem;color:#4a5568;line-height:1.8;}
.hint strong{color:#00ff88;}
.hint code{background:#080b0f;padding:0.1rem 0.4rem;color:#00ff88;}
.form-group{margin-bottom:1rem;}
label{display:block;font-size:0.72rem;color:#4a5568;margin-bottom:0.4rem;}
input[type=text],textarea{width:100%;background:#080b0f;border:1px solid #1e2a38;color:#e2e8f0;font-family:'Courier New',monospace;font-size:0.82rem;padding:0.7rem;outline:none;}
input:focus,textarea:focus{border-color:#00ff88;}
.btn{width:100%;background:#00ff88;color:#080b0f;font-family:'Courier New',monospace;font-size:0.85rem;font-weight:bold;padding:0.8rem;border:none;cursor:pointer;}
.result{background:#080b0f;border:1px solid #1e2a38;padding:1rem;font-size:0.82rem;color:#e2e8f0;word-break:break-all;margin-bottom:1rem;}
.flag{background:#0a2a1a;border:1px solid #00ff88;color:#00ff88;padding:1rem;font-weight:bold;}
.error{color:#ff3a3a;font-size:0.78rem;margin-bottom:1rem;}
.nav{display:flex;justify-content:space-between;margin-bottom:2rem;}
.nav a{font-size:0.75rem;color:#4a5568;text-decoration:none;}
.nav a:hover{color:#00ff88;}
.steps{display:flex;gap:0.5rem;margin-bottom:1rem;}
.step{background:#080b0f;border:1px solid #1e2a38;padding:0.5rem 1rem;font-size:0.72rem;color:#4a5568;flex:1;text-align:center;}
.step.active{border-color:#00ff88;color:#00ff88;}
</style>
</head>
<body>
<div class="container">
    <div class="nav">
        <a href="caesar.php">← Étape précédente</a>
        <span style="color:#00ff88;font-size:0.75rem;">ÉTAPE 02 / 04</span>
    </div>

    <h1>🔢 ENCODAGE BASE64</h1>
    <div class="subtitle">// Données encodées interceptées — décode couche par couche</div>

    <div class="card">
        <h2>📡 DONNÉES INTERCEPTÉES</h2>
        <div class="encoded"><?= $encoded ?></div>
    </div>

    <div class="card">
        <h2>💡 THÉORIE</h2>
        <div class="hint">
            Base64 encode les données binaires en texte ASCII.<br>
            Ce n'est <strong>pas du chiffrement</strong> — c'est de l'encodage.<br>
            N'importe qui peut décoder du Base64 sans clé.<br><br>
            <strong>Comment décoder :</strong><br>
            En ligne de commande Linux : <code>echo "texte" | base64 -d</code><br>
            Sur le web : base64decode.org<br><br>
            <strong>Indice :</strong> Les données ont été encodées <strong>3 fois</strong>.<br>
            Tu dois décoder 3 fois pour trouver le message original.
        </div>
    </div>

    <div class="card">
        <h2>🔓 SOUMETS LE MESSAGE DÉCODÉ</h2>
        <?php if ($error): ?>
        <div class="error">⚠ <?= $error ?></div>
        <?php endif; ?>
        <?php if ($result): ?>
        <p style="font-size:0.72rem;color:#4a5568;margin-bottom:0.5rem;">Résultat du décodage :</p>
        <div class="result"><?= htmlspecialchars($result) ?></div>
        <?php endif; ?>
        <?php if ($flag): ?>
        <div class="flag">🎉 FLAG : <?= $flag ?></div>
        <p style="margin-top:1rem;font-size:0.75rem;color:#4a5568;">
            Passe à l'étape suivante : <a href="hash.php" style="color:#00ff88;">Hash Cracking →</a>
        </p>
        <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label>TEXTE DÉCODÉ (colle le résultat final)</label>
                <input type="text" name="texte" placeholder="Le mot de passe secret est : ..." />
            </div>
            <button type="submit" class="btn">VALIDER →</button>
        </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
