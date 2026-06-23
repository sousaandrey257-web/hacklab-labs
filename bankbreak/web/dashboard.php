<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
$user = $_SESSION['user'];
$db = new SQLite3('/var/www/html/bank.db');

// Récupère le flag étape 1 si admin
$flag1 = '';
if ($user['role'] === 'admin') {
    $flag = $db->querySingle("SELECT value FROM flags WHERE name='step1'", true);
    $flag1 = $flag['value'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>BankBreak — Dashboard</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#0a0e1a;color:#e2e8f0;font-family:'Courier New',monospace;}
.navbar{background:#0d1117;border-bottom:1px solid #1e3a5f;padding:1rem 2rem;display:flex;justify-content:space-between;align-items:center;}
.navbar h1{color:#00aaff;font-size:1rem;letter-spacing:0.2em;}
.navbar .user{font-size:0.78rem;color:#4a6fa5;}
.navbar .logout{color:#ff4444;text-decoration:none;font-size:0.75rem;margin-left:1rem;}
.container{max-width:900px;margin:2rem auto;padding:0 1rem;}
.alert-success{background:#0a2a1a;border:1px solid #00ff88;color:#00ff88;padding:1rem;margin-bottom:1.5rem;font-size:0.85rem;}
.alert-info{background:#0a1628;border:1px solid #00aaff;color:#00aaff;padding:1rem;margin-bottom:1.5rem;font-size:0.85rem;}
.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:#1e3a5f;margin-bottom:2rem;}
.card{background:#0d1117;padding:1.5rem;}
.card-label{font-size:0.68rem;color:#4a6fa5;letter-spacing:0.1em;margin-bottom:0.5rem;}
.card-val{font-size:1.6rem;font-weight:bold;color:#00aaff;}
.card-sub{font-size:0.68rem;color:#4a6fa5;margin-top:0.25rem;}
.section-title{font-size:0.75rem;color:#4a6fa5;letter-spacing:0.15em;margin-bottom:1rem;padding-bottom:0.5rem;border-bottom:1px solid #1e3a5f;}
.table{width:100%;border-collapse:collapse;margin-bottom:2rem;}
.table th{font-size:0.65rem;color:#4a6fa5;letter-spacing:0.1em;padding:0.75rem;text-align:left;border-bottom:1px solid #1e3a5f;}
.table td{font-size:0.78rem;padding:0.75rem;border-bottom:1px solid #0d1a2a;}
.badge-credit{color:#00ff88;}
.badge-debit{color:#ff4444;}
.next-step{background:#0a1628;border:1px solid #1e3a5f;padding:1.5rem;margin-top:1rem;}
.next-step h3{color:#00aaff;font-size:0.85rem;margin-bottom:0.75rem;}
.next-step p{font-size:0.78rem;color:#4a6fa5;line-height:1.7;}
.next-step code{color:#00ff88;background:#080b0f;padding:0.1rem 0.4rem;}
</style>
</head>
<body>
<div class="navbar">
    <h1>🏦 BREAKBANK</h1>
    <div>
        <span class="user">Connecté : <?= htmlspecialchars($user['username']) ?> (<?= $user['role'] ?>)</span>
        <a href="logout.php" class="logout">DÉCONNEXION</a>
    </div>
</div>
<div class="container">

    <?php if ($flag1): ?>
    <div class="alert-success">
        🎉 FÉLICITATIONS ! Tu as bypasse l'authentification via SQLi !<br>
        FLAG ÉTAPE 1 : <strong><?= $flag1 ?></strong><br>
        <small>Soumets ce flag sur HackLab, puis passe à l'étape 2.</small>
    </div>
    <?php else: ?>
    <div class="alert-info">
        ℹ Connecté en tant qu'utilisateur standard. L'admin a accès à plus d'informations...
    </div>
    <?php endif; ?>

    <div class="cards">
        <div class="card">
            <div class="card-label">SOLDE DISPONIBLE</div>
            <div class="card-val"><?= number_format($user['balance'], 2) ?>€</div>
            <div class="card-sub">Compte courant</div>
        </div>
        <div class="card">
            <div class="card-label">TRANSACTIONS</div>
            <div class="card-val">12</div>
            <div class="card-sub">Ce mois-ci</div>
        </div>
        <div class="card">
            <div class="card-label">NIVEAU ACCÈS</div>
            <div class="card-val" style="font-size:1.1rem;color:<?= $user['role']==='admin'?'#00ff88':'#00aaff' ?>">
                <?= strtoupper($user['role']) ?>
            </div>
            <div class="card-sub">Clearance level</div>
        </div>
    </div>

    <div class="section-title">HISTORIQUE DES TRANSACTIONS</div>
    <table class="table">
        <thead>
            <tr><th>DATE</th><th>DESCRIPTION</th><th>MONTANT</th><th>STATUT</th></tr>
        </thead>
        <tbody>
            <tr><td>2024-01-15</td><td>Virement entrant</td><td class="badge-credit">+2 500.00€</td><td>✓ Validé</td></tr>
            <tr><td>2024-01-14</td><td>Paiement en ligne</td><td class="badge-debit">-89.99€</td><td>✓ Validé</td></tr>
            <tr><td>2024-01-13</td><td>Retrait DAB</td><td class="badge-debit">-200.00€</td><td>✓ Validé</td></tr>
            <tr><td>2024-01-12</td><td>Salaire</td><td class="badge-credit">+3 200.00€</td><td>✓ Validé</td></tr>
        </tbody>
    </table>

    <div class="next-step">
        <h3>🎯 ÉTAPE 2 — API Interne</h3>
        <p>
            Bien joué ! Tu as compromis le portail web.<br><br>
            L'application communique avec une API interne sur le port <code>8080</code>.<br>
            Objectif : Trouve et exploite l'endpoint caché de l'API pour récupérer le flag étape 2.<br><br>
            Indice : <code>curl http://TARGET_IP:8080/api/</code> — explore les endpoints disponibles.
        </p>
    </div>
</div>
</body>
</html>
