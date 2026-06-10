<?php
/**
 * Fichier de diagnostic - Vérifier l'installation
 * Accédez à: http://localhost/Gestionnaires%20Ecoles/test.php
 */

echo "<!DOCTYPE html>";
echo "<html lang='fr'><head><meta charset='UTF-8'><title>Diagnostic Gestion Écoles</title>";
echo "<link rel='stylesheet' href='assets/css/style.css'></head><body>";
echo "<div style='background: white; padding: 2rem; margin: 2rem; border-radius: 12px; max-width: 800px; margin-left: auto; margin-right: auto;'>";

echo "<h1 style='color: var(--primary);'>✅ Diagnostic Gestion Écoles</h1>";
echo "<hr>";

// Vérification PHP
echo "<h2>🔍 Vérifications du système</h2>";
echo "<ul style='list-style: none; padding: 0;'>";

// PHP Version
echo "<li style='margin: 0.5rem 0;'>";
echo (PHP_VERSION_ID >= 70400) ? "✅" : "❌";
echo " PHP " . PHP_VERSION . " (Requis: 7.4+)</li>";

// Extensions PHP
$extensions = ['pdo', 'pdo_mysql', 'mbstring', 'json'];
foreach ($extensions as $ext) {
    echo "<li style='margin: 0.5rem 0;'>";
    echo extension_loaded($ext) ? "✅" : "❌";
    echo " Extension $ext</li>";
}

echo "</ul>";

// Vérification des fichiers
echo "<h2>📁 Vérification des fichiers</h2>";
echo "<ul style='list-style: none; padding: 0;'>";

$files = [
    'src/config.php' => 'Configuration base de données',
    'src/functions.php' => 'Fonctions PHP',
    'assets/css/style.css' => 'Feuille de style',
    'assets/js/app.js' => 'JavaScript',
    'templates/header.php' => 'Template header',
    'templates/footer.php' => 'Template footer',
    'sql/schema.sql' => 'Schéma SQL',
];

foreach ($files as $file => $desc) {
    $exists = file_exists($file);
    echo "<li style='margin: 0.5rem 0;'>";
    echo $exists ? "✅" : "❌";
    echo " $desc ($file)</li>";
}

echo "</ul>";

// Vérification base de données
echo "<h2>🗄️ Vérification Base de Données</h2>";

try {
    require_once 'src/config.php';
    echo "<ul style='list-style: none; padding: 0;'>";
    
    echo "<li style='margin: 0.5rem 0;'>✅ Connexion MySQL établie</li>";
    echo "<li style='margin: 0.5rem 0;'>✅ Base de données: " . DB_NAME . "</li>";
    
    // Vérifier les tables
    $tables = ['users', 'students', 'teachers', 'classes', 'grades', 'attendance'];
    
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT 1 FROM $table LIMIT 1");
            echo "<li style='margin: 0.5rem 0;'>✅ Table '$table' existe</li>";
        } catch (Exception $e) {
            echo "<li style='margin: 0.5rem 0;'>❌ Table '$table' non trouvée</li>";
        }
    }
    
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<div style='background: #fee2e2; color: #7f1d1d; padding: 1rem; border-radius: 8px; margin: 1rem 0;'>";
    echo "❌ Erreur de connexion: " . $e->getMessage();
    echo "<br><br><strong>Astuce:</strong> Assurez-vous que MySQL est en cours d'exécution et que le schéma SQL a été importé.";
    echo "</div>";
}

echo "<hr>";
echo "<h2>🚀 Prochaines étapes</h2>";
echo "<ol>";
echo "<li>Ouvrez <a href='/' style='color: var(--primary); font-weight: bold;'>la page d'accueil</a></li>";
echo "<li>Testez les formulaires de connexion et inscription</li>";
echo "<li>Explorez les pages de gestion (élèves, enseignants, classes)</li>";
echo "</ol>";

echo "<hr>";
echo "<p style='color: var(--gray); font-size: 0.9rem;'>";
echo "Diagnostic généré le " . date('d/m/Y H:i:s');
echo "</p>";

echo "</div>";
echo "<script src='assets/js/app.js'></script>";
echo "</body></html>";
?>
