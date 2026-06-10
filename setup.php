<?php
/**
 * Script d'installation/Setup
 * Accédez à: http://localhost/Gestionnaires%20Ecoles/setup.php
 * 
 * Ce fichier permet d'importer facilement la base de données
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$setupComplete = false;
$message = '';
$messageType = 'info';

// Traiter la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db_host = $_POST['db_host'] ?? 'localhost';
    $db_user = $_POST['db_user'] ?? 'root';
    $db_pass = $_POST['db_pass'] ?? '';
    
    try {
        // Connexion sans sélectionner de base de données
        $pdo = new PDO(
            "mysql:host=$db_host;charset=utf8mb4",
            $db_user,
            $db_pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        // Lire et exécuter le schéma SQL
        $sql = file_get_contents('sql/schema.sql');
        
        // Diviser en plusieurs instructions
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }
        
        $message = '✅ Base de données importée avec succès!';
        $messageType = 'success';
        $setupComplete = true;
        
        // Mettre à jour le fichier config.php
        $config_content = "<?php
/**
 * Configuration de la Base de Données
 */

// Paramètres de connexion
define('DB_HOST', '" . addslashes($db_host) . "');
define('DB_USER', '" . addslashes($db_user) . "');
define('DB_PASS', '" . addslashes($db_pass) . "');
define('DB_NAME', 'gestion_ecoles');
define('DB_PORT', 3306);

// Paramètres d'application
define('APP_NAME', 'Gestion Écoles');
define('APP_URL', 'http://localhost/Gestionnaires%20Ecoles');
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');

// Connexion PDO
try {
    \$pdo = new PDO(
        \"mysql:host=\" . DB_HOST . \";port=\" . DB_PORT . \";dbname=\" . DB_NAME . \";charset=utf8mb4\",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException \$e) {
    die(\"❌ Erreur de connexion DB: \" . \$e->getMessage());
}
?>";
        
        file_put_contents('src/config.php', $config_content);
        
    } catch (Exception $e) {
        $message = '❌ Erreur: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

// Vérifier si la base de données est déjà configurée
$is_configured = false;
if (file_exists('src/config.php')) {
    require_once 'src/config.php';
    try {
        $stmt = $pdo->query("SELECT 1 FROM students LIMIT 1");
        $is_configured = true;
    } catch (Exception $e) {
        // Table n'existe pas encore
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Gestion Écoles</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1rem;
        }
        
        .setup-container {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        .setup-header {
            text-align: center;
            margin-bottom: 2rem;
            border-bottom: 2px solid var(--border);
            padding-bottom: 1rem;
        }
        
        .setup-header h1 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-color: var(--success);
        }
        
        .alert-danger {
            background: #fee2e2;
            color: #7f1d1d;
            border-color: var(--danger);
        }
        
        .success-box {
            background: #d1fae5;
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            margin: 2rem 0;
        }
        
        .success-box h2 {
            color: var(--success);
            margin-bottom: 1rem;
        }
        
        .success-box p {
            color: #065f46;
            margin-bottom: 1rem;
        }
        
        .next-links {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .next-links a {
            flex: 1;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-header">
            <h1>🎓 Installation Gestion Écoles</h1>
            <p>Configurez votre application</p>
        </div>
        
        <?php if ($setupComplete): ?>
            <div class="success-box">
                <h2>✅ Installation Réussie!</h2>
                <p>Votre base de données a été importée avec succès.</p>
                <p style="font-size: 0.9rem; margin-top: 1rem;">
                    Connexion de test disponible:<br>
                    <strong>Email:</strong> admin@ecoles.fr<br>
                    <strong>Mot de passe:</strong> admin123
                </p>
                <div class="next-links">
                    <a href="/" class="btn btn-primary">Aller à l'accueil</a>
                    <a href="test.php" class="btn btn-secondary">Diagnostic</a>
                </div>
            </div>
        <?php elseif ($is_configured): ?>
            <div class="alert alert-success">
                ✅ Votre application est déjà configurée et prête à l'emploi!
            </div>
            <div style="text-align: center;">
                <a href="/" class="btn btn-primary">Accéder à l'application</a>
            </div>
        <?php else: ?>
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="db_host">Hôte MySQL</label>
                    <input type="text" id="db_host" name="db_host" value="localhost" required>
                    <small style="color: var(--gray);">Exemple: localhost ou 127.0.0.1</small>
                </div>
                
                <div class="form-group">
                    <label for="db_user">Utilisateur MySQL</label>
                    <input type="text" id="db_user" name="db_user" value="root" required>
                    <small style="color: var(--gray);">Généralement 'root' pour Laragon</small>
                </div>
                
                <div class="form-group">
                    <label for="db_pass">Mot de passe MySQL</label>
                    <input type="password" id="db_pass" name="db_pass" placeholder="Laisser vide si pas de mot de passe">
                    <small style="color: var(--gray);">Laissez vide pour Laragon par défaut</small>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem; padding: 0.75rem;">
                    📥 Importer la Base de Données
                </button>
            </form>
            
            <hr style="margin: 2rem 0; border: none; border-top: 2px solid var(--border);">
            
            <div style="background: var(--light); padding: 1rem; border-radius: 8px;">
                <h3 style="color: var(--primary); margin-bottom: 0.5rem;">ℹ️ Information</h3>
                <p style="font-size: 0.9rem; color: var(--gray); margin-bottom: 0.5rem;">
                    <strong>Assurez-vous que:</strong>
                </p>
                <ul style="font-size: 0.9rem; color: var(--gray); margin-left: 1rem;">
                    <li>✅ MySQL est en cours d'exécution (Laragon démarré)</li>
                    <li>✅ Les identifiants MySQL sont corrects</li>
                    <li>✅ Vous avez les droits pour créer une base de données</li>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
