<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Mise à jour du profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = trim($_POST['new_password']);
    
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (password_verify($current_password, $user['password'])) {
        if ($new_password) {
            $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET email = ?, password = ? WHERE id = ?");
            $stmt->execute([$email, $password_hash, $user_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
            $stmt->execute([$email, $user_id]);
        }
        $success = "Profil mis à jour avec succès";
    } else {
        $error = "Mot de passe actuel incorrect";
    }
}
require_once 'includes/navbar.php';

// Informations de l'utilisateur
$stmt = $pdo->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Historique des téléchargements
$stmt = $pdo->prepare("
    SELECT b.title, b.author, d.download_date 
    FROM downloads d
    JOIN books b ON d.book_id = b.id
    WHERE d.user_id = ?
    ORDER BY d.download_date DESC
    LIMIT 10
");
$stmt->execute([$user_id]);
$downloads = $stmt->fetchAll();

// Notifications non lues
$stmt = $pdo->prepare("
    SELECT id, message, created_at 
    FROM notifications 
    WHERE user_id = ? AND is_read = 0
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - BiblioTech</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

    <div class="container profile-container">
        <h1>Mon profil</h1>

        <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="profile-nav">
            <a href="#personal-info" class="profile-nav-link active" data-section="personal-info"><i class="fas fa-user"></i> Informations personnelles</a>
            <a href="#notifications" class="profile-nav-link" data-section="notifications"><i class="fas fa-bell"></i> Notifications</a>
            <a href="#downloads" class="profile-nav-link" data-section="downloads"><i class="fas fa-download"></i> Historique des téléchargements</a>
        </div>

        <div id="personal-info" class="profile-section active">
            <h3>Informations personnelles</h3>
            <form method="POST" class="profile-form">
                <div class="form-group">
                    <label>Nom d'utilisateur</label>
                    <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Mot de passe actuel</label>
                    <input type="password" name="current_password" required>
                </div>

                <div class="form-group">
                    <label>Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                    <input type="password" name="new_password">
                </div>

                <button type="submit" class="btn-primary">Mettre à jour</button>
            </form>
        </div>

        <div id="notifications" class="profile-section">
            <h3>Notifications</h3>
            <?php if ($notifications): ?>
            <div class="notifications-list">
                <?php foreach ($notifications as $notif): ?>
                <div class="notification-item">
                    <p class="notification-message"><?php echo htmlspecialchars($notif['message']); ?></p>
                    <span class="notification-date"><?php echo date('d/m/Y H:i', strtotime($notif['created_at'])); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p>Aucune notification non lue</p>
            <?php endif; ?>
        </div>

        <div id="downloads" class="profile-section">
            <h3>Historique des téléchargements</h3>
            <?php if ($downloads): ?>
            <table class="downloads-table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Date de téléchargement</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($downloads as $download): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($download['title']); ?></td>
                        <td><?php echo htmlspecialchars($download['author']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($download['download_date'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p>Aucun téléchargement</p>
            <?php endif; ?>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.profile-nav-link');
            const sections = document.querySelectorAll('.profile-section');

            function showSection(sectionId) {
                sections.forEach(section => {
                    section.classList.remove('active');
                });
                document.getElementById(sectionId).classList.add('active');
            }

            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    navLinks.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                    const sectionId = this.getAttribute('data-section');
                    showSection(sectionId);
                });
            });

            // Show initial section based on hash or default to personal-info
            const initialSection = window.location.hash ? window.location.hash.substring(1) : 'personal-info';
            const initialLink = document.querySelector(`.profile-nav-link[data-section="${initialSection}"]`);
            if (initialLink) {
                initialLink.classList.add('active');
                showSection(initialSection);
            } else {
                 document.querySelector('.profile-nav-link[data-section="personal-info"]').classList.add('active');
                 showSection('personal-info');
            }
        });
    </script>
</body>
</html>