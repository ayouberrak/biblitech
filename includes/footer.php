<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/projet/includes/css.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <title>Document</title>
</head>
<body>
<footer class="footer">
    <div class="footer-container">
        <div class="footer-section about">
            <h3><i class="fas fa-info-circle"></i> About Us</h3>
            <p>Our library management system provides a seamless experience for managing books, users, and notifications. Explore our vast collection and enjoy a world of knowledge.</p>
            <div class="social-links">
                <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
        <div class="footer-section links">
            <h3><i class="fas fa-link"></i> Quick Links</h3>
            <ul>
                <li><a href="/projet/index.php"><i class="fas fa-angle-right"></i> Home</a></li>
                <li><a href="/projet/catalogue.php"><i class="fas fa-angle-right"></i> Catalogue</a></li>
                <li><a href="/projet/profile.php"><i class="fas fa-angle-right"></i> Profile</a></li>
                <li><a href="/projet/contact.php"><i class="fas fa-angle-right"></i> Contact</a></li>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <li><a href="/projet/admin/dashboard.php"><i class="fas fa-angle-right"></i> Admin Dashboard</a></li>
                <?php endif; ?>
            </ul>
        </div>
        <!-- Removed Contact Us Section -->
    </div>
    <div class="footer-bottom">
        &copy; <?php echo date("Y"); ?> Library Management System. All rights reserved.
    </div>
</footer>

</body>
</html>
</body>
</html>