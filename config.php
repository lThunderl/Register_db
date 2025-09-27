<?php
$db_host = 'localhost';
$db_name = 'register-db';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );


} catch (PDOException $e) {
    $error_message = "Ошибка базы данных: " . $e->getMessage();

    error_log($error_message);

    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        die("База данных не найдена. Создайте базу 'register-db' в phpMyAdmin.");
    } elseif (strpos($e->getMessage(), 'Access denied') !== false) {
        die("Ошибка доступа к базе. Проверьте логин и пароль.");
    } else {
        die("Ошибка подключения к базе данных. Попробуйте позже.");
    }
}
