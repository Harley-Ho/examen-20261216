<?php
// Crée la base SQLite et quelques données : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/cooperative.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->commit();

echo "Base créée : database/cooperative.sqlite\n";