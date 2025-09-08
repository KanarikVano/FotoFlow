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
        $login = $_SESSION['login'];
        $user_id = $_SESSION['user_id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $category = $_POST['category'];
        $photo_name = $_FILES['photo']['name'];
        $uploadDir = "images/{$category}/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $uploadFile = $uploadDir . $login . '_' . basename($photo_name);

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadFile)) {

            $stmt = $pdo->prepare("INSERT INTO photos (user_id, category_id, title, description, file_name, file_path) VALUES 
            (:user_id, (SELECT id FROM categories WHERE name=:category), :title, :description, :file_name,:file_path)");
            $stmt->execute([
                'user_id' => $user_id,
                'category' => $category,
                'title' => $title,
                'description' => $description,
                'file_name'=> $photo_name,
                'file_path' => $uploadFile
            ]);

            $_SESSION["message"] = "Фото успешно загружено!";
            header("Location: upload.php");
            exit();
        } else {
            $_SESSION["message"] = "Ошибка загрузки фото.";
            header("Location: upload.php.php");
            exit();
        }
    }
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}


?>