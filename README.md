# 📚 Gestion Écoles - Application Web

Une application web complète pour la gestion administrative des établissements scolaires, construite avec **PHP**, **MySQL**, **HTML5**, **CSS3** et **JavaScript vanille**.

## 🚀 Caractéristiques

✅ **Page d'accueil animée** avec formulaires élégants  
✅ **Gestion des élèves** - Ajouter, modifier, supprimer  
✅ **Gestion des enseignants** - Gérer le corps enseignant  
✅ **Gestion des classes** - Organiser les classes  
✅ **Interface responsive** - Fonctionne sur tous les appareils  
✅ **Animations fluides** - UX moderne et attrayante  
✅ **Connexion utilisateur** - Authentification simple  

## 📋 Prérequis

- **PHP** 7.4 ou supérieur
- **MySQL** 5.7 ou supérieur
- **Laragon** (ou Apache + MySQL)
- Un navigateur moderne (Chrome, Firefox, Edge, Safari)

## 🛠️ Installation

### 1. Configuration de la base de données

1. Ouvrez **Laragon** (ou phpMyAdmin)
2. Allez dans l'onglet **SQL** ou **Bases de données**
3. Importez le fichier `sql/schema.sql` :
   - Téléchargez/Copiez le contenu de `sql/schema.sql`
   - Exécutez le script SQL dans phpMyAdmin

Ou via la ligne de commande :
```bash
mysql -u root < sql/schema.sql
```

### 2. Configuration de l'application

Le fichier `src/config.php` contient les paramètres par défaut :
```php
DB_HOST: localhost
DB_USER: root
DB_PASS: (vide - à adapter si nécessaire)
DB_NAME: gestion_ecoles
```

Si vous utilisez un mot de passe MySQL, modifiez `src/config.php` :
```php
define('DB_PASS', 'votre_mot_de_passe');
```

### 3. Accédez à l'application

Si vous utilisez **Laragon** :
1. Démarrez Laragon (Apache + MySQL)
2. Accédez à : `http://localhost/Gestionnaires%20Ecoles/`

Ou via terminal :
```bash
cd c:\laragon\laragon\www\Gestionnaires Ecoles
php -S localhost:8000
```
Puis visitez : `http://localhost:8000`

## 📁 Structure du projet

```
Gestionnaires Ecoles/
├── index.php                 # Page d'accueil - Point d'entrée
├── assets/
│   ├── css/
│   │   └── style.css        # Styles globaux avec animations
│   └── js/
│       └── app.js           # JavaScript pour animations et interactions
├── src/
│   ├── config.php           # Configuration de la base de données
│   └── functions.php        # Fonctions utilitaires PHP
├── templates/
│   ├── header.php           # En-tête et navigation
│   └── footer.php           # Pied de page
├── pages/
│   ├── students.php         # Gestion des élèves
│   ├── teachers.php         # Gestion des enseignants
│   ├── classes.php          # Gestion des classes
│   ├── login.php            # Connexion utilisateur
│   └── logout.php           # Déconnexion
├── public/
│   └── uploads/             # Dossier pour les fichiers uploadés
└── sql/
    └── schema.sql           # Schéma de la base de données
```

## 🎨 Pages et Fonctionnalités

### 📄 Page d'accueil (`index.php`)
- Section héro avec animations CSS
- Formulaires de connexion et inscription
- Présentation des fonctionnalités
- Design moderne et attrayant

### 👨‍🎓 Gestion des Élèves (`pages/students.php`)
- Liste complète des élèves
- Ajouter un nouvel élève
- Modifier les informations
- Supprimer un élève
- Affectation aux classes

### 👨‍🏫 Gestion des Enseignants (`pages/teachers.php`)
- Liste des enseignants
- Ajouter un enseignant
- Gérer les spécialisations
- Mettre à jour les informations

### 🏫 Gestion des Classes (`pages/classes.php`)
- Liste des classes
- Ajouter une nouvelle classe
- Affecter un enseignant
- Définir la capacité maximale

## 🗄️ Base de données

### Tables principales

**users** - Utilisateurs du système
- id, username, email, password, role, created_at

**students** - Informations des élèves
- id, first_name, last_name, email, phone, class_id, enrollment_date

**teachers** - Informations des enseignants
- id, first_name, last_name, email, specialization, hire_date

**classes** - Classes de l'école
- id, name, level, teacher_id, max_students

**grades** - Notes des élèves
- id, student_id, subject, grade, date

**attendance** - Présence des élèves
- id, student_id, date, status

## 🎯 Données d'exemple

L'application inclut des données de test :

**Utilisateurs :**
- Admin: `admin@ecoles.fr` / `admin123`
- Professeur: `dupont@ecoles.fr` / `prof123`

**Enseignants :**
- Jean Dupont (Mathématiques)
- Marie Martin (Français)

**Élèves :**
- Alice Bernard (Classe 6ème A)
- Bob Durand (Classe 6ème A)
- Charlie Laurent (Classe 5ème B)

## 🎨 Personnalisation

### Changer les couleurs

Modifiez `assets/css/style.css` :
```css
:root {
    --primary: #3b82f6;      /* Bleu principal */
    --secondary: #8b5cf6;    /* Violet */
    --success: #10b981;      /* Vert */
    --danger: #ef4444;       /* Rouge */
}
```

### Ajouter le logo

Remplacez l'emoji 📚 dans `index.php` et `templates/header.php` par votre logo :
```php
<div class="logo">
    <img src="path/to/logo.png" alt="Logo" style="height: 40px;">
</div>
```

### Modifier le titre

Dans `index.php`, ligne 13 :
```php
<title>Votre titre personnalisé</title>
```

## ⚙️ Configuration avancée

### Activer HTTPS

Dans `src/config.php`, modifiez :
```php
define('APP_URL', 'https://votredomaine.com');
```

### Configurer le dossier d'uploads

Dans `src/config.php` :
```php
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');
```

## 🐛 Dépannage

### Erreur: "Impossible de se connecter à la base de données"
1. Vérifiez que MySQL est en cours d'exécution
2. Vérifiez les identifiants dans `src/config.php`
3. Vérifiez que la base de données `gestion_ecoles` existe

### Les formulaires ne s'ouvrent pas
1. Vérifiez que `assets/js/app.js` est chargé
2. Vérifiez la console du navigateur (F12) pour les erreurs
3. Videz le cache du navigateur (Ctrl+Shift+Del)

### Les images/CSS ne se chargent pas
1. Vérifiez l'URL de base dans `index.php`
2. Vérifiez que les chemins sont corrects
3. Redémarrez le serveur web

## 📝 Prochaines étapes

Pour améliorer l'application :

1. ✅ **Ajouter l'authentification réelle**
   - Hasher les mots de passe
   - Implémenter les sessions
   - Ajouter un système de permissions

2. ✅ **Améliorer la gestion des données**
   - Validation des formulaires côté serveur
   - Gestion des erreurs robuste
   - Pagination des listes

3. ✅ **Ajouter des fonctionnalités**
   - Gestion des notes
   - Suivi de la présence
   - Génération de rapports PDF
   - Notifications par email

4. ✅ **Améliorer l'UI/UX**
   - Mode sombre
   - Plus d'animations
   - Dashboard personnalisé
   - Graphiques de statistiques

## 📞 Support

Pour toute question ou problème, consultez la documentation PHP/MySQL ou le code source commenté dans les fichiers.

## 📄 License

Projet libre d'utilisation. Modifiez-le selon vos besoins!

---

**Créé avec ❤️ pour faciliter la gestion des écoles**

Version: 1.0.0  
Dernière mise à jour: Juin 2026
