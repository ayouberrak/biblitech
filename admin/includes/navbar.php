<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/projet/includes/css.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <a href="/projet/admin/dashboard.php" class="navbar-brand">
        <i class="fas fa-cog"></i> BiblioTech Admin
    </a>
    <ul class="navbar-nav">
        <li class="nav-item"><a href="/projet/index.php" class="nav-link"><i class="fas fa-home"></i> Retour au site</a></li>
        <li class="nav-item"><a href="/projet/admin/dashboard.php" class="nav-link <?php echo $current_page === 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
        <li class="nav-item"><a href="/projet/admin/books.php" class="nav-link <?php echo $current_page === 'books' ? 'active' : ''; ?>"><i class="fas fa-book"></i> Livres</a></li>
        <li class="nav-item"><a href="/projet/admin/users.php" class="nav-link <?php echo $current_page === 'users' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Utilisateurs</a></li>
        <li class="nav-item"><a href="/projet/admin/notifications.php" class="nav-link <?php echo $current_page === 'notifications' ? 'active' : ''; ?>"><i class="fas fa-bell"></i> Notifications</a></li>
        <li class="nav-item"><a href="/projet/logout.php" class="nav-link btn-logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
    </ul>
</nav>

<!-- Your page content will go here -->

</body>
</html>