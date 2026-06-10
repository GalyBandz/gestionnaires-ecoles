<?php
/**
 * Configuration de la Base de Données
 */

// Paramètres de connexion
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gestion_ecoles');
define('DB_PORT', 3306);

// Paramètres d'application
define('APP_NAME', 'Gestion Écoles');
define('APP_URL', 'http://localhost/Gestionnaires%20Ecoles');
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');

// Connexion PDO
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("❌ Erreur de connexion DB: " . $e->getMessage());
}
?>
