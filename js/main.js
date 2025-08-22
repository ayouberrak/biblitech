// Fonction pour confirmer la suppression
function confirmDelete(type, id) {
    return confirm(`Êtes-vous sûr de vouloir supprimer cet élément ?`);
}

// Fonction pour prévisualiser l'image
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Gestion des notifications
document.addEventListener('DOMContentLoaded', function() {
    const notifBell = document.querySelector('.notification-bell');
    if (notifBell) {
        notifBell.addEventListener('click', function() {
            const notifPanel = document.querySelector('.notification-panel');
            notifPanel.classList.toggle('show');
        });
    }
});

// Validation du formulaire
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;

    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;

    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('error');
            isValid = false;
        } else {
            field.classList.remove('error');
        }
    });

    return isValid;
}