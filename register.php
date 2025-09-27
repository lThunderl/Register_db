<?php
session_start();

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['message'] = 'Неверный метод запроса!';
    header('Location: index.php');
    exit;
}

$login = trim($_POST['login'] ?? '');
$name = trim($_POST['name'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($login) || empty($name) || empty($password)) {
    $_SESSION['message'] = 'Все поля обязательны для заполнения!';
    $_SESSION['form_data'] = ['login' => $login, 'name' => $name];
    header('Location: index.php');
    exit;
}

if (strlen($login) < 3 || strlen($login) > 20) {
    $_SESSION['message'] = 'Логин должен быть от 3 до 20 символов!';
    $_SESSION['form_data'] = ['login' => $login, 'name' => $name];
    header('Location: index.php');
    exit;
}

if (!preg_match('/^[a-zA-Z0-9]+$/', $login)) {
    $_SESSION['message'] = 'Логин может содержать только английские буквы и цифры!';
    $_SESSION['form_data'] = ['login' => $login, 'name' => $name];
    header('Location: index.php');
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['message'] = 'Пароль должен быть не менее 6 символов!';
    $_SESSION['form_data'] = ['login' => $login, 'name' => $name];
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
    $stmt->execute([$login]);

    if ($stmt->fetch()) {
        $_SESSION['message'] = 'Пользователь с таким логином уже существует!';
        $_SESSION['form_data'] = ['login' => $login, 'name' => $name];
        header('Location: index.php');
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (login, name, pass, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$login, $name, $passwordHash]);

    $_SESSION['message'] = 'Регистрация прошла успешно! Теперь вы можете войти в систему.';
    header('Location: index.php');

} catch (PDOException $e) {
    $_SESSION['message'] = 'Ошибка при регистрации. Попробуйте позже.';
    header('Location: index.php');
}