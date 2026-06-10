/**
 * Application Gestion Écoles - JavaScript
 */

// ==========================================
// GESTION DES MODALES
// ==========================================

const modals = {
    login: document.getElementById('loginModal'),
    signup: document.getElementById('signupModal'),
    student: document.getElementById('studentModal'),
    teacher: document.getElementById('teacherModal'),
    class: document.getElementById('classModal'),
};

// Ouvrir une modale
function openModal(modalName) {
    if (modals[modalName]) {
        modals[modalName].classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

// Fermer une modale
function closeModal(modalName) {
    if (modals[modalName]) {
        modals[modalName].classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Fermer la modale en cliquant sur le fond
document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });
});

// Boutons de fermeture des modales
document.querySelectorAll('.close-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        this.closest('.modal').classList.remove('active');
        document.body.style.overflow = 'auto';
    });
});

// ==========================================
// GESTION DES FORMULAIRES
// ==========================================

// Validation des formulaires
function validateForm(formData) {
    const errors = [];

    if (!formData.first_name || formData.first_name.trim().length < 2) {
        errors.push('Le prénom doit contenir au moins 2 caractères');
    }

    if (!formData.last_name || formData.last_name.trim().length < 2) {
        errors.push('Le nom doit contenir au moins 2 caractères');
    }

    if (!formData.email || !isValidEmail(formData.email)) {
        errors.push('Email invalide');
    }

    return errors;
}

// Validation email
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

// Afficher les erreurs
function showErrors(errors) {
    const errorDiv = document.getElementById('formErrors');
    if (errorDiv) {
        if (errors.length > 0) {
            errorDiv.innerHTML = errors.map(e => `<p>❌ ${e}</p>`).join('');
            errorDiv.style.display = 'block';
        } else {
            errorDiv.style.display = 'none';
        }
    }
}

// ==========================================
// ANIMATIONS AU SCROLL
// ==========================================

const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observer les éléments avec animation au scroll
document.querySelectorAll('.feature-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    observer.observe(card);
});

// ==========================================
// ANIMATION DU TEXTE
// ==========================================

function animateText(element, text, speed = 50) {
    let index = 0;
    element.textContent = '';

    function type() {
        if (index < text.length) {
            element.textContent += text.charAt(index);
            index++;
            setTimeout(type, speed);
        }
    }

    type();
}

// ==========================================
// UTILITAIRES
// ==========================================

// Formatage des dates
function formatDate(date) {
    return new Date(date).toLocaleDateString('fr-FR');
}

// Copier dans le presse-papiers
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('Copié!', 'success');
    });
}

// Notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.innerHTML = message;
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '3000';
    notification.style.maxWidth = '400px';

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// ==========================================
// GESTION DES DONNÉES (AJAX)
// ==========================================

// Récupérer les données
async function fetchData(endpoint) {
    try {
        const response = await fetch(`/Gestionnaires%20Ecoles/?page=${endpoint}`);
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('Erreur:', error);
        showNotification('Erreur lors du chargement', 'danger');
    }
}

// Envoyer les données
async function sendData(endpoint, formData, method = 'POST') {
    try {
        const response = await fetch(`/Gestionnaires%20Ecoles/?page=${endpoint}`, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('Erreur:', error);
        showNotification('Erreur lors de l\'envoi', 'danger');
    }
}

// ==========================================
// ÉVÉNEMENTS GLOBAUX
// ==========================================

document.addEventListener('DOMContentLoaded', function() {
    // Animations au chargement
    console.log('✅ Application Gestion Écoles chargée');

    // Ajouter des event listeners pour les boutons
    document.querySelectorAll('[data-action]').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.getAttribute('data-action');
            const id = this.getAttribute('data-id');

            if (action === 'edit') {
                openModal(this.getAttribute('data-modal'));
            } else if (action === 'delete') {
                if (confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement?')) {
                    deleteRecord(this.getAttribute('data-page'), id);
                }
            }
        });
    });
});

// ==========================================
// THÈME CLAIR/SOMBRE
// ==========================================

function toggleTheme() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
}

// Appliquer le thème sauvegardé
if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-mode');
}
