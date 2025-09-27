<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['message'] = 'Неверный метод запроса!';
    header('Location: index.php');
    exit;
}

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($login) || empty($password)) {
    $_SESSION['message'] = 'Заполните все поля!';
    $_SESSION['form_data'] = ['login' => $login];
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, login, name, pass FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION['message'] = 'Неверный логин или пароль!';
        $_SESSION['form_data'] = ['login' => $login];
        header('Location: index.php');
        exit;
    }

    if (!password_verify($password, $user['pass'])) {
        $_SESSION['message'] = 'Неверный логин или пароль!';
        $_SESSION['form_data'] = ['login' => $login];
        header('Location: index.php');
        exit;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_login'] = $user['login'];
    $_SESSION['user_name'] = $user['name'];

    $_SESSION['message'] = 'Добро пожаловать, ' . $user['name'] . '!';
    header('Location: index.php');

} catch (PDOException $e) {
    $_SESSION['message'] = 'Ошибка при входе. Попробуйте позже.';
    header('Location: index.php');
}
