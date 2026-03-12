// Validation des formulaires
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^[0-9\s\-\+\(\)]{10,}$/;
    return re.test(phone);
}

function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;

    let isValid = true;
    const errorMessages = form.querySelectorAll('.error');
    errorMessages.forEach(error => error.classList.remove('show'));

    // Récupérer tous les champs obligatoires
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        const value = field.value.trim();
        if (value === '') {
            isValid = false;
            const errorElement = field.parentElement.querySelector('.error');
            if (errorElement) {
                errorElement.textContent = `Le champ "${field.name}" est obligatoire`;
                errorElement.classList.add('show');
            }
        }
    });

    // Validation spécifique pour email
    const emailField = form.querySelector('input[type="email"]');
    if (emailField && emailField.value.trim() !== '') {
        if (!validateEmail(emailField.value)) {
            isValid = false;
            const errorElement = emailField.parentElement.querySelector('.error');
            if (errorElement) {
                errorElement.textContent = 'Veuillez entrer une adresse email valide';
                errorElement.classList.add('show');
            }
        }
    }

    // Validation spécifique pour téléphone
    const phoneField = form.querySelector('input[type="tel"]');
    if (phoneField && phoneField.value.trim() !== '') {
        if (!validatePhone(phoneField.value)) {
            isValid = false;
            const errorElement = phoneField.parentElement.querySelector('.error');
            if (errorElement) {
                errorElement.textContent = 'Veuillez entrer un numéro de téléphone valide';
                errorElement.classList.add('show');
            }
        }
    }

    return isValid;
}

function submitForm(event, formId) {
    event.preventDefault();
    if (validateForm(formId)) {
        document.getElementById(formId).submit();
    }
}

function confirmDelete(message) {
    return confirm(message || 'Êtes-vous sûr(e) de vouloir supprimer ?');
}

// Validation en temps réel
document.addEventListener('DOMContentLoaded', function() {
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() !== '') {
                if (!validateEmail(this.value)) {
                    const errorElement = this.parentElement.querySelector('.error');
                    if (errorElement) {
                        errorElement.textContent = 'Adresse email invalide';
                        errorElement.classList.add('show');
                    }
                } else {
                    const errorElement = this.parentElement.querySelector('.error');
                    if (errorElement) {
                        errorElement.classList.remove('show');
                    }
                }
            }
        });
    });

    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() !== '') {
                if (!validatePhone(this.value)) {
                    const errorElement = this.parentElement.querySelector('.error');
                    if (errorElement) {
                        errorElement.textContent = 'Numéro de téléphone invalide';
                        errorElement.classList.add('show');
                    }
                } else {
                    const errorElement = this.parentElement.querySelector('.error');
                    if (errorElement) {
                        errorElement.classList.remove('show');
                    }
                }
            }
        });
    });
});

// Fonction pour copier dans le presse-papiers
function copyToClipboard(text) {
    // Utiliser l'API Clipboard si disponible
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(() => {
            // Afficher une notification
            showNotification('📋 Copié dans le presse-papiers!', 'success');
        }).catch(err => {
            console.error('Erreur lors de la copie:', err);
            fallbackCopy(text);
        });
    } else {
        // Fallback pour les navigateurs anciens
        fallbackCopy(text);
    }
}

// Fallback pour la copie
function fallbackCopy(text) {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    try {
        document.execCommand('copy');
        showNotification('📋 Copié avec succès!', 'success');
    } catch (err) {
        showNotification('❌ Erreur lors de la copie', 'error');
    }
    document.body.removeChild(textarea);
}

// Fonction pour afficher les notifications
function showNotification(message, type = 'success') {
    // Créer l'élément de notification
    const notification = document.createElement('div');
    notification.className = 'notification ' + type;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#4caf50' : '#e74c3c'};
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        z-index: 9999;
        animation: slideInRight 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    `;
    
    document.body.appendChild(notification);
    
    // Supprimer après 2 secondes
    setTimeout(() => {
        notification.style.animation = 'slideInLeft 0.3s ease reverse';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 2000);
}