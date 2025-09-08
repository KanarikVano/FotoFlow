<?php
    require_once("db.php");

    try {
      $pdo = new PDO($dsn, $user, $pass, $opt);
      echo 'DB is connected';
      if($_SERVER["REQUEST_METHOD"] == "POST") {
        $login = $_POST['login'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = :login");
        $stmt->execute(['login' => $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if($user) {
          $_SESSION["message"] = "Пользователь уже зарегистрирован.";
          header("Location: reg.php");
        } else {
          $sql = "INSERT INTO users (login, email, password, role) VALUES (:login, :email, :password, 0)";
          $conn = $pdo->prepare($sql);
          $user = $conn->execute([
              'login'=>$login,
              'email'=>$email,
              'password'=>$password
          ]);
          $_SESSION["message"] = "Регистрация успешна.";
          header("Location: user.php");
          exit();
        }
      }
    } catch(PDOException $e) {
      echo "Connection failed: " . $e->getMessage();
    }
?>