<?php
session_start();
require("db.php");

// Динамические мета-теги для разных страниц
$page_title = "FotoFlow - Платформа для обмена фотографиями";
$page_description = "Публикуйте, делитесь и находите вдохновение в фотографиях на FotoFlow";
$canonical_url = "https://fotoflow.com" . $_SERVER['REQUEST_URI'];

if (basename($_SERVER['PHP_SELF']) === 'index.php') {
    $page_title = "Главная | Фотохостинг FotoFlow";
    $page_description = "Лучшие фотографии нашего сообщества. Присоединяйтесь и делитесь своими работами!";
} elseif (basename($_SERVER['PHP_SELF']) === 'user.php') {
    $page_title = "Личный кабинет | " . htmlspecialchars($_SESSION['login']) . " | FotoFlow";
    $page_description = "Ваши фотографии и настройки профиля на FotoFlow";
}
?>
<!DOCTYPE html>
<html lang="ru" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <meta name="description" content="<?= $page_description ?>">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?= $canonical_url ?>">
    
    <!-- Open Graph / Социальные сети -->
    <meta property="og:title" content="<?= $page_title ?>">
    <meta property="og:description" content="<?= $page_description ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= $canonical_url ?>">
    <meta property="og:image" content="https://fotoflow.com/images/og-default.jpg">
    <meta property="og:site_name" content="FotoFlow">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $page_title ?>">
    <meta name="twitter:description" content="<?= $page_description ?>">
    
    <!-- Favicon -->
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    
    <!-- Основные стили -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="./slick-1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="./slick-1.8.1/slick/slick-theme.css"/>
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="style.css" as="style">
</head>
<body>
    <header class="bg-white shadow-sm">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light py-3">
                <div class="container-fluid">
                    <a class="navbar-brand d-flex align-items-center" href="index.php">
                        <img src="Logo.svg" alt="Логотип" height="40" class="me-2">
                        <h1 class="h4 mb-0 text-primary">FotoFlow</h1>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto">
                            <?php if (isset($_SESSION['login'])): ?>
                                <li class="nav-item">
                                    <a href="user.php" class="nav-link">Личный кабинет</a>
                                </li>
                                <li class="nav-item">
                                    <a href="upload.php" class="nav-link">Выложить фото</a>
                                </li>
                                <?php if ($_SESSION['role'] === 1): ?>
                                    <li class="nav-item">
                                        <a href="admin.php" class="nav-link">Админка</a>
                                    </li>
                                <?php endif; ?>
                                <li class="nav-item">
                                    <a href="logout.php" class="nav-link">Выйти</a>
                                </li>
                            <?php else: ?>
                                <li class="nav-item">
                                    <a href="register.php" class="nav-link">Регистрация</a>
                                </li>
                                <li class="nav-item">
                                    <a href="login.php" class="nav-link">Авторизация</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link" onclick="showAuthWarning()">Выложить фото</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <?php if(isset($_SESSION["message"])) { ?>
        <div class="container mt-3">
            <div class="alert alert-<?= 
                ($_SESSION["message"] == "Регистрация успешна." || 
                 $_SESSION["message"] == "Фото успешно загружено!" || 
                 $_SESSION["message"] == "Фото успешно обновлено!" ||
                 $_SESSION["message"] == "Аватар успешно обновлен!" ||
                 $_SESSION["message"] == "Комментарий успешно удален" ||
                 $_SESSION['message'] == "Жалоба успешно отправлена на модерацию" ||
                 $_SESSION['message'] == "Фото и все связанные жалобы удалены" ||
                 $_SESSION['message'] == "Все жалобы на фото отклонены") ? 'success' : 'danger' 
            ?> alert-dismissible fade show" role="alert">
                <?= $_SESSION["message"] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        <?php unset($_SESSION["message"]); ?>
    <?php } ?>

    <script>
        function showAuthWarning() {
            const alertHTML = `
                <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                    <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="toast-header bg-danger text-white">
                            <strong class="me-auto">Внимание</strong>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body">
                            Вы не авторизованы! Пожалуйста, зарегистрируйтесь или войдите в систему.
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', alertHTML);
            setTimeout(() => {
                document.querySelector('.toast').remove();
            }, 5000);
        }
    </script>