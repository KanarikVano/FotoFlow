<?php
use PHPUnit\Framework\TestCase;
require_once 'auth.php';

class AuthTest extends TestCase {
    private $pdo;

    protected function setUp(): void {
        // Создаем тестовую БД в памяти
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Создаем структуру таблиц
        $this->pdo->exec("CREATE TABLE users (
            id INTEGER PRIMARY KEY,
            login TEXT UNIQUE NOT NULL,
            email TEXT NOT NULL,
            password TEXT NOT NULL,
            role INTEGER DEFAULT 0,
            avatar_path TEXT DEFAULT 'avatars/default_avatar.png'
        )");
        
        // Добавляем тестового пользователя
        $hash = password_hash('test123', PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (login, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['testuser', 'test@example.com', $hash, 0]);
    }

    public function testSuccessfulLogin() {
        $_SERVER["REQUEST_METHOD"] = "POST";
        $_POST = [
            'login' => 'testuser',
            'password' => 'test123'
        ];
        
        // Заменяем глобальную переменную $pdo на нашу тестовую
        global $pdo;
        $pdo = $this->pdo;
        
        // Запускаем функцию аутентификации
        ob_start();
        include 'auth.php';
        $output = ob_get_clean();
        
        // Проверяем что сессия установлена
        $this->assertArrayHasKey('login', $_SESSION);
        $this->assertEquals('testuser', $_SESSION['login']);
    }

    public function testFailedLoginWrongPassword() {
        $_SERVER["REQUEST_METHOD"] = "POST";
        $_POST = [
            'login' => 'testuser',
            'password' => 'wrongpassword'
        ];
        
        global $pdo;
        $pdo = $this->pdo;
        
        ob_start();
        include 'auth.php';
        $output = ob_get_clean();
        
        $this->assertArrayHasKey('message', $_SESSION);
        $this->assertEquals('Неверный пароль.', $_SESSION['message']);
    }

    public function testFailedLoginUserNotFound() {
        $_SERVER["REQUEST_METHOD"] = "POST";
        $_POST = [
            'login' => 'nonexistent',
            'password' => 'test123'
        ];
        
        global $pdo;
        $pdo = $this->pdo;
        
        ob_start();
        include 'auth.php';
        $output = ob_get_clean();
        
        $this->assertArrayHasKey('message', $_SESSION);
        $this->assertEquals('Учётная запись не найдена.', $_SESSION['message']);
    }
}
?>