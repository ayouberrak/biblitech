// Fonction pour éditer un livre
function editBook(bookId) {
    fetch(`get_book.php?id=${bookId}`)
        .then(response => response.json())
        .then(book => {
            const form = document.querySelector('.admin-form');
            form.innerHTML = `
                <input type="hidden" name="book_id" value="${book.id}">
                <div class="form-group">
                    <label>Titre</label>
                    <input type="text" name="title" value="${book.title}" required>
                </div>
                <div class="form-group">
                    <label>Auteur</label>
                    <input type="text" name="author" value="${book.author}" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4">${book.description}</textarea>
                </div>
                <div class="form-group">
                    <label>Catégorie</label>
                    <select name="category" required>
                        <option value="Roman" ${book.category === 'Roman' ? 'selected' : ''}>Roman</option>
                        <option value="Science" ${book.category === 'Science' ? 'selected' : ''}>Science</option>
                        <option value="Histoire" ${book.category === 'Histoire' ? 'selected' : ''}>Histoire</option>
                    </select>
                </div>
                <button type="submit">Mettre à jour</button>
                <button type="button" onclick="resetForm()" class="btn-cancel">Annuler</button>
            `;
        });
}

// Fonction pour réinitialiser le formulaire
function resetForm() {
    const form = document.querySelector('.admin-form');
    form.innerHTML = `
        <div class="form-group">
            <label>Titre</label>
            <input type="text" name="title" required>
        </div>
        <div class="form-group">
            <label>Auteur</label>
            <input type="text" name="author" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"></textarea>
        </div>
        <div class="form-group">
            <label>Catégorie</label>
            <select name="category" required>
                <option value="Roman">Roman</option>
                <option value="Science">Science</option>
                <option value="Histoire">Histoire</option>
            </select>
        </div>
        <div class="form-group">
            <label>Fichier (PDF ou ePub)</label>
            <input type="file" name="book_file" accept=".pdf,.epub" required>
        </div>
        <button type="submit">Ajouter le livre</button>
    `;
}

// Gestionnaire d'événements pour les notifications
document.addEventListener('DOMContentLoaded', function() {
    const notificationForm = document.querySelector('.notification-form');
    if (notificationForm) {
        notificationForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('send_notification.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Notification envoyée avec succès');
                    this.reset();
                } else {
                    alert('Erreur lors de lenvoi de la notification');
                }
            });
        });
    }
});

// Mise à jour des statistiques en temps réel
function updateStats() {
    fetch('get_stats.php')
        .then(response => response.json())
        .then(stats => {
            document.querySelector('.total-users').textContent = stats.total_users;
            document.querySelector('.total-books').textContent = stats.total_books;
            document.querySelector('.total-downloads').textContent = stats.total_downloads;
        });
}

// Mettre à jour les statistiques toutes les 5 minutes
setInterval(updateStats, 300000);