<?php
require_once 'config.php';

// Récupérer les derniers livres ajoutés
$latest_books = $pdo->query("
    SELECT * FROM books 
    ORDER BY created_at DESC 
    LIMIT 6
")->fetchAll();
require_once 'includes/navbar.php';
// Récupérer les livres les plus téléchargés
$popular_books = $pdo->query("
    SELECT b.*, COUNT(d.id) as download_count 
    FROM books b 
    LEFT JOIN downloads d ON b.id = d.book_id 
    GROUP BY b.id 
    ORDER BY download_count DESC 
    LIMIT 6
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioTech - Votre bibliothèque numérique</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    

    <header class="hero">
        <div class="hero-content">
            <h1>Bienvenue sur BiblioTech</h1>
            <p>Votre bibliothèque numérique accessible partout, à tout moment</p>
            <div class="hero-buttons">
                <a href="catalogue.php" class="btn-primary">Parcourir le catalogue</a>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" class="btn-secondary">S'inscrire gratuitement</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
        <section class="features">
        <h2>Pourquoi choisir BiblioTech ?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-book-reader"></i>
                </div>
                <h3>Lecture Illimitée</h3>
                <p>Accédez à des milliers de livres numériques sans restriction</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Multi-supports</h3>
                <p>Lisez sur tous vos appareils en toute simplicité</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>24/7 Disponible</h3>
                <p>Votre bibliothèque accessible à toute heure</p>
            </div>
        </div>
    </section>
    <section class="categories">
        <h2>Catégories populaires</h2>
        <div class="categories-grid">
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <h3>Informatique</h3>
                <p>Découvrez nos ressources en programmation et technologie</p>
                <a href="catalogue.php?category=informatique" class="category-link">Explorer <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-flask"></i>
                </div>
                <h3>Sciences</h3>
                <p>Explorez notre collection scientifique variée</p>
                <a href="catalogue.php?category=sciences" class="category-link">Explorer <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3>Littérature</h3>
                <p>Plongez dans notre sélection de classiques et nouveautés</p>
                <a href="catalogue.php?category=litterature" class="category-link">Explorer <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>
    <section class="cta">
        <div class="cta-content">
            <h2>Prêt à commencer votre voyage littéraire ?</h2>
            <p>Rejoignez notre communauté de lecteurs passionnés dès aujourd'hui</p>
            <div class="cta-buttons">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" class="btn-primary">S'inscrire gratuitement</a>
                <?php endif; ?>
                <a href="catalogue.php" class="btn-secondary">Parcourir le catalogue</a>
            </div>
        </div>
    </section>

        

        

        

    <?php require_once 'includes/footer.php'; ?>

    <script src="js/main.js"></script>
</body>
</html>