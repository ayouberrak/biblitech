<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_id']) && isset($_POST['book_id'])) {
    $comment_id = (int)$_POST['comment_id'];
    $book_id = (int)$_POST['book_id'];
    $user_id = $_SESSION['user_id'];

    // Vérifier si l'utilisateur est bien l'auteur du commentaire
    $stmt = $pdo->prepare("SELECT user_id FROM comments WHERE id = ?");
    $stmt->execute([$comment_id]);
    $comment = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($comment && $comment['user_id'] == $user_id) {
        $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ? AND user_id = ?");
        $stmt->execute([$comment_id, $user_id]);
    }

    header("Location: book.php?id=$book_id#comments");
    exit;
}

header('Location: index.php');
exit;
?>