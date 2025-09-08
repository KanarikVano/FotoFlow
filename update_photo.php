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
        $photo_name = $_POST['photo_name'];
        $photo_id = $_POST['photo_id'];
        $user_id = $_SESSION['user_id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $category = $_POST['category'];
        $newPath = "images/{$category}/".$photo_name;

        copy($photo, $newPath);
        unlink($photo);

        $stmt = $pdo->prepare("UPDATE photos SET category_id=(SELECT id FROM categories WHERE name=:category), title=:title, description=:description, file_name=:file_name,file_path=:newPath WHERE user_id=:user_id AND id=:photo_id");
        $stmt->execute([
            'photo_id'=> $photo_id,
            'user_id'=> $user_id,
            'category' => $category,
            'title' => $title,
            'description' => $description,
            'file_name'=> $photo_name,
            'newPath' => $newPath
        ]);
    }
    $_SESSION["message"] .= "Фото успешно обновлено!";
    header("Location: user.php");
    exit();
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}


?>