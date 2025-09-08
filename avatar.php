<?php
session_start();
require_once("db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $target_dir = "avatars/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = pathinfo($_FILES["avatar"]["name"], PATHINFO_EXTENSION);
    $new_filename = "avatar_" . $_SESSION['user_id'] . "_" . time() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Проверка и загрузка файла
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array(strtolower($file_extension), $allowed_types)) {
        if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
            // Обновление пути к аватарке в базе данных
            $stmt = $pdo->prepare("UPDATE users SET avatar_path = :avatar_path WHERE id = :user_id");
            $stmt->execute([
                'avatar_path' => $target_file,
                'user_id' => $_SESSION['user_id']
            ]);
            
            // Обновление пути в сессии
            $_SESSION['avatar_path'] = $target_file;
            
            $_SESSION['message'] = "Аватар успешно обновлен!";
            header("Location: user.php");
            exit();
        } else {
            $_SESSION['message'] = "Ошибка при загрузке файла.";
            header("Location: user.php");
            exit();
        }
    } else {
        $_SESSION['message'] = "Допустимые форматы: JPG, JPEG, PNG, GIF.";
        header("Location: user.php");
        exit();
    }
} else {
    $_SESSION['message'] = "Пожалуйста, загрузите файл.";
    header("Location: user.php");
    exit();
}


?>