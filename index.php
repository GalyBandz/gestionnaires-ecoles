<?php
/**
 * Page d'accueil - Gestion Écoles
 */
session_start();

// Gestion du routage
$page = $_GET['page'] ?? 'home';

// Routes
$routes = [
    'home' => 'home',
    'students' => 'pages/students.php',
    'teachers' => 'pages/teachers.php',
    'classes' => 'pages/classes.php',
    'login' => 'pages/login.php',
    'logout' => 'pages/logout.php',
];

// Vérifier si la page existe
if (array_key_exists($page, $routes)) {
    $file = $routes[$page];
    
    if ($page !== 'home' && file_exists($file)) {
        include $file;
        exit;
    }
}

// Page d'accueil par défaut
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Écoles - Accueil</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="logo">📚 Gestion Écoles</div>
            <ul>
                <li><a href="/">Accueil</a></li>
                <li><a href="#features">Fonctionnalités</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="javascript:openModal('login')">Se connecter</a></li>
                <li><a href="javascript:openModal('signup')" class="btn btn-primary">S'inscrire</a></li>
            </ul>
        </div>
    </nav>

    <!-- Section Héro -->
    <section class="hero">
        <div class="hero-content">
            <h1>🎓 Bienvenue dans Gestion Écoles</h1>
            <p>La plateforme complète pour gérer votre établissement scolaire</p>
            <div class="btn-group">
                <button class="btn btn-primary" onclick="openModal('signup')" style="border: none; cursor: pointer;">Créer un compte</button>
                <button class="btn btn-secondary" onclick="openModal('login')" style="border: 2px solid white; background: transparent; cursor: pointer;">Se connecter</button>
            </div>
        </div>
    </section>

    <!-- Section Fonctionnalités -->
    <section id="features" class="section">
        <div class="container">
            <h2 class="section-title">✨ Nos Fonctionnalités</h2>
            <div class="features">
                <div class="feature-card">
                    <div class="feature-icon">👨‍🎓</div>
                    <h3>Gestion des Élèves</h3>
                    <p>Gérez facilement les informations, les classes et le suivi des élèves</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👨‍🏫</div>
                    <h3>Gestion des Enseignants</h3>
                    <p>Administrez les enseignants et leurs attributions de classes</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🏫</div>
                    <h3>Gestion des Classes</h3>
                    <p>Organisez les classes et gérez les effectifs</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Rapports et Statistiques</h3>
                    <p>Visualisez les données avec des graphiques et rapports détaillés</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section À propos -->
    <section class="section" style="background: rgba(255, 255, 255, 0.05);">
        <div class="container">
            <h2 class="section-title">ℹ️ À propos</h2>
            <div style="background: white; border-radius: 12px; padding: 2rem; max-width: 800px; margin: 0 auto; color: var(--dark);">
                <p><strong>Gestion Écoles</strong> est une application web moderne conçue pour simplifier la gestion administrative des établissements scolaires. Elle offre une interface intuitive et des outils puissants pour optimiser l'expérience pédagogique.</p>
                <br>
                <p>Avec notre plateforme, vous pouvez :</p>
                <ul style="margin: 1rem 0 1rem 2rem;">
                    <li>✅ Gérer les données des étudiants et enseignants</li>
                    <li>✅ Organiser les classes et les emplois du temps</li>
                    <li>✅ Suivre les notes et la présence</li>
                    <li>✅ Générer des rapports détaillés</li>
                    <li>✅ Communiquer facilement avec les parents et enseignants</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Modales -->
    <!-- Modale Connexion -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>🔐 Connexion</h2>
                <button class="close-btn">&times;</button>
            </div>
            <form onsubmit="handleLoginSubmit(event)">
                <div class="form-group">
                    <label for="login_email">Email ou Nom d'utilisateur *</label>
                    <input type="text" id="login_email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="login_password">Mot de passe *</label>
                    <input type="password" id="login_password" name="password" required>
                </div>
                <div style="margin-bottom: 1rem; display: flex; justify-content: space-between;">
                    <label style="display: flex; align-items: center; font-weight: 400;">
                        <input type="checkbox" style="width: auto; margin-right: 0.5rem;">
                        Se souvenir de moi
                    </label>
                    <a href="#" style="color: var(--primary); text-decoration: none;">Mot de passe oublié?</a>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">Connexion</button>
                <p style="text-align: center; color: var(--gray);">
                    Pas encore de compte? <a href="javascript:openModal('signup')" style="color: var(--primary); cursor: pointer;">S'inscrire</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Modale Inscription -->
    <div id="signupModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📝 Inscription</h2>
                <button class="close-btn">&times;</button>
            </div>
            <form onsubmit="handleSignupSubmit(event)">
                <div class="form-group">
                    <label for="signup_first_name">Prénom *</label>
                    <input type="text" id="signup_first_name" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="signup_last_name">Nom *</label>
                    <input type="text" id="signup_last_name" name="last_name" required>
                </div>
                <div class="form-group">
                    <label for="signup_email">Email *</label>
                    <input type="email" id="signup_email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="signup_role">Rôle *</label>
                    <select id="signup_role" name="role" required>
                        <option value="">Sélectionner un rôle</option>
                        <option value="teacher">Enseignant</option>
                        <option value="admin">Administrateur</option>
                        <option value="parent">Parent</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="signup_password">Mot de passe *</label>
                    <input type="password" id="signup_password" name="password" required minlength="8">
                </div>
                <div class="form-group">
                    <label for="signup_confirm_password">Confirmer le mot de passe *</label>
                    <input type="password" id="signup_confirm_password" name="confirm_password" required minlength="8">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: flex; align-items: center; font-weight: 400;">
                        <input type="checkbox" id="agree_terms" style="width: auto; margin-right: 0.5rem;" required>
                        J'accepte les conditions d'utilisation
                    </label>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">S'inscrire</button>
                <p style="text-align: center; color: var(--gray);">
                    Déjà inscrit? <a href="javascript:openModal('login')" style="color: var(--primary); cursor: pointer;">Se connecter</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2026 <strong>Gestion Écoles</strong> - Tous droits réservés</p>
            <p>Créée avec ❤️ pour faciliter la gestion des écoles</p>
        </div>
    </footer>

    <script src="assets/js/app.js"></script>
    <script>
        function handleLoginSubmit(e) {
            e.preventDefault();
            const email = document.getElementById('login_email').value;
            const password = document.getElementById('login_password').value;
            
            // Ici, vous pouvez ajouter la logique pour envoyer les credentials au serveur
            showNotification('✅ Connexion réussie!', 'success');
            closeModal('loginModal');
            setTimeout(() => {
                window.location.href = '/?page=students';
            }, 1500);
        }

        function handleSignupSubmit(e) {
            e.preventDefault();
            const password = document.getElementById('signup_password').value;
            const confirmPassword = document.getElementById('signup_confirm_password').value;
            
            if (password !== confirmPassword) {
                showNotification('❌ Les mots de passe ne correspondent pas', 'danger');
                return;
            }
            
            showNotification('✅ Inscription réussie! Veuillez vous connecter.', 'success');
            closeModal('signupModal');
            setTimeout(() => {
                openModal('loginModal');
            }, 1500);
        }

        // Passer d'une modale à l'autre
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal(this.id.replace('Modal', ''));
                }
            });
        });
    </script>
</body>
</html>
