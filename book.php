<?php
require_once 'config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: catalogue.php');
    exit;
}

$book_id = (int)$_GET['id'];

// Récupérer les détails du livre
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = :id"); // Supprime la jointure avec categories
$stmt->execute(['id' => $book_id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    header('Location: catalogue.php');
    exit;
}
require_once 'includes/navbar.php';

// Récupérer les livres de la même catégorie
$stmt = $pdo->prepare("SELECT * FROM books WHERE category = ? AND id != ? LIMIT 4");
$stmt->execute([$book['category'], $book_id]);
$similar_books = $stmt->fetchAll();

// Gérer les commentaires
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $comment = trim($_POST['comment']);
    if (!empty($comment)) {
        $stmt = $pdo->prepare("INSERT INTO comments (book_id, user_id, content, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$book_id, $_SESSION['user_id'], $comment]);
        header("Location: book.php?id=$book_id#comments");
        exit;
    }
}

// Récupérer les commentaires
$stmt = $pdo->prepare("
    SELECT c.*, u.username 
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.book_id = ? 
    ORDER BY c.created_at DESC
");
$stmt->execute([$book_id]);
$comments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book['title']); ?> - BiblioTech</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="book.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    

    <main class="book-details">
        <div class="container">
            <div class="book-header">
                <h1><?php echo htmlspecialchars($book['title']); ?></h1>
                <p class="author">par <?php echo htmlspecialchars($book['author']); ?></p>
                <p class="category"><?php echo htmlspecialchars($book['category']); ?></p>
            </div>

            <div class="book-content">
                <div class="book-cover-details">
                    <?php if (!empty($book['cover_image']) && file_exists('uploads/covers/' . $book['cover_image'])): ?>
                        <img src="uploads/covers/<?php echo htmlspecialchars($book['cover_image']); ?>" 
                             alt="<?php echo htmlspecialchars($book['title']); ?>" class="book-cover-large">
                    <?php else: ?>
                        <div class="no-cover-large">
                            <i class="fas fa-book"></i>
                            <span>Pas de couverture</span>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="book-info">
                    <p class="description"><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>

                    <div class="book-details-meta">
                        <p><i class="fas fa-bookmark"></i> <strong>Catégorie:</strong> <?php echo htmlspecialchars($book['category']); ?></p>
                        <?php if (!empty($book['publication_date'])): ?>
                            <p><i class="fas fa-calendar-alt"></i> <strong>Date de publication:</strong> <?php echo htmlspecialchars($book['publication_date']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($book['pages'])): ?>
                            <p><i class="fas fa-file-alt"></i> <strong>Pages:</strong> <?php echo htmlspecialchars($book['pages']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($book['language'])): ?>
                            <p><i class="fas fa-language"></i> <strong>Langue:</strong> <?php echo htmlspecialchars($book['language']); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="download.php?id=<?php echo $book['id']; ?>" class="download-btn">
                            <i class="fas fa-download"></i> Télécharger maintenant
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="download-btn">
                            <i class="fas fa-lock"></i> Connectez-vous pour télécharger
                        </a>
                    <?php endif; ?>
                </div>

                <div class="comments-section" id="comments">
                    <h2>Commentaires</h2>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form class="comment-form" method="POST">
                            <textarea name="comment" rows="4" placeholder="Votre commentaire..." required></textarea>
                            <button type="submit"><i class="fas fa-paper-plane"></i> Publier</button>                        </form>
                    <?php endif; ?>

                    <div class="comments-list">
                        <?php foreach ($comments as $comment): ?>
                            <div class="comment">
                                <div class="comment-header">
                                    <span class="username"><?php echo htmlspecialchars($comment['username']); ?></span>
                                    <span class="date"><?php echo date('d/m/Y H:i', strtotime($comment['created_at'])); ?></span>
                                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $comment['user_id']): ?>
                                        <form action="delete_comment.php" method="POST" class="delete-comment-form" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce commentaire ?');">
                                            <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                                            <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
                                            <button type="submit" class="delete-comment-btn"><i class="fas fa-trash-alt"></i> Supprimer</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                                <p><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <?php if (!empty($similar_books)): ?>
            <div class="similar-books">
                <h2>Livres similaires</h2>
                <div class="books-grid">
                    <?php foreach ($similar_books as $similar): ?>
                        <div class="book-card">
                            <div class="book-cover">
                                <?php if (!empty($similar['cover_image']) && file_exists('uploads/covers/' . $similar['cover_image'])): ?>
                                    <img src="uploads/covers/<?php echo htmlspecialchars($similar['cover_image']); ?>" 
                                         alt="<?php echo htmlspecialchars($similar['title']); ?>">
                                <?php else: ?>
                                    <div class="no-cover">
                                        <i class="fas fa-book"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="book-overlay">
                                    <a href="book.php?id=<?php echo $similar['id']; ?>" class="btn-view">
                                        <i class="fas fa-eye"></i> Voir plus
                                    </a>
                                </div>
                            </div>
                            <div class="book-info">
                                <h3><?php echo htmlspecialchars($similar['title']); ?></h3>
                                <p class="author">
                                    <i class="fas fa-user-edit"></i>
                                    <?php echo htmlspecialchars($similar['author']); ?>
                                </p>
                                <div class="book-meta">
                                    <span class="category">
                                        <i class="fas fa-bookmark"></i>
                                        <?php echo htmlspecialchars($similar['category']); ?>
                                    </span>
                                    <!-- Vous pouvez ajouter le nombre de téléchargements si disponible dans la requête -->
                                    <!-- <span class="downloads">
                                        <i class="fas fa-download"></i>
                                        <?php // echo isset($similar['download_count']) ? $similar['download_count'] : 0; ?>
                                    </span> -->
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>
</body>
</html>

