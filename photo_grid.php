<?php if (!empty($photos)) { ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach($photos as $photo) { ?>
            <div class="col">
                <div class="card h-100 shadow-sm photo-card">
                    <img 
                        class="card-img-top object-fit-cover"
                        src="<?= htmlspecialchars($photo['file_path']) ?>"
                        alt="<?= htmlspecialchars($photo['title']) ?>"
                        style="height: 200px; cursor: pointer;"
                        data-bs-toggle="modal" 
                        data-bs-target="#imageModal<?= $photo['id'] ?>"
                    >
                    <div class="card-body">
                        <h5 class="card-title text-truncate"><?= htmlspecialchars($photo['title']) ?></h5>
                        <meta itemprop="datePublished" content="<?= date('c', strtotime($photo['uploaded_at'])) ?>">
                        <meta itemprop="author" content="<?= htmlspecialchars($photo['login']) ?>">
                        <meta itemprop="description" content="<?= htmlspecialchars($photo['description']) ?>">
                    </div>
                </div>

                <!-- Модальное окно -->
                <div class="modal fade" id="imageModal<?= $photo['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-light">
                                <div>
                                    <h3 class="modal-title h5"><?= htmlspecialchars($photo['title']) ?></h3>
                                    <p class="mb-0 small text-muted">
                                        <?= htmlspecialchars($photo['login']) ?> • 
                                        <?= (new DateTime($photo['uploaded_at']))->format('d.m.Y H:i') ?>
                                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 1) { ?>
                                            <?php
                                            $stmt = $pdo->prepare("SELECT COUNT(*) FROM reports WHERE photo_id = ?");
                                            $stmt->execute([$photo['id']]);
                                            $report_count = $stmt->fetchColumn();
                                            ?>
                                            <?php if ($report_count > 0) { ?>
                                                <span class="badge bg-danger ms-2">
                                                    <i class="bi bi-flag"></i> <?= $report_count ?> жалоб
                                                </span>
                                            <?php } ?>
                                        <?php } ?>
                                    </p>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <img src="<?= htmlspecialchars($photo['file_path']) ?>" 
                                            alt="<?= htmlspecialchars($photo['title']) ?>" 
                                            class="img-fluid rounded mb-3">
                                        <div class="col-md-4">
                                            <!-- Кнопка жалобы для обычных пользователей -->
                                            <?php if (isset($_SESSION['login']) && (!isset($_SESSION['role']) || $_SESSION['role'] !== 1)) { ?>
                                                <button class="btn btn-sm btn-outline-danger mb-3 w-100" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#reportModal<?= $photo['id'] ?>">
                                                    <i class="bi bi-flag"></i> Пожаловаться
                                                </button>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center mb-3">
                                            <img
                                                class="rounded-circle me-2"
                                                src="<?= htmlspecialchars($photo['avatar_path'] ?? 'avatars/default_avatar.png') ?>"
                                                alt="Аватар <?= htmlspecialchars($photo['login']) ?>"
                                                width="40"
                                                height="40"
                                            >
                                            <h5 class="mb-0"><?= htmlspecialchars($photo['login']) ?></h5>
                                        </div>
                                        <p class="text-muted"><?= htmlspecialchars($photo['description']) ?></p>
                                        <hr>
                                        
                                        <!-- Комментарии -->
                                        <div class="comments-section" style="max-height: 300px; overflow-y: auto;">
                                            <?php if (!empty($comments)) { ?>
                                                <?php foreach($comments as $comment) { ?>
                                                    <?php if($comment["photo_id"] === $photo["id"]) { ?>
                                                        <div class="mb-3 position-relative">
                                                            <div class="d-flex">
                                                                <img
                                                                    class="rounded-circle me-2"
                                                                    src="<?= htmlspecialchars($comment['avatar_path'] ?? 'avatars/default_avatar.png') ?>"
                                                                    alt="Аватар <?= htmlspecialchars($comment['login']) ?>"
                                                                    width="32"
                                                                    height="32"
                                                                >
                                                                <div class="flex-grow-1">
                                                                    <div class="d-flex align-items-center">
                                                                        <h6 class="mb-0 me-2"><?= htmlspecialchars($comment['login']) ?></h6>
                                                                        <small class="text-muted">
                                                                            <?= (new DateTime($comment['uploaded_at']))->format('d.m.Y H:i') ?>
                                                                        </small>
                                                                    </div>
                                                                    <p class="mb-0 small"><?= htmlspecialchars($comment['text']) ?></p>
                                                                </div>
                                                            </div>
                                                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 1) { ?>
                                                                <form action="moderate_comments.php" method="post" class="position-absolute top-0 end-0">
                                                                    <input type="hidden" name="comment_id" value="<?= $comment['id'] ?>">
                                                                    <input type="hidden" name="photo_id" value="<?= $photo['id'] ?>">
                                                                    <button type="submit" name="action" value="delete" class="btn btn-sm btn-outline-danger">
                                                                        <i class="bi bi-trash"></i>
                                                                    </button>
                                                                </form>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                <?php } ?>
                                            <?php } else { ?>
                                                <p class="text-muted small">Пока нет комментариев</p>
                                            <?php } ?>
                                        </div>
                                        
                                        <!-- Форма комментария -->
                                        <?php if (isset($_SESSION['login'])) { ?>
                                            <form action="add_comment.php" method="post" class="mt-3">
                                                <input type="hidden" name="photo_id" value="<?= $photo['id'] ?>">
                                                <div class="mb-3">
                                                    <label for="text<?= $photo['id'] ?>" class="form-label small">Оставить комментарий</label>
                                                    <textarea class="form-control form-control-sm" id="text<?= $photo['id'] ?>" name="text" required rows="2" placeholder="Ваш комментарий..."></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                                    <i class="bi bi-send"></i> Отправить
                                                </button>
                                            </form>
                                        <?php } else { ?>
                                            <div class="alert alert-light border mt-3">
                                                <p class="mb-1 small">Чтобы оставить комментарий, пожалуйста, войдите.</p>
                                                <a href="login.php" class="btn btn-sm btn-outline-primary w-100">
                                                    <i class="bi bi-box-arrow-in-right"></i> Войти
                                                </a>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Модальное окно жалобы -->
            <div class="modal fade" id="reportModal<?= $photo['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Пожаловаться на фото</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="add_report.php" method="post">
                            <div class="modal-body">
                                <input type="hidden" name="photo_id" value="<?= $photo['id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label">Причина жалобы</label>
                                    <select class="form-select" name="reason" required>
                                        <option value="">Выберите причину...</option>
                                        <option value="Неприемлемый контент">Неприемлемый контент</option>
                                        <option value="Нарушение авторских прав">Нарушение авторских прав</option>
                                        <option value="Спам">Спам</option>
                                        <option value="Другая причина">Другая причина</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Дополнительная информация</label>
                                    <textarea class="form-control" name="details" rows="3" 
                                            placeholder="Опишите проблему подробнее..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                <button type="submit" class="btn btn-danger">Отправить жалобу</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } else { ?>
    <div class="col-12 text-center py-5">
        <i class="bi bi-images" style="font-size: 3rem; color: #6c757d;"></i>
        <h4 class="mt-3">Фотографии не найдены</h4>
        <p class="text-muted">Попробуйте изменить параметры поиска</p>
    </div>
<?php } ?>