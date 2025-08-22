<?php
require_once 'config.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Tous les champs sont obligatoires";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email invalide";
    } else {
        // Envoyer l'email
        $to = "contact@bibliotech.fr";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        $email_content = "Nom: $name\n";
        $email_content .= "Email: $email\n\n";
        $email_content .= "Message:\n$message";
        
        if (mail($to, $subject, $email_content, $headers)) {
            $success = "Votre message a été envoyé avec succès";
        } else {
            $error = "Une erreur est survenue lors de l'envoi du message";
        }
    }
}
require_once 'includes/navbar.php';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - BiblioTech</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    

    <main class="contact-page">
        <div class="container">
            <h1>Contactez-nous</h1>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="contact-grid">
                <div class="contact-info">
                    <h2>Nos coordonnées</h2>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>123 Rue de la Bibliothèque<br>75000 Paris, France</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <p>01 23 45 67 89</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <p>contact@bibliotech.fr</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <p>Lun-Ven: 9h-18h<br>Sam: 10h-16h</p>
                    </div>
                </div>

                <form class="contact-form" method="POST">
                    <div class="form-group">
                        <label>Nom complet</label>
                        <input type="text" name="name" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label>Sujet</label>
                        <input type="text" name="subject" required>
                    </div>

                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" rows="6" required></textarea>
                    </div>

                    <button type="submit" class="btn-primary">Envoyer le message</button>
                </form>
            </div>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>

    <script src="js/main.js"></script>
</body>
</html>