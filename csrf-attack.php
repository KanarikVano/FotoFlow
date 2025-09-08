<?php
use PHPUnit\Framework\TestCase;

class CsrfTest extends TestCase {
    private $pdo;
    private $testUserId = 1;
    private $testPhotoId = 1;

    protected function setUp(): void {
        // Инициализация тестовой БД
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Создание таблиц (упрощенная версия)
        $this->pdo->exec("CREATE TABLE users (id INTEGER PRIMARY KEY, login TEXT)");
        $this->pdo->exec("CREATE TABLE photos (id INTEGER PRIMARY KEY, user_id INTEGER, title TEXT)");
        $this->pdo->exec("CREATE TABLE comments (id INTEGER PRIMARY KEY, user_id INTEGER, photo_id INTEGER, text TEXT)");
        
        // Тестовые данные
        $this->pdo->exec("INSERT INTO users (id, login) VALUES (1, 'testuser')");
        $this->pdo->exec("INSERT INTO photos (id, user_id, title) VALUES (1, 1, 'Test Photo')");
    }

    public function testCommentFormWithoutCsrf() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST = [
            'photo_id' => $this->testPhotoId,
            'text' => 'CSRF Attack Comment'
        ];
        $_SESSION['user_id'] = $this->testUserId;
        
        ob_start();
        include 'add_comment.php';
        $output = ob_get_clean();
        
        // Проверяем, что комментарий добавился без CSRF-токена
        $stmt = $this->pdo->prepare("SELECT * FROM comments WHERE text = ?");
        $stmt->execute(['CSRF Attack Comment']);
        $comment = $stmt->fetch();
        
        $this->assertNotFalse($comment, 'Комментарий был добавлен без CSRF-защиты');
    }

    public function testPhotoDeleteWithoutCsrf() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST = ['photo_id' => $this->testPhotoId];
        $_SESSION['user_id'] = $this->testUserId;
        
        ob_start();
        include 'delete_photo.php';
        $output = ob_get_clean();
        
        // Проверяем, что фото удалилось без CSRF-токена
        $stmt = $this->pdo->prepare("SELECT * FROM photos WHERE id = ?");
        $stmt->execute([$this->testPhotoId]);
        $photo = $stmt->fetch();
        
        $this->assertFalse($photo, 'Фото было удалено без CSRF-защиты');
    }
}
?>