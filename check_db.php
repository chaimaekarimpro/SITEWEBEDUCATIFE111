<?php
// Script de diagnostic rapide DB
$host = '127.0.0.1';
$port = 3306;
$dbname = 'plateforme';
$user   = 'root';
$pass   = '';

try {
    // Test connexion sans DB d'abord
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connexion MySQL OK\n";

    // Créer la base si elle n'existe pas
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Base '$dbname' prête\n";

    // Tester la connexion avec la base
    $pdo2 = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass);
    echo "✅ Connexion à la base '$dbname' OK\n";
    
    // Lister les tables existantes
    $tables = $pdo2->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    if (empty($tables)) {
        echo "ℹ️  Aucune table (base vide)\n";
    } else {
        echo "📋 Tables existantes :\n";
        foreach ($tables as $t) echo "   - $t\n";
    }

} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
}
