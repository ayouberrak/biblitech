<?php
require_once '../config.php';

// Vérification des droits administrateur
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../login.php");
    exit();
}

// Suppression d'utilisateur
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND id != ?");
    $stmt->execute([$_GET['delete'], $_SESSION['user_id']]);
    header("Location: users.php");
    exit();
}

// Liste des utilisateurs avec leurs statistiques
$users = $pdo->query("
    SELECT u.*,
           COUNT(DISTINCT d.id) as download_count,
           MAX(d.download_date) as last_activity
    FROM users u
    LEFT JOIN downloads d ON u.id = d.user_id
    GROUP BY u.id
    ORDER BY u.created_at DESC
")->fetchAll();

// Statistiques générales des utilisateurs
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$newUsersLast7Days = $pdo->query("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)")->fetchColumn();
$totalDownloads = $pdo->query("SELECT COUNT(*) FROM downloads")->fetchColumn();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs - BiblioTech</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> <!-- Add this line -->
</head>
<body>
    <?php require_once 'includes/navbar.php'; // Include the navbar ?>

    <div class="container">
        <h2><i class="fas fa-users"></i> Gestion des utilisateurs</h2>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon users"><i class="fas fa-user-friends"></i></div>
                <h3>Utilisateurs Totaux</h3>
                <span class="stat-number"><?php echo $totalUsers; ?></span>
                <p class="stat-detail">Nombre total d'utilisateurs enregistrés</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon users"><i class="fas fa-user-plus"></i></div>
                <h3>Nouveaux Utilisateurs (7j)</h3>
                <span class="stat-number"><?php echo $newUsersLast7Days; ?></span>
                <p class="stat-detail">Utilisateurs inscrits la semaine dernière</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon downloads"><i class="fas fa-download"></i></div>
                <h3>Téléchargements Totaux</h3>
                <span class="stat-number"><?php echo $totalDownloads; ?></span>
                <p class="stat-detail">Nombre total de téléchargements de livres</p>
            </div>
        </div>

        <div class="users-list dashboard-section">
            <h3><i class="fas fa-table"></i> Liste des utilisateurs</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-user"></i> Nom d'utilisateur</th>
                        <th><i class="fas fa-envelope"></i> Email</th>
                        <th><i class="fas fa-calendar-alt"></i> Date d'inscription</th>
                        <th><i class="fas fa-download"></i> Téléchargements</th>
                        <th><i class="fas fa-history"></i> Dernière activité</th>
                        <th><i class="fas fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td data-label="Nom d'utilisateur"><?php echo htmlspecialchars($user['username']); ?></td>
                        <td data-label="Email"><?php echo htmlspecialchars($user['email']); ?></td>
                        <td data-label="Date d'inscription"><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                        <td data-label="Téléchargements"><?php echo $user['download_count']; ?></td>
                        <td data-label="Dernière activité">
                            <?php 
                            echo $user['last_activity'] 
                                ? date('d/m/Y H:i', strtotime($user['last_activity']))
                                : '<span class="text-muted">Aucune activité</span>';
                            ?>
                        </td>
                        <td data-label="Actions">
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                            <a href="?delete=<?php echo $user['id']; ?>" class="btn-delete" title="Supprimer l'utilisateur"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')"><i class="fas fa-trash-alt"></i> Supprimer</a>
                            <?php else: ?>
                                <span class="text-muted"><i class="fas fa-ban"></i> Impossible de supprimer</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php require_once 'includes/footer.php'; // Include the footer ?>
</body>
</html>