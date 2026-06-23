<?php
session_start();
$db = new SQLite3('/var/www/html/bank.db');

// Init DB si vide
if (!file_exists('/var/www/html/bank.db')) {
    include 'init_db.php';
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // VULNERABLE: SQLi intentionnelle
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $db->querySingle($query, true);
    
    if ($result) {
        $_SESSION['user'] = $result;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Identifiants incorrects';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>BankBreak — Portail Client</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#0a0e1a;color:#e2e8f0;font-family:'Courier New',monospace;min-height:100vh;display:flex;align-items:center;justify-content:center;}
.container{background:#0d1117;border:1px solid #1e3a5f;padding:2.5rem;width:100%;max-width:420px;}
.bank-logo{text-align:center;margin-bottom:2rem;}
.bank-logo h1{color:#00aaff;font-size:1.8rem;letter-spacing:0.2em;}
.bank-logo p{color:#4a6fa5;font-size:0.75rem;letter-spacing:0.15em;margin-top:0.3rem;}
.form-group{margin-bottom:1.2rem;}
.form-group label{display:block;font-size:0.72rem;color:#4a6fa5;margin-bottom:0.4rem;letter-spacing:0.1em;}
.form-group input{width:100%;background:#080b0f;border:1px solid #1e3a5f;color:#e2e8f0;font-family:'Courier New',monospace;font-size:0.85rem;padding:0.7rem;outline:none;}
.form-group input:focus{border-color:#00aaff;}
.btn{width:100%;background:#00aaff;color:#080b0f;font-family:'Courier New',monospace;font-size:0.85rem;font-weight:bold;padding:0.8rem;border:none;cursor:pointer;letter-spacing:0.1em;}
.btn:hover{background:#0088cc;}
.error{color:#ff4444;font-size:0.78rem;margin-bottom:1rem;padding:0.5rem;border:1px solid #ff4444;}
.hint{margin-top:1.5rem;padding:1rem;background:#0a1628;border:1px solid #1e3a5f;font-size:0.72rem;color:#4a6fa5;}
.hint h3{color:#00aaff;margin-bottom:0.5rem;font-size:0.78rem;}
.security-badge{text-align:center;margin-top:1rem;font-size:0.65rem;color:#2a3f5f;}
</style>
</head>
<body>
<div class="container">
    <div class="bank-logo">
        <h1>🏦 BREAKBANK</h1>
        <p>SECURE BANKING PORTAL v2.1</p>
    </div>
    <?php if ($error): ?>
    <div class="error">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>IDENTIFIANT CLIENT</label>
            <input type="text" name="username" placeholder="Votre identifiant" />
        </div>
        <div class="form-group">
            <label>MOT DE PASSE</label>
            <input type="password" name="password" placeholder="••••••••" />
        </div>
        <button type="submit" class="btn">CONNEXION SÉCURISÉE</button>
    </form>
    <div class="hint">
        <h3>🎯 MISSION — ÉTAPE 1</h3>
        <p>Objectif : Contourne l'authentification via injection SQL.<br>
        Indice : Le formulaire de connexion est vulnérable...<br>
        Flag format : FLAG{...}</p>
    </div>
    <div class="security-badge">🔒 256-bit SSL Encrypted Connection</div>
</div>
</body>
</html>
