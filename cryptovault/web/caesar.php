<?php
session_start();
$flag = '';
$result = '';
$error = '';

$message_chiffre = "UNAQNL ZNNGVA WR PBZZRGGENH HAR NGGNDHR FHE YR FREIZRHE QR CEBQHPGVBA YR ZBG QR CNFFR NFG : PELFGNY";
$bonne_cle = 13;
$bon_texte = "SUNDAY MORNING I WILL COMMIT AN ATTACK ON THE PRODUCTION SERVER THE PASSWORD IS : CRYSTAL";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cle = intval($_POST['cle'] ?? 0);
    $soumission = strtoupper(trim($_POST['texte'] ?? ''));

    // Déchiffre avec la clé donnée
    $decode = '';
    for ($i = 0; $i < strlen($message_chiffre); $i++) {
        $c = $message_chiffre[$i];
        if (ctype_alpha($c)) {
            $decode .= chr((ord($c) - ord('A') - $cle + 26) % 26 + ord('A'));
        } else {
            $decode .= $c;
        }
    }
    $result = $decode;

    if ($cle === $bonne_cle) {
        $flag = 'FLAG{c4354r_c1ph3r_cr4ck3d_crypt0v4ult}';
        $_SESSION['caesar_done'] = true;
    } else {
        $error = "Mauvaise clé — le message déchiffré ne fait pas sens.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>CryptoVault — César</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#0a0e1a;color:#e2e8f0;font-family:'Courier New',monospace;padding:2rem;}
.container{max-width:700px;margin:0 auto;}
h1{color:#00ff88;font-size:1.2rem;margin-bottom:0.25rem;}
.subtitle{color:#4a5568;font-size:0.75rem;margin-bottom:2rem;}
.card{background:#0d1117;border:1px solid #1e2a38;padding:1.5rem;margin-bottom:1.5rem;}
.card h2{color:#00ff88;font-size:0.9rem;margin-bottom:1rem;letter-spacing:0.1em;}
.intercepted{background:#080b0f;border:1px solid #1e2a38;padding:1rem;font-size:0.85rem;color:#fbbf24;letter-spacing:0.05em;word-break:break-all;line-height:1.8;}
.hint{font-size:0.75rem;color:#4a5568;line-height:1.8;}
.hint strong{color:#00ff88;}
.form-group{margin-bottom:1rem;}
label{display:block;font-size:0.72rem;color:#4a5568;margin-bottom:0.4rem;letter-spacing:0.1em;}
input[type=number],input[type=text]{width:100%;background:#080b0f;border:1px solid #1e2a38;color:#e2e8f0;font-family:'Courier New',monospace;font-size:0.85rem;padding:0.7rem;outline:none;}
input:focus{border-color:#00ff88;}
.btn{width:100%;background:#00ff88;color:#080b0f;font-family:'Courier New',monospace;font-size:0.85rem;font-weight:bold;padding:0.8rem;border:none;cursor:pointer;letter-spacing:0.1em;}
.result{background:#080b0f;border:1px solid #1e2a38;padding:1rem;font-size:0.85rem;color:#e2e8f0;word-break:break-all;line-height:1.8;margin-bottom:1rem;}
.flag{background:#0a2a1a;border:1px solid #00ff88;color:#00ff88;padding:1rem;font-size:0.9rem;font-weight:bold;}
.error{color:#ff3a3a;font-size:0.78rem;margin-bottom:1rem;}
.nav{display:flex;justify-content:space-between;margin-bottom:2rem;}
.nav a{font-size:0.75rem;color:#4a5568;text-decoration:none;}
.nav a:hover{color:#00ff88;}
.alphabet{display:grid;grid-template-columns:repeat(13,1fr);gap:2px;margin-top:1rem;}
.letter{background:#080b0f;border:1px solid #1e2a38;padding:0.25rem;text-align:center;font-size:0.65rem;}
.letter .orig{color:#4a5568;}
.letter .shift{color:#00ff88;}
</style>
</head>
<body>
<div class="container">
    <div class="nav">
        <a href="index.php">← Retour aux missions</a>
        <span style="color:#00ff88;font-size:0.75rem;">ÉTAPE 01 / 04</span>
    </div>

    <h1>🔤 CHIFFREMENT CÉSAR</h1>
    <div class="subtitle">// Message intercepté — déchiffre-le</div>

    <div class="card">
        <h2>📡 MESSAGE INTERCEPTÉ</h2>
        <div class="intercepted"><?= $message_chiffre ?></div>
    </div>

    <div class="card">
        <h2>💡 THÉORIE</h2>
        <div class="hint">
            Le chiffrement César décale chaque lettre de l'alphabet d'un nombre fixe de positions.<br><br>
            <strong>Exemple avec clé = 3 :</strong><br>
            A → D, B → E, C → F, ..., Z → C<br><br>
            Pour déchiffrer : décale dans l'autre sens.<br>
            Si le texte chiffré a <strong>A</strong> et la clé est <strong>3</strong>, le texte original est <strong>X</strong>.<br><br>
            <strong>Astuce :</strong> Essaie toutes les clés de 1 à 25. Le bon texte sera lisible en anglais ou français.
        </div>
    </div>

    <div class="card">
        <h2>🔓 DÉCHIFFREMENT</h2>
        <?php if ($error): ?>
        <div class="error">⚠ <?= $error ?></div>
        <?php endif; ?>
        <?php if ($result): ?>
        <div class="result"><?= htmlspecialchars($result) ?></div>
        <?php endif; ?>
        <?php if ($flag): ?>
        <div class="flag">🎉 FLAG : <?= $flag ?></div>
        <p style="margin-top:1rem;font-size:0.75rem;color:#4a5568;">
            Passe à l'étape suivante : <a href="base64.php" style="color:#00ff88;">Encodage Base64 →</a>
        </p>
        <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label>CLÉ DE ROTATION (1-25)</label>
                <input type="number" name="cle" min="1" max="25" placeholder="Ex: 13" value="<?= $_POST['cle'] ?? '' ?>" />
            </div>
            <button type="submit" class="btn">DÉCHIFFRER →</button>
        </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
