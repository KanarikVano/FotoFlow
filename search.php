<?php
require("db.php");
header('Content-Type: text/html');

try {
    // Получаем параметры поиска
    $query = $_GET['query'] ?? '';
    $category_id = $_GET['category_id'] ?? null;

    // Формируем SQL запрос
    $sql = "SELECT photos.*, users.login, users.avatar_path 
            FROM photos 
            INNER JOIN users ON photos.user_id = users.id 
            WHERE 1=1";
    
    $params = [];

    if (!empty($query)) {
        $sql .= " AND photos.title LIKE :query";
        $params['query'] = "%$query%";
    }

    if (!empty($category_id) && $category_id !== 'all') {
        $sql .= " AND photos.category_id = :category_id";
        $params['category_id'] = $category_id;
    }

    $sql .= " ORDER BY photos.uploaded_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Получаем комментарии для фотографий
    if (!empty($photos)) {
        $photos_ids = array_column($photos, 'id');
        $placeholders = implode(',', array_fill(0, count($photos_ids), '?'));
        
        $stmt = $pdo->prepare("SELECT comments.*, users.login, users.avatar_path 
                              FROM comments 
                              INNER JOIN users ON comments.user_id = users.id 
                              WHERE photo_id IN ($placeholders)");
        $stmt->execute($photos_ids);
        $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Включаем шаблон с фотографиями
    include 'photo_grid.php';

} catch (PDOException $e) {
    echo '<div class="col-12 text-center py-5">';
    echo '<div class="alert alert-danger">Ошибка базы данных: ' . htmlspecialchars($e->getMessage()) . '</div>';
    echo '</div>';
}
?>