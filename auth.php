<?php
    require_once("db.php");

    try {
      echo 'DB is connected';
      if($_SERVER["REQUEST_METHOD"] == "POST") {
          $login = $_POST['login'];
          $email = $_POST['email'];
          $password = $_POST['password'];

          $sql = "SELECT * FROM users WHERE login=:login";
          $conn = $pdo->prepare($sql);
          $user = $conn->execute([
            'login'=>$login
          ]);
          $user = $conn->fetch();
          if($user) {
            if (password_verify($password, $user['password'])) {
              session_start();
              $_SESSION['login'] = $user['login'];
              $_SESSION['avatar_path'] = $user['avatar_path'];
              $_SESSION['user_id'] = $user['id'];
              $_SESSION['role'] = $user['role'];
              if ($_SESSION['role'] === 1) {
                header("Location: admin.php");
                exit();
              } else {
                header("Location: user.php");
                exit();
              }
            } else {
                $_SESSION["message"] = "Неверный пароль.";
                header("Location: login.php");
                exit();
            }
          } else {
            $_SESSION["message"] = "Учётная запись не найдена.";
            header("Location: login.php");
            exit();
          }
      }
    } catch(PDOException $e) {
      echo "Connection failed: " . $e->getMessage();
    }
?>