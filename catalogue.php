<?php
require_once 'config.php';

// Récupérer tous les livres avec pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12; // Nombre de livres par page
$offset = ($page - 1) * $limit;

// Filtres
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'recent';
$format = isset($_GET['format']) ? trim($_GET['format']) : '';
require_once 'includes/navbar.php';

// Construction de la requête
$query = "SELECT b.*, COUNT(d.id) as download_count 
          FROM books b 
          LEFT JOIN downloads d ON b.id = d.book_id 
          WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (b.title LIKE ? OR b.author LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category) {
    $query .= " AND b.category = ?";
    $params[] = $category;
}

if ($format) {
    $query .= " AND b.file_type = ?";
    $params[] = strtoupper($format);
}

$query .= " GROUP BY b.id";

// Ajout du tri
switch ($sort) {
    case 'title':
        $query .= " ORDER BY b.title ASC";
        break;
    case 'author':
        $query .= " ORDER BY b.author ASC";
        break;
    case 'popular':
        $query .= " ORDER BY download_count DESC";
        break;
    case 'recent':
    default:
        $query .= " ORDER BY b.created_at DESC";
        break;
}

// Ajout de la pagination
$query .= sprintf(" LIMIT %d OFFSET %d", $limit, $offset);

// Exécuter la requête
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$books = $stmt->fetchAll();

// Compter le nombre total de livres
$countQuery = "SELECT COUNT(DISTINCT b.id) FROM books b WHERE 1=1";
if ($search) {
    $countQuery .= " AND (b.title LIKE ? OR b.author LIKE ?)";
}
if ($category) {
    $countQuery .= " AND b.category = ?";
}
if ($format) {
    $countQuery .= " AND b.file_type = ?";
}

$stmt = $pdo->prepare($countQuery);
$stmt->execute($params);
$total = $stmt->fetchColumn();
$pages = ceil($total / $limit);

// Récupérer les catégories pour le filtre
$categories = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
// Remplacer la requête des catégories par
$categories = ['Informatique', 'Sciences', 'Littérature'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue - BiblioTech</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    

    <main class="catalogue-page">
        <div class="catalogue-container">
            <!-- Barre de recherche latérale -->
            <aside class="search-sidebar">
                <h2 class="search-title">
                    <i class="fas fa-filter"></i>
                    Filtres de recherche
                </h2>
                <form class="search-form" method="GET">
                    <div class="search-group">
                        <div class="search-input">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" placeholder="Rechercher par titre ou auteur..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>

                    <div class="filter-group">
                        <label>
                            <i class="fas fa-bookmark"></i>
                            Catégorie
                        </label>
                        <select name="category" class="category-select">
                            <option value="">Toutes les catégories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category === $cat ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>
                            <i class="fas fa-sort-amount-down"></i>
                            Trier par
                        </label>
                        <select name="sort" class="sort-select">
                            <option value="recent" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'recent' ? 'selected' : ''; ?>>Plus récents</option>
                            <option value="title" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'title' ? 'selected' : ''; ?>>Titre (A-Z)</option>
                            <option value="author" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'author' ? 'selected' : ''; ?>>Auteur (A-Z)</option>
                            <option value="popular" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'popular' ? 'selected' : ''; ?>>Plus populaires</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>
                            <i class="fas fa-file-alt"></i>
                            Format
                        </label>
                        <select name="format" class="format-select">
                            <option value="">Tous les formats</option>
                            <option value="pdf" <?php echo isset($_GET['format']) && $_GET['format'] === 'pdf' ? 'selected' : ''; ?>>PDF</option>
                            <option value="epub" <?php echo isset($_GET['format']) && $_GET['format'] === 'epub' ? 'selected' : ''; ?>>EPUB</option>
                        </select>
                    </div>

                    <button type="submit" class="search-button">
                        <i class="fas fa-search"></i>
                        Rechercher
                    </button>
                </form>
            </aside>

            <!-- Grille des livres -->
            <div class="books-content">
                <h1>Catalogue des livres</h1>
                <div class="books-grid">
                    <?php foreach ($books as $book): ?>
                    <div class="book-card">
                        <div class="book-cover">
                            <?php if (!empty($book['cover_image']) && file_exists('uploads/covers/' . $book['cover_image'])): ?>
                                <img src="uploads/covers/<?php echo htmlspecialchars($book['cover_image']); ?>" 
                                     alt="<?php echo htmlspecialchars($book['title']); ?>">
                            <?php else: ?>
                                <div class="no-cover">
                                    <i class="fas fa-book"></i>
                                </div>
                            <?php endif; ?>
                            <div class="book-overlay">
                                <a href="book.php?id=<?php echo $book['id']; ?>" class="btn-view">
                                    <i class="fas fa-eye"></i> Voir plus
                                </a>
                            </div>
                        </div>
                        <div class="book-info">
                            <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                            <p class="author">
                                <i class="fas fa-user-edit"></i>
                                <?php echo htmlspecialchars($book['author']); ?>
                            </p>
                            <div class="book-meta">
                                <span class="category">
                                    <i class="fas fa-bookmark"></i>
                                    <?php echo htmlspecialchars($book['category']); ?>
                                </span>
                                <span class="downloads">
                                    <i class="fas fa-download"></i>
                                    <?php echo isset($book['download_count']) ? $book['download_count'] : 0; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($pages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&sort=<?php echo urlencode($sort); ?>&format=<?php echo urlencode($format); ?>" 
                           class="<?php echo $page === $i ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>
</body>
</html>