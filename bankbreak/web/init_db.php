<?php
$db = new SQLite3('/var/www/html/bank.db');
$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY,
    username TEXT,
    password TEXT,
    role TEXT,
    balance REAL
)");
$db->exec("INSERT OR IGNORE INTO users VALUES (1, 'admin', 'sup3r_s3cr3t_4dm1n', 'admin', 999999.99)");
$db->exec("INSERT OR IGNORE INTO users VALUES (2, 'john', 'password123', 'user', 1500.00)");
$db->exec("INSERT OR IGNORE INTO users VALUES (3, 'alice', 'alice2024', 'user', 3200.50)");
$db->exec("CREATE TABLE IF NOT EXISTS flags (
    id INTEGER PRIMARY KEY,
    name TEXT,
    value TEXT
)");
$db->exec("INSERT OR IGNORE INTO flags VALUES (1, 'step1', 'FLAG{sql_1nj3ct10n_b4nkbr34k_st3p1}')");
$db->exec("INSERT OR IGNORE INTO flags VALUES (2, 'step2', 'FLAG{4p1_byp4ss_b4nkbr34k_st3p2}')");
$db->exec("INSERT OR IGNORE INTO flags VALUES (3, 'root', 'FLAG{r00t_b4nkbr34k_m1ss10n_c0mpl3t3}')");
echo "DB initialized!";
?>
