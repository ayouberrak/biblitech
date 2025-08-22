<?php
require_once '../config.php';

// Vérification des droits administrateur
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../login.php");
    exit();
}

// Envoi de notification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message']);
    $target = $_POST['target'];
    
    if ($target === 'all') {
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) SELECT id, ? FROM users");
        $stmt->execute([$message]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $stmt->execute([$target, $message]);
    }
    
    // Envoi par email si configuré
    if (isset($_POST['send_email'])) {
        $email_query = $target === 'all' 
            ? "SELECT email FROM users" 
            : "SELECT email FROM users WHERE id = ?";
            
        $stmt = $pdo->prepare($email_query);
        $stmt->execute($target === 'all' ? [] : [$target]);
        $emails = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        foreach ($emails as $email) {
            mail($email, "Notification BiblioTech", $message);
        }
    }
    
    header("Location: notifications.php?success=1");
    exit();
}

// Liste des notifications récentes
$notifications = $pdo->query("
    SELECT n.*, u.username, u.email
    FROM notifications n
    JOIN users u ON n.user_id = u.id
    ORDER BY n.created_at DESC
    LIMIT 50
")->fetchAll();

// Liste des utilisateurs pour le ciblage
$users = $pdo->query("SELECT id, username, email FROM users ORDER BY username")->fetchAll();

// Déterminer la vue actuelle
$current_view = isset($_GET['view']) && $_GET['view'] === 'history' ? 'history' : 'manage';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des notifications - BiblioTech</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <?php require_once 'includes/navbar.php'; // Include the navbar ?>

    <div class="container">
        <div class="admin-nav">
            <a href="#" class="admin-nav-item <?php echo ($current_view === 'manage') ? 'active' : ''; ?>" data-view="manage"><i class="fas fa-bell"></i> Gestion des notifications</a>
            <a href="#" class="admin-nav-item <?php echo ($current_view === 'history') ? 'active' : ''; ?>" data-view="history"><i class="fas fa-history"></i> Historique des notifications</a>
        </div>

        <h2 id="section-title"><i class="fas fa-bell"></i> Gestion des notifications</h2>

        <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Notification envoyée avec succès</div>
        <?php endif; ?>

        <div id="manage-notifications-section" class="content-section">
            <form class="notification-form admin-form" method="POST">
                <div class="form-group">
                    <label for="target"><i class="fas fa-user-tag"></i> Destinataire</label>
                    <select name="target" id="target" required>
                        <option value="all">Tous les utilisateurs</option>
                        <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user['id']; ?>">
                            <?php echo htmlspecialchars($user['username']); ?> (<?php echo $user['email']; ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message"><i class="fas fa-envelope"></i> Message</label>
                    <textarea name="message" id="message" required placeholder="Votre message de notification..."></textarea>
                </div>

                <div class="form-group checkbox-group">
                    <label for="send_email">
                        <input type="checkbox" name="send_email" id="send_email" value="1">
                        <i class="fas fa-paper-plane"></i> Envoyer également par email
                    </label>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Envoyer la notification</button>
            </form>
        </div>

        <div id="history-notifications-section" class="content-section">
            <div class="notifications-list">
                <table class="admin-table responsive-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-calendar-alt"></i> Date</th>
                            <th><i class="fas fa-user"></i> Destinataire</th>
                            <th><i class="fas fa-comment-dots"></i> Message</th>
                            <th><i class="fas fa-eye"></i> Lu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($notifications as $notif): ?>
                        <tr>
                            <td data-label="Date"><?php echo date('d/m/Y H:i', strtotime($notif['created_at'])); ?></td>
                            <td data-label="Destinataire"><?php echo htmlspecialchars($notif['username']); ?></td>
                            <td data-label="Message"><?php echo htmlspecialchars($notif['message']); ?></td>
                            <td data-label="Lu"><?php echo $notif['is_read'] ? '<i class="fas fa-check-circle text-success"></i> Oui' : '<i class="fas fa-times-circle text-danger"></i> Non'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const manageSection = document.getElementById('manage-notifications-section');
            const historySection = document.getElementById('history-notifications-section');
            const navItems = document.querySelectorAll('.admin-nav-item');
            const sectionTitle = document.getElementById('section-title');

            function showSection(view) {
                if (view === 'manage') {
                    manageSection.style.display = 'block';
                    historySection.style.display = 'none';
                    sectionTitle.innerHTML = '<i class="fas fa-bell"></i> Gestion des notifications';
                } else if (view === 'history') {
                    manageSection.style.display = 'none';
                    historySection.style.display = 'block';
                    sectionTitle.innerHTML = '<i class="fas fa-history"></i> Historique des notifications';
                }

                navItems.forEach(item => {
                    if (item.dataset.view === view) {
                        item.classList.add('active');
                    } else {
                        item.classList.remove('active');
                    }
                });
            }

            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const view = this.dataset.view;
                    showSection(view);
                    // Update URL without reloading
                    history.pushState({view: view}, '', `notifications.php?view=${view}`);
                });
            });

            // Initial display based on URL parameter
            const urlParams = new URLSearchParams(window.location.search);
            const initialView = urlParams.get('view') || 'manage';
            showSection(initialView);
        });
    </script>
</body>
</html>