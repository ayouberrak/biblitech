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
    <title>Library Management</title>
    <link rel="stylesheet" href="/projet/includes/css.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <a href="/projet/index.php" class="navbar-brand">
        <i class="fas fa-book-open"></i> Library
    </a>
    <ul class="navbar-nav">
        <li class="nav-item"><a href="/projet/index.php" class="nav-link"><i class="fas fa-home"></i> Home</a></li>
        <li class="nav-item"><a href="/projet/catalogue.php" class="nav-link"><i class="fas fa-book"></i> Catalogue</a></li>
        <li class="nav-item"><a href="/projet/contact.php" class="nav-link"><i class="fas fa-envelope"></i> Contact</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a href="/projet/profile.php" class="nav-link"><i class="fas fa-user"></i> Profile</a></li>
            <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                <li class="nav-item"><a href="/projet/admin/dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</a></li>
            <?php endif; ?>
            <li class="nav-item"><a href="/projet/logout.php" class="nav-link btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        <?php else: ?>
            <li class="nav-item"><a href="/projet/login.php" class="nav-link btn-login"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            <li class="nav-item"><a href="/projet/register.php" class="nav-link"><i class="fas fa-user-plus"></i> Register</a></li>
        <?php endif; ?>
    </ul>
</nav>

<!-- Your page content will go here -->

</body>
</html>