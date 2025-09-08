<?php
session_start();
require_once("db.php");

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 1) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['photo_id'])) {
    $photo_id = $_POST['photo_id'];
    $action = $_POST['action'] ?? '';
    
    try {
        $pdo->beginTransaction();
        
        if ($action === 'delete') {
            // Удаление фото и всех связанных данных
            $stmt = $pdo->prepare("DELETE FROM photos WHERE id = ?");
            $stmt->execute([$photo_id]);
            
            $_SESSION['message'] = "Фото и все связанные жалобы удалены";
        } 
        elseif ($action === 'dismiss') {
            // Отклонение всех жалоб на фото
            $stmt = $pdo->prepare("UPDATE reports SET status = 'dismissed' WHERE photo_id = ?");
            $stmt->execute([$photo_id]);
            
            $_SESSION['message'] = "Все жалобы на фото отклонены";
        }
        
        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        $_SESSION['message'] = "Ошибка при модерации: " . $e->getMessage();
    }
    
    header("Location: admin.php");
    exit();
}

header("Location: admin.php");
exit();
?>