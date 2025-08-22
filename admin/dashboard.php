<?php
require_once '../config.php';

// Vérification des droits administrateur
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../login.php");
    exit();
}

// Statistiques générales
$stats = [
    'total_users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'total_books' => $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn(),
    'total_downloads' => $pdo->query("SELECT COUNT(*) FROM downloads")->fetchColumn(),
    'active_users' => $pdo->query("SELECT COUNT(DISTINCT user_id) FROM downloads WHERE download_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn()
];

// Livres les plus téléchargés
$popular_books = $pdo->query("
    SELECT b.title, b.author, COUNT(d.id) as download_count 
    FROM books b 
    LEFT JOIN downloads d ON b.id = d.book_id 
    GROUP BY b.id 
    ORDER BY download_count DESC 
    LIMIT 5
")->fetchAll();

// Nouveaux utilisateurs (derniers 7 jours)
$recent_users = $pdo->query("
    SELECT username, email, created_at as registration_date
    FROM users
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ORDER BY created_at DESC
    LIMIT 5
")->fetchAll();

require_once 'includes/navbar.php';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - BiblioTech</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

    <div class="container">
        <h2>Tableau de bord</h2>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon users"><i class="fas fa-users"></i></div>
                <h3>Utilisateurs</h3>
                <p class="stat-number"><?php echo $stats['total_users']; ?></p>
                <p class="stat-detail">Utilisateurs actifs (30j) : <?php echo $stats['active_users']; ?></p>
            </div>
            <div class="stat-card">
                <div class="stat-icon books"><i class="fas fa-book"></i></div>
                <h3>Livres</h3>
                <p class="stat-number"><?php echo $stats['total_books']; ?></p>
                <p class="stat-detail">Total de livres enregistrés</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon downloads"><i class="fas fa-download"></i></div>
                <h3>Téléchargements</h3>
                <p class="stat-number"><?php echo $stats['total_downloads']; ?></p>
                <p class="stat-detail">Total de téléchargements effectués</p>
            </div>
        </div>

        <div class="dashboard-sections-wrapper">
            <div class="dashboard-section popular-books">
                <h3><i class="fas fa-chart-bar"></i> Livres les plus populaires</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Téléchargements</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($popular_books as $book): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td><?php echo $book['download_count']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="dashboard-section recent-users">
                <h3><i class="fas fa-user-plus"></i> Nouveaux utilisateurs (7 derniers jours)</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nom d'utilisateur</th>
                            <th>Email</th>
                            <th>Date d'inscription</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_users)): ?>
                        <tr>
                            <td colspan="3">Aucun nouvel utilisateur au cours des 7 derniers jours.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($recent_users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($user['registration_date']))); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php require_once 'includes/footer.php'; ?>
    <script src="js/admin.js"></script>
</body>
</html>