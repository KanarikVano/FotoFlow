<?php
    $host = 'mysql-8.2';
    $db = 'FotoFlow';
    $user = 'root'; // имя для входа в БД
    $pass = ''; // пароль для входа в БД
    $charset = 'utf8';
    
    $dsn = "mysql:host=$host; dbname=$db; charset=$charset";
    
    $opt = [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $pdo = new PDO($dsn, $user, $pass, $opt);
?>