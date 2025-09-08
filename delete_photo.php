<?php
session_start();
require_once("db.php");

try {
    if (!isset($_SESSION['login'])) {
        header("Location: login.php");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $photo = $_POST['photo'];
        $photo_id = $_POST['photo_id'];
        if (file_exists($photo)) {
            unlink($photo);
        }
        $stmt = $pdo->prepare("DELETE FROM photos WHERE id = :id");
        $stmt->execute([
            "id"=>$photo_id
        ]);
    }

    header("Location: " . ($_SESSION['role'] === 1 ? 'admin.php' : 'user.php'));
    exit();
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}


?>