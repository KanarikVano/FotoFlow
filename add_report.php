<?php
session_start();
require_once("db.php");

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['photo_id'])) {
    $photo_id = $_POST['photo_id'];
    $user_id = $_SESSION['user_id'];
    $reason = $_POST['reason'];
    $details = $_POST['details'] ?? '';
    
    try {
        $stmt = $pdo->prepare("INSERT INTO reports (photo_id, user_id, reason, details) 
                              VALUES (:photo_id, :user_id, :reason, :details)");
        $stmt->execute([
            'photo_id' => $photo_id,
            'user_id' => $user_id,
            'reason' => $reason,
            'details' => $details
        ]);
        
        $_SESSION['message'] = "Жалоба успешно отправлена на модерацию";
    } catch (PDOException $e) {
        $_SESSION['message'] = "Ошибка при отправке жалобы: " . $e->getMessage();
    }
    
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

header("Location: index.php");
exit();
?>