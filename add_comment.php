<?php
session_start();
require_once("db.php");

try {
    $pdo = new PDO($dsn, $user, $pass, $opt);

    if (!isset($_SESSION['login'])) {
        header("Location: login.php");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user_id = $_SESSION['user_id'];
        $photo_id = $_POST['photo_id'];
        $text = $_POST['text']; 

        $stmt = $pdo->prepare("INSERT INTO comments (user_id, photo_id, text) VALUES (:user_id, :photo_id, :text)");
        $stmt->execute([
            'user_id' => $user_id,
            'photo_id' => $photo_id,
            'text' => $text,
        ]);
        
        header("Location: index.php");
        exit();
    } else {
        $_SESSION["message"] = "Ошибка добавления комментария.";
        header("Location: index.php");
        exit();
    }
    
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}


?>