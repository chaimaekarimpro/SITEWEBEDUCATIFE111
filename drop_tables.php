<?php
$host   = '127.0.0.1';
$port   = 3306;
$dbname = 'plateforme';
$user   = 'root';
$pass   = '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Désactiver les FK temporairement
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');

    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        $pdo->exec("DROP TABLE IF EXISTS `$table`");
        echo "🗑️  Dropped: $table\n";
    }

    // Remettre les FK
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    echo "\n✅ Toutes les tables supprimées avec succès.\n";

} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
}
