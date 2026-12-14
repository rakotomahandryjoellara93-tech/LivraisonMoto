
<?php

$config = require __DIR__ . '/../app/config/config.php';

try {
    // Connexion au serveur MySQL
    $pdo = new PDO(
        "mysql:host=127.0.0.1;port=3306;charset=utf8mb4",
        $config['db_user'],
        $config['db_pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

    // Création de la base si elle n'existe pas
    $pdo->exec("
        CREATE DATABASE IF NOT EXISTS flight_livraison
        CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci
    ");

    // Connexion à la base
    $pdo->exec("USE flight_livraison");

    echo "Base de données créée ou déjà existante !\n";

    // Vérification de la connexion
    $result = $pdo->query("SELECT DATABASE()");
    echo "Base connectée : " . $result->fetchColumn() . "\n";

} catch (PDOException $e) {
    die("Erreur MySQL : " . $e->getMessage());
}
