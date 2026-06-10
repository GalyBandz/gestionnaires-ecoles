<?php
/**
 * Header Template
 */
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Gestion Écoles'; ?> - Application de Gestion</title>
    <link rel="stylesheet" href="/Gestionnaires%20Ecoles/assets/css/style.css">
</head>
<body>
    <nav>
        <div class="container">
            <div class="logo">📚 Gestion Écoles</div>
            <ul>
                <li><a href="/Gestionnaires%20Ecoles/">Accueil</a></li>
                <li><a href="/Gestionnaires%20Ecoles/?page=students">Élèves</a></li>
                <li><a href="/Gestionnaires%20Ecoles/?page=teachers">Enseignants</a></li>
                <li><a href="/Gestionnaires%20Ecoles/?page=classes">Classes</a></li>
                <li><a href="/Gestionnaires%20Ecoles/?page=logout">Déconnexion</a></li>
            </ul>
        </div>
    </nav>

    <?php
    $flash = getFlash();
    if ($flash) {
        echo '<div class="alert alert-' . $flash['type'] . '">';
        echo htmlspecialchars($flash['message']);
        echo '</div>';
    }
    ?>
