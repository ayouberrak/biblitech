<?php
session_start();
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Vérifier si l'ID du livre est fourni dans l'URL
if (!isset($_GET['id'])) {
    header('Location: index.php'); // Rediriger si l'ID n'est pas fourni
    exit();
}

$book_id = $_GET['id']; // Récupérer l'ID du livre depuis l'URL

// Récupérer le chemin du fichier PDF et le titre depuis la base de données
$stmt = $pdo->prepare("SELECT file_path, title FROM books WHERE id = :id");
$stmt->execute(['id' => $book_id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérifier si le livre et le chemin du fichier existent
if ($book && !empty($book['file_path'])) {
    $file = $book['file_path'];
    $title = $book['title'];

    // Vérifier si le fichier existe sur le serveur
    if (file_exists($file)) {
        // Définir les en-têtes pour le téléchargement du fichier
        header('Content-Description: File Transfer');
        header('Content-Type: application/pdf'); // Type MIME pour les fichiers PDF
        header('Content-Disposition: attachment; filename="' . $title . '.pdf"'); // Nom du fichier téléchargé
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file)); // Taille du fichier
        
        // Lire le fichier et l'envoyer au navigateur
        readfile($file);
        exit;
    } else {
        echo "Le fichier n'existe pas sur le serveur à l'emplacement spécifié.";
    }
} else {
    echo "Chemin du fichier non trouvé pour ce livre dans la base de données.";
}
?>