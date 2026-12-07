<?php
// Creates the empty "agentdesk" database using WAMP's default login (root, no password).
// Edit the three values below if your MySQL login is different.
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$name = 'agentdesk';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database '$name' is ready.\n";
} catch (Throwable $e) {
    echo "Could not create the database automatically: " . $e->getMessage() . "\n";
    echo "Start WAMP (green icon), open phpMyAdmin, create a database named '$name', then run setup again.\n";
    exit(1);
}
