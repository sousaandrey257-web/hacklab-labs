<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>CryptoVault — Lab Cryptographie</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#0a0e1a;color:#e2e8f0;font-family:'Courier New',monospace;padding:2rem;}
.container{max-width:800px;margin:0 auto;}
h1{color:#00ff88;font-size:1.4rem;margin-bottom:0.5rem;}
.subtitle{color:#4a5568;font-size:0.78rem;margin-bottom:2rem;}
.missions{display:grid;grid-template-columns:1fr 1fr;gap:1px;background:#1e2a38;}
.mission{background:#0d1117;padding:1.5rem;cursor:pointer;text-decoration:none;display:block;transition:background 0.2s;}
.mission:hover{background:#111820;}
.mission-num{font-size:0.68rem;color:#00ff88;letter-spacing:0.15em;margin-bottom:0.5rem;}
.mission-title{font-size:0.95rem;font-weight:bold;color:#e2e8f0;margin-bottom:0.5rem;}
.mission-desc{font-size:0.75rem;color:#4a5568;line-height:1.6;}
.mission-footer{display:flex;justify-content:space-between;align-items:center;margin-top:1rem;padding-top:1rem;border-top:1px solid #1e2a38;}
.diff-easy{color:#00ff88;font-size:0.65rem;border:1px solid #00ff88;padding:0.15rem 0.5rem;}
.diff-medium{color:#fbbf24;font-size:0.65rem;border:1px solid #fbbf24;padding:0.15rem 0.5rem;}
.diff-hard{color:#ff3a3a;font-size:0.65rem;border:1px solid #ff3a3a;padding:0.15rem 0.5rem;}
.pts{font-size:0.72rem;color:#0088ff;}
.header-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;padding-bottom:1rem;border-bottom:1px solid #1e2a38;}
.back{font-size:0.75rem;color:#4a5568;text-decoration:none;}
.back:hover{color:#00ff88;}
</style>
</head>
<body>
<div class="container">
    <div class="header-bar">
        <div>
            <h1>🔐 CRYPTOVAULT</h1>
            <div class="subtitle">Mission : Brise les chiffrements. Trouve les secrets cachés.</div>
        </div>
        <a href="#" class="back">← Retour au dashboard</a>
    </div>

    <div class="missions">
        <a href="caesar.php" class="mission">
            <div class="mission-num">// ÉTAPE 01</div>
            <div class="mission-title">Chiffrement César</div>
            <div class="mission-desc">Un message chiffré a été intercepté. Déchiffre-le en trouvant la bonne clé de rotation.</div>
            <div class="mission-footer">
                <span class="diff-easy">EASY</span>
                <span class="pts">+150 pts</span>
            </div>
        </a>
        <a href="base64.php" class="mission">
            <div class="mission-num">// ÉTAPE 02</div>
            <div class="mission-title">Encodage Base64</div>
            <div class="mission-desc">Des données sensibles ont été encodées en Base64 plusieurs fois. Décode-les couche par couche.</div>
            <div class="mission-footer">
                <span class="diff-easy">EASY</span>
                <span class="pts">+150 pts</span>
            </div>
        </a>
        <a href="hash.php" class="mission">
            <div class="mission-num">// ÉTAPE 03</div>
            <div class="mission-title">Hash Cracking MD5</div>
            <div class="mission-desc">Un mot de passe hashé en MD5 a été récupéré. Identifie le mot de passe original.</div>
            <div class="mission-footer">
                <span class="diff-medium">MEDIUM</span>
                <span class="pts">+250 pts</span>
            </div>
        </a>
        <a href="steg.php" class="mission">
            <div class="mission-num">// ÉTAPE 04</div>
            <div class="mission-title">Stéganographie</div>
            <div class="mission-desc">Un agent a caché un message secret dans une image. Trouve le message dissimulé.</div>
            <div class="mission-footer">
                <span class="diff-hard">HARD</span>
                <span class="pts">+400 pts</span>
            </div>
        </a>
    </div>
</div>
</body>
</html>
