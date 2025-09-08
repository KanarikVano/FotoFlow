<?php
include 'header.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 1) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT p.*, u.login, COUNT(r.id) as report_count 
                      FROM photos p
                      JOIN reports r ON p.id = r.photo_id
                      JOIN users u ON p.user_id = u.id
                      WHERE r.status = 'pending'
                      GROUP BY p.id
                      ORDER BY report_count DESC");
$stmt->execute();
$reported_photos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt1 = $pdo->prepare("SELECT photos.*, users.login FROM photos INNER JOIN users ON photos.user_id=users.id");
$stmt1->execute();
$photos = $stmt1->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="wrapper py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Панель администратора</h2>
            <div class="badge bg-primary fs-6">
                <?= $_SESSION['login'] ?>
            </div>
        </div>

        <div class="container">
            <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="reported-tab" data-bs-toggle="tab" 
                            data-bs-target="#reported" type="button" role="tab">
                        Жалобы <span class="badge bg-danger"><?= count($reported_photos) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="allphotos-tab" data-bs-toggle="tab" 
                            data-bs-target="#allphotos" type="button" role="tab">
                        Все фотографии
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="adminTabsContent">
                <!-- Вкладка с жалобами -->
                <div class="tab-pane fade show active" id="reported" role="tabpanel">
                    <?php if (count($reported_photos) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Фото</th>
                                        <th>Название</th>
                                        <th>Автор</th>
                                        <th>Жалоб</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reported_photos as $photo): ?>
                                    <tr>
                                        <td>
                                            <img src="<?= htmlspecialchars($photo['file_path']) ?>" 
                                                class="img-thumbnail" style="width: 80px; height: 60px; object-fit: cover;">
                                        </td>
                                        <td><?= htmlspecialchars($photo['title']) ?></td>
                                        <td><?= htmlspecialchars($photo['login']) ?></td>
                                        <td>
                                            <span class="badge bg-danger"><?= $photo['report_count'] ?></span>
                                            <button class="btn btn-sm btn-outline-primary ms-2" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#reportsModal<?= $photo['id'] ?>">
                                                <i class="bi bi-list"></i> Подробнее
                                            </button>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <form action="moderate_photo.php" method="post" class="me-2">
                                                    <input type="hidden" name="photo_id" value="<?= $photo['id'] ?>">
                                                    <button type="submit" name="action" value="delete" 
                                                            class="btn btn-danger">
                                                        <i class="bi bi-trash"></i> Удалить
                                                    </button>
                                                </form>
                                                <form action="moderate_photo.php" method="post">
                                                    <input type="hidden" name="photo_id" value="<?= $photo['id'] ?>">
                                                    <button type="submit" name="action" value="dismiss" 
                                                            class="btn btn-success">
                                                        <i class="bi bi-check"></i> Отклонить жалобы
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <!-- Модальное окно с деталями жалоб -->
                                    <div class="modal fade" id="reportsModal<?= $photo['id'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Жалобы на фото: <?= htmlspecialchars($photo['title']) ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <?php
                                                    $stmt = $pdo->prepare("SELECT r.*, u.login 
                                                                        FROM reports r
                                                                        JOIN users u ON r.user_id = u.id
                                                                        WHERE r.photo_id = ? AND r.status = 'pending'");
                                                    $stmt->execute([$photo['id']]);
                                                    $reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                                    ?>
                                                    
                                                    <div class="list-group">
                                                        <?php foreach ($reports as $report): ?>
                                                        <div class="list-group-item">
                                                            <div class="d-flex justify-content-between">
                                                                <div>
                                                                    <h6 class="mb-1"><?= htmlspecialchars($report['login']) ?></h6>
                                                                    <p class="mb-1"><strong>Причина:</strong> <?= htmlspecialchars($report['reason']) ?></p>
                                                                    <?php if (!empty($report['details'])): ?>
                                                                        <p class="mb-1"><strong>Детали:</strong> <?= htmlspecialchars($report['details']) ?></p>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <small class="text-muted">
                                                                    <?= (new DateTime($report['created_at']))->format('d.m.Y H:i') ?>
                                                                </small>
                                                            </div>
                                                        </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            Нет фотографий с жалобами для модерации
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Вкладка со всеми фотографиями -->
                <div class="tab-pane fade" id="allphotos" role="tabpanel">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title mb-0">Фотографии для модерации</h3>
                        </div>
                        <div class="card-body">
                            <?php if (count($photos) > 0) { ?>
                                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                                    <?php foreach ($photos as $photo) { ?>
                                    <div class="col">
                                        <div class="card h-100 shadow-sm">
                                            <img src="<?= $photo['file_path'] ?>" class="card-img-top" alt="<?= $photo['title'] ?>" style="height: 200px; object-fit: cover;">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= htmlspecialchars($photo['title']) ?></h5>
                                                <p class="card-text text-muted"><?= htmlspecialchars($photo['description']) ?></p>
                                                <p class="card-text">
                                                    <small class="text-muted">Автор: <?= htmlspecialchars($photo['login']) ?></small>
                                                </p>
                                            </div>
                                            <div class="card-footer bg-transparent">
                                                <form action="delete_photo.php" method="post" class="d-grid gap-2">
                                                    <input type="hidden" name="photo_id" value="<?= $photo['id'] ?>">
                                                    <input type="hidden" name="photo" value="<?= $photo['file_path'] ?>">
                                                    <button class="btn btn-danger btn-sm" type="submit">
                                                        <i class="bi bi-trash"></i> Удалить
                                                    </button>
                                                </form>
                                                <small class="text-muted d-block mt-2">
                                                    <?= (new DateTime($photo['uploaded_at']))->format('d.m.Y H:i') ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                            <?php } else {?>
                                <div class="tab-pane fade" id="allphotos" role="tabpanel">
                                    <div class="text-center py-5">
                                        <i class="bi bi-images" style="font-size: 3rem; color: #6c757d;"></i>
                                        <h4 class="mt-3">Нет фотографий для модерации</h4>
                                        <p class="text-muted">Все фотографии проверены</p>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<?php include 'footer.php'; ?>