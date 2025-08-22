<?php
require_once '../config.php';

// Vérification des droits administrateur
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../login.php");
    exit();
}
require_once 'includes/navbar.php';

// Traitement de l'ajout/modification de livre
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $book_id = isset($_POST['book_id']) ? $_POST['book_id'] : null;

    // Handle cover image upload for both add and edit
    $cover_image_path = null;
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === 0) {
        $cover_dir = '../uploads/covers/';
        if (!is_dir($cover_dir)) {
            mkdir($cover_dir, 0777, true);
        }
        $cover_file_name = time() . '_' . basename($_FILES['cover_image']['name']);
        $cover_image_path = $cover_dir . $cover_file_name;
        move_uploaded_file($_FILES['cover_image']['tmp_name'], $cover_image_path);
    }

    if ($book_id) { // Modification
        $sql = "UPDATE books SET title = ?, author = ?, description = ?, category = ?";
        $params = [$title, $author, $description, $category];
        if ($cover_image_path) {
            // Delete old cover image if exists
            $stmt_old_cover = $pdo->prepare("SELECT cover_image FROM books WHERE id = ?");
            $stmt_old_cover->execute([$book_id]);
            $old_cover = $stmt_old_cover->fetchColumn();
            if ($old_cover && file_exists($old_cover)) {
                unlink($old_cover);
            }
            $sql .= ", cover_image = ?";
            $params[] = $cover_image_path;
        }
        $sql .= " WHERE id = ?";
        $params[] = $book_id;
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else { // Ajout
        $file_path = null;
        if (isset($_FILES['book_file']) && $_FILES['book_file']['error'] === 0) {
            $book_dir = '../uploads/books/';
            if (!is_dir($book_dir)) {
                mkdir($book_dir, 0777, true);
            }
            $file_name = time() . '_' . basename($_FILES['book_file']['name']);
            $file_path = $book_dir . $file_name;
            $file_type = pathinfo($file_name, PATHINFO_EXTENSION);
            
            if (in_array(strtolower($file_type), ['pdf', 'epub'])) {
                move_uploaded_file($_FILES['book_file']['tmp_name'], $file_path);
            }
        }
        $sql = "INSERT INTO books (title, author, category, description, file_path, cover_image, added_date) 
                VALUES (?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $author, $description, $category, $file_path, $cover_image_path]);
    }
    header("Location: books.php");
    exit();
}

// Récupération des données d'un livre pour édition si un ID est passé en GET
$bookToEdit = null;
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$_GET['edit_id']]);
    $bookToEdit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Suppression de livre
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("SELECT file_path FROM books WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $book = $stmt->fetch();
    
    if ($book && file_exists($book['file_path'])) {
        unlink($book['file_path']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    
    header("Location: books.php");
    exit();
}

// Liste des livres
$books = $pdo->query("SELECT * FROM books ORDER BY title")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des livres - BiblioTech</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

    <div class="container">
        <h2>Gestion des livres</h2>

        <div class="admin-nav">
            <a href="#" class="admin-nav-item active" data-section="manage-books">
                <i class="fas fa-book-medical"></i> Gestion des livres
            </a>
            <a href="#" class="admin-nav-item" data-section="list-books">
                <i class="fas fa-list"></i> Liste des livres
            </a>
        </div>

        <div id="manage-books" class="admin-section active">
            <form class="admin-form" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="book_id" id="book_id" value="<?php echo $bookToEdit ? htmlspecialchars($bookToEdit['id']) : ''; ?>">
                <div class="form-group">
                    <label>Titre</label>
                    <input type="text" name="title" id="title" value="<?php echo $bookToEdit ? htmlspecialchars($bookToEdit['title']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Auteur</label>
                    <input type="text" name="author" id="author" value="<?php echo $bookToEdit ? htmlspecialchars($bookToEdit['author']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="description" rows="4"><?php echo $bookToEdit ? htmlspecialchars($bookToEdit['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Catégorie</label>
                    <select name="category" id="category" required>
                        <option value="Roman" <?php echo ($bookToEdit && $bookToEdit['category'] == 'Roman') ? 'selected' : ''; ?>>Roman</option>
                        <option value="Science" <?php echo ($bookToEdit && $bookToEdit['category'] == 'Science') ? 'selected' : ''; ?>>Science</option>
                        <option value="Histoire" <?php echo ($bookToEdit && $bookToEdit['category'] == 'Histoire') ? 'selected' : ''; ?>>Histoire</option>
                        <option value="Fiction" <?php echo ($bookToEdit && $bookToEdit['category'] == 'Fiction') ? 'selected' : ''; ?>>Fiction</option>
                        <option value="Biographie" <?php echo ($bookToEdit && $bookToEdit['category'] == 'Biographie') ? 'selected' : ''; ?>>Biographie</option>
                        <option value="Jeunesse" <?php echo ($bookToEdit && $bookToEdit['category'] == 'Jeunesse') ? 'selected' : ''; ?>>Jeunesse</option>
                        <option value="Voyage" <?php echo ($bookToEdit && $bookToEdit['category'] == 'Voyage') ? 'selected' : ''; ?>>Voyage</option>
                        <option value="Cuisine" <?php echo ($bookToEdit && $bookToEdit['category'] == 'Cuisine') ? 'selected' : ''; ?>>Cuisine</option>
                        <option value="Art" <?php echo ($bookToEdit && $bookToEdit['category'] == 'Art') ? 'selected' : ''; ?>>Art</option>
                        <option value="Développement personnel" <?php echo ($bookToEdit && $bookToEdit['category'] == 'Développement personnel') ? 'selected' : ''; ?>>Développement personnel</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Fichier (PDF ou ePub)</label>
                    <input type="file" name="book_file" id="book_file" accept=".pdf,.epub" <?php echo $bookToEdit ? '' : 'required'; ?>>
                    <?php if ($bookToEdit && !empty($bookToEdit['file_path'])): ?>
                        <p>Fichier actuel : <a href="<?php echo htmlspecialchars($bookToEdit['file_path']); ?>" target="_blank">Voir le fichier</a></p>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="cover_image">Image de couverture</label>
                    <input type="file" name="cover_image" id="cover_image" accept="image/*">
                    <?php if ($bookToEdit && !empty($bookToEdit['cover_image'])): ?>
                        <div class="current-cover">
                            <img src="<?php echo htmlspecialchars($bookToEdit['cover_image']); ?>" alt="Couverture actuelle" style="max-width: 100px; margin-top: 10px;">
                            <p>Couverture actuelle</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" id="submit_button">Ajouter le livre</button>
                <button type="button" id="cancel_edit_button" class="btn-cancel" style="display:none;">Annuler</button>
            </form>
        </div>

        <div id="list-books" class="admin-section" style="display: none;">
            <div class="books-list">
                <h3>Liste des livres</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Catégorie</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): ?>
                        <tr>
                            <td data-label="Titre"><?php echo htmlspecialchars($book['title']); ?></td>
                            <td data-label="Auteur"><?php echo htmlspecialchars($book['author']); ?></td>
                            <td data-label="Catégorie"><?php echo htmlspecialchars($book['category']); ?></td>
                            <td data-label="Actions">
                                <a href="books.php?edit_id=<?php echo $book['id']; ?>" class="btn-action btn-edit" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="books.php?delete=<?php echo $book['id']; ?>" class="btn-action btn-delete" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?');">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php require_once 'includes/footer.php'; ?>
    <script src="js/admin.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navItems = document.querySelectorAll('.admin-nav-item');
            const sections = document.querySelectorAll('.admin-section');
            const manageBooksSection = document.getElementById('manage-books');
            const listBooksSection = document.getElementById('list-books');
            const form = document.querySelector('.admin-form');
            const submitButton = document.getElementById('submit_button');
            const cancelButton = document.getElementById('cancel_edit_button');

            // Function to reset the form
            function resetForm() {
                form.reset();
                document.getElementById('book_id').value = '';
                submitButton.textContent = 'Ajouter le livre';
                cancelButton.style.display = 'none';
                document.getElementById('book_file').required = true; // Make file required for add mode
                // Hide current cover image if any
                const currentCoverDiv = form.querySelector('.current-cover');
                if (currentCoverDiv) {
                    currentCoverDiv.style.display = 'none';
                }
                // Hide current file link if any
                const currentFileLink = form.querySelector('p a[target="_blank"]');
                if (currentFileLink) {
                    currentFileLink.parentElement.style.display = 'none';
                }
            }

            // Handle navigation clicks
            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();

                    navItems.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');

                    const targetSection = this.dataset.section;
                    sections.forEach(section => {
                        if (section.id === targetSection) {
                            section.style.display = 'block';
                        } else {
                            section.style.display = 'none';
                        }
                    });
                    resetForm(); // Reset form when switching sections
                });
            });

            // Edit book function
            window.editBook = function(bookId) {
                // Switch to manage-books section
                document.querySelector('.admin-nav-item[data-section="manage-books"]').click();

                // Fetch book data via AJAX
                fetch('books.php?edit_id=' + bookId)
                    .then(response => response.json())
                    .then(book => {
                        document.getElementById('book_id').value = book.id;
                        document.getElementById('title').value = book.title;
                        document.getElementById('author').value = book.author;
                        document.getElementById('description').value = book.description;
                        document.getElementById('category').value = book.category;
                        submitButton.textContent = 'Modifier le livre';
                        cancelButton.style.display = 'inline-block';
                        document.getElementById('book_file').required = false; // File is not required for edit mode

                        // Display current cover image if exists
                        const currentCoverDiv = form.querySelector('.current-cover');
                        if (book.cover_image) {
                            if (currentCoverDiv) {
                                currentCoverDiv.querySelector('img').src = book.cover_image;
                                currentCoverDiv.style.display = 'block';
                            } else {
                                // Create if it doesn't exist (should be handled by PHP now)
                            }
                        } else {
                            if (currentCoverDiv) currentCoverDiv.style.display = 'none';
                        }

                        // Display current file link if exists
                        const currentFileLinkContainer = form.querySelector('p a[target="_blank"]');
                        if (book.file_path) {
                            if (currentFileLinkContainer) {
                                currentFileLinkContainer.href = book.file_path;
                                currentFileLinkContainer.parentElement.style.display = 'block';
                            } else {
                                // Create if it doesn't exist (should be handled by PHP now)
                            }
                        } else {
                            if (currentFileLinkContainer) currentFileLinkContainer.parentElement.style.display = 'none';
                        }
                    })
                    .catch(error => console.error('Error fetching book data:', error));
            };

            // Cancel edit button functionality
            cancelButton.addEventListener('click', function() {
                resetForm();
            });

            // Initial form reset in case of page load with edit_id
            if (document.getElementById('book_id').value !== '') {
                submitButton.textContent = 'Modifier le livre';
                cancelButton.style.display = 'inline-block';
                document.getElementById('book_file').required = false;
            }
        });
    </script>
</body>
</html>