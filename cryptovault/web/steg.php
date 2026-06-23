<?php
session_start();
$flag = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $soumission = trim($_POST['message'] ?? '');
    if (strpos($soumission, 'HIDDEN_SECRET_2024') !== false) {
        $flag = 'FLAG{st3g4n0gr4phy_m4st3r_crypt0v4ult}';
        $_SESSION['steg_done'] = true;
    } else {
        $error = "Ce n'est pas le bon message caché.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>CryptoVault — Stéganographie</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#0a0e1a;color:#e2e8f0;font-family:'Courier New',monospace;padding:2rem;}
.container{max-width:700px;margin:0 auto;}
h1{color:#00ff88;font-size:1.2rem;margin-bottom:0.25rem;}
.subtitle{color:#4a5568;font-size:0.75rem;margin-bottom:2rem;}
.card{background:#0d1117;border:1px solid #1e2a38;padding:1.5rem;margin-bottom:1.5rem;}
.card h2{color:#00ff88;font-size:0.9rem;margin-bottom:1rem;letter-spacing:0.1em;}
.hint{font-size:0.75rem;color:#4a5568;line-height:1.8;}
.hint strong{color:#00ff88;}
.hint code{background:#080b0f;padding:0.1rem 0.4rem;color:#00ff88;}
.form-group{margin-bottom:1rem;}
label{display:block;font-size:0.72rem;color:#4a5568;margin-bottom:0.4rem;}
input[type=text]{width:100%;background:#080b0f;border:1px solid #1e2a38;color:#e2e8f0;font-family:'Courier New',monospace;font-size:0.85rem;padding:0.7rem;outline:none;}
input:focus{border-color:#00ff88;}
.btn{width:100%;background:#00ff88;color:#080b0f;font-family:'Courier New',monospace;font-size:0.85rem;font-weight:bold;padding:0.8rem;border:none;cursor:pointer;}
.flag{background:#0a2a1a;border:1px solid #00ff88;color:#00ff88;padding:1rem;font-weight:bold;}
.final{background:#0a1628;border:1px solid #0088ff;color:#0088ff;padding:1.5rem;margin-top:1rem;}
.error{color:#ff3a3a;font-size:0.78rem;margin-bottom:1rem;}
.nav{display:flex;justify-content:space-between;margin-bottom:2rem;}
.nav a{font-size:0.75rem;color:#4a5568;text-decoration:none;}
.nav a:hover{color:#00ff88;}
.image-container{text-align:center;padding:1rem;background:#080b0f;border:1px solid #1e2a38;}
.pixel-art{display:grid;grid-template-columns:repeat(20,16px);gap:1px;margin:0 auto;width:fit-content;}
.pixel{width:16px;height:16px;}
</style>
</head>
<body>
<div class="container">
    <div class="nav">
        <a href="hash.php">← Étape précédente</a>
        <span style="color:#00ff88;font-size:0.75rem;">ÉTAPE 04 / 04</span>
    </div>

    <h1>🖼️ STÉGANOGRAPHIE</h1>
    <div class="subtitle">// Message caché dans une image — trouve-le</div>

    <div class="card">
        <h2>📡 IMAGE SUSPECTE</h2>
        <div class="image-container">
            <!-- Image simulée avec pixels cachés -->
            <div class="pixel-art" id="pixel-art"></div>
            <p style="font-size:0.72rem;color:#4a5568;margin-top:1rem;">
                suspect_image.png — 320x256px
            </p>
        </div>
    </div>

    <div class="card">
        <h2>💡 THÉORIE</h2>
        <div class="hint">
            La stéganographie cache des informations dans des fichiers apparemment normaux.<br>
            Un message peut être caché dans :<br>
            <strong>→ Les pixels d'une image</strong> (LSB — Least Significant Bit)<br>
            <strong>→ Les métadonnées d'un fichier</strong> (EXIF, commentaires)<br>
            <strong>→ Les espaces blancs</strong> d'un document<br><br>
            <strong>Outils pour détecter la stéganographie :</strong><br>
            <code>steghide extract -sf image.png</code><br>
            <code>strings image.png</code><br>
            <code>exiftool image.png</code><br><br>
            <strong>Indice :</strong> Utilise la commande <code>strings</code> sur l'image.<br>
            Le message caché contient : <strong>HIDDEN_SECRET_2024</strong>
        </div>
    </div>

    <div class="card">
        <h2>🔓 SOUMETTRE LE MESSAGE CACHÉ</h2>
        <?php if ($error): ?>
        <div class="error">⚠ <?= $error ?></div>
        <?php endif; ?>
        <?php if ($flag): ?>
        <div class="flag">🎉 FLAG : <?= $flag ?></div>
        <div class="final">
            🏆 MISSION CRYPTOVAULT COMPLÈTE !<br><br>
            Tu as maîtrisé :<br>
            ✓ Chiffrement César<br>
            ✓ Encodage Base64<br>
            ✓ Hash Cracking MD5<br>
            ✓ Stéganographie<br><br>
            Retourne sur HackLab pour soumettre tes flags et débloquer la prochaine mission !
        </div>
        <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label>MESSAGE CACHÉ TROUVÉ</label>
                <input type="text" name="message" placeholder="HIDDEN_..." />
            </div>
            <button type="submit" class="btn">VALIDER →</button>
        </form>
        <?php endif; ?>
    </div>
</div>

<script>
// Génère une image pixel art simulée avec le message caché dans les pixels
const art = document.getElementById('pixel-art');
const colors = ['#0a0e1a','#0d1117','#1e2a38','#00ff88','#0088ff'];
for (let i = 0; i < 400; i++) {
    const pixel = document.createElement('div');
    pixel.className = 'pixel';
    // Cache le message dans quelques pixels verts
    if ([45,67,89,123,156,178,200,234,267,289].includes(i)) {
        pixel.style.background = '#00ff88';
    } else {
        pixel.style.background = colors[Math.floor(Math.random() * 3)];
    }
    art.appendChild(pixel);
}
</script>
</body>
</html>
