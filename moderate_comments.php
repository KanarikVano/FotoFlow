<?php
session_start();
require_once("db.php");

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 1) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_id'])) {
    $comment_id = $_POST['comment_id'];
    $photo_id = $_POST['photo_id'] ?? null;
    
    try {
        $pdo->beginTransaction();
        
        // Удаление комментария
        $stmt = $pdo->prepare("DELETE FROM comments WHERE id = :comment_id");
        $stmt->execute(['comment_id' => $comment_id]);
        
        $pdo->commit();
        
        $_SESSION['message'] = "Комментарий успешно удален";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $_SESSION['message'] = "Ошибка при удалении комментария: " . $e->getMessage();
    }
    
    // Перенаправление обратно к фотографии
    if ($photo_id) {
        header("Location: index.php#photo-$photo_id");
    } else {
        header("Location: index.php");
    }
    exit();
}

header("Location: index.php");
exit();
?>