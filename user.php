<?php
include 'header.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$stmt1 = $pdo->prepare("SELECT * FROM photos WHERE user_id=:id");
$stmt1->execute([
    "id"=>$_SESSION['user_id']
]);
$photos = $stmt1->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $pdo->prepare("SELECT * FROM categories");
$stmt2->execute();
$categories = $stmt2->fetchAll(PDO::FETCH_ASSOC);

$stmt3 = $pdo->prepare("SELECT avatar_path FROM users WHERE id = :user_id");
$stmt3->execute(['user_id' => $_SESSION['user_id']]);
$user_data = $stmt3->fetch(PDO::FETCH_ASSOC);
$current_avatar = $user_data['avatar_path'] ?? 'avatars/default_avatar.png';
?>

<main class="wrapper py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">Профиль</h3>
                    </div>
                    <div class="card-body text-center">
                        <form action="avatar.php" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <img src="<?= htmlspecialchars($current_avatar) ?>" 
                                     class="rounded-circle mb-3 border" 
                                     width="150" height="150" 
                                     alt="Аватар <?= htmlspecialchars($_SESSION['login']) ?>"
                                     style="object-fit: cover;"
                                     itemprop="url">
                                <div class="mb-3">
                                    <label for="avatar" class="form-label">Изменить аватар</label>
                                    <input class="form-control" type="file" id="avatar" name="avatar" accept="image/*">
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-upload"></i> Обновить аватар
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="mb-1">Личный кабинет</h2>
                        <h3 class="text-primary mb-0"><?= htmlspecialchars($_SESSION['login']) ?></h3>
                    </div>
                    <a href="upload.php" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Добавить фото
                    </a>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">Ваши фотографии</h3>
                    </div>
                    <div class="card-body">
                        <?php if (count($photos) > 0) { ?>
                            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                                <?php foreach ($photos as $photo) { ?>
                                <div class="col">
                                    <div class="card h-100 shadow-sm">
                                        <img src="<?= htmlspecialchars($photo['file_path']) ?>" 
                                             class="card-img-top" 
                                             alt="<?= htmlspecialchars($photo['title']) ?>" 
                                             style="height: 200px; object-fit: cover;">
                                        <div class="card-body">
                                            <form id="update<?= $photo['id'] ?>" action="update_photo.php" method="post">
                                                <input type="hidden" name="photo_id" value="<?= $photo['id'] ?>">
                                                <input type="hidden" name="photo_name" value="<?= $photo['file_name'] ?>">
                                                <input type="hidden" name="photo" value="<?= $photo['file_path'] ?>">
                                                
                                                <div class="mb-3">
                                                    <label for="title<?= $photo['id'] ?>" class="form-label">Заголовок</label>
                                                    <input type="text" class="form-control" id="title<?= $photo['id'] ?>" 
                                                           name="title" value="<?= htmlspecialchars($photo['title']) ?>" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="description<?= $photo['id'] ?>" class="form-label">Описание</label>
                                                    <textarea class="form-control" id="description<?= $photo['id'] ?>" 
                                                              name="description" rows="2"><?= htmlspecialchars($photo['description']) ?></textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="category<?= $photo['id'] ?>" class="form-label">Категория</label>
                                                    <select name="category" id="category<?= $photo['id'] ?>" class="form-select" required>
                                                        <?php foreach ($categories as $category) { ?>
                                                            <option value="<?= $category['name'] ?>" 
                                                                <?= $photo['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($category['name']) ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </form>
                                            
                                            <form id="delete<?= $photo['id'] ?>" action="delete_photo.php" method="post">
                                                <input type="hidden" name="photo_id" value="<?= $photo['id'] ?>">
                                                <input type="hidden" name="photo" value="<?= $photo['file_path'] ?>">
                                            </form>
                                        </div>
                                        <div class="card-footer bg-transparent">
                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                <button type="submit" form="delete<?= $photo['id'] ?>" 
                                                        class="btn btn-danger btn-sm me-md-2">
                                                    <i class="bi bi-trash"></i> Удалить
                                                </button>
                                                <button type="submit" form="update<?= $photo['id'] ?>" 
                                                        class="btn btn-primary btn-sm">
                                                    <i class="bi bi-save"></i> Сохранить
                                                </button>
                                            </div>
                                            <small class="text-muted d-block mt-2">
                                                <?= (new DateTime($photo['uploaded_at']))->format('d.m.Y H:i') ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        <?php } else { ?>
                            <div class="text-center py-5">
                                <i class="bi bi-images" style="font-size: 3rem; color: #6c757d;"></i>
                                <h4 class="mt-3">У вас пока нет фотографий</h4>
                                <p class="text-muted">Добавьте свое первое фото</p>
                                <a href="upload.php" class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-lg"></i> Добавить фото
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>