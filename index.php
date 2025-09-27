<?php
session_start();
require_once 'config.php';

$isLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);

$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

$formData = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация и Вход</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card { margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .debug-info { background: #f8f9fa; padding: 10px; margin: 10px 0; border-left: 4px solid #dc3545; }
    </style>
</head>
<body>
<div class="container mt-5">

    <?php if (!empty($message)): ?>
        <div class="alert alert-info alert-dismissible fade show">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!$isLoggedIn): ?>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4>📝 Регистрация</h4>
                    </div>
                    <div class="card-body">
                        <form action="register.php" method="POST">
                            <div class="form-group">
                                <label>Логин:</label>
                                <input type="text" name="login" class="form-control"
                                       value="<?php echo htmlspecialchars($formData['login'] ?? ''); ?>"
                                       placeholder="Придумайте логин" required>
                            </div>

                            <div class="form-group">
                                <label>Имя:</label>
                                <input type="text" name="name" class="form-control"
                                       value="<?php echo htmlspecialchars($formData['name'] ?? ''); ?>"
                                       placeholder="Ваше имя" required>
                            </div>

                            <div class="form-group">
                                <label>Пароль:</label>
                                <input type="password" name="password" class="form-control"
                                       placeholder="Не менее 6 символов" required>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Зарегистрироваться</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>🔐 Вход в систему</h4>
                    </div>
                    <div class="card-body">
                        <form action="login.php" method="POST">
                            <div class="form-group">
                                <label>Логин:</label>
                                <input type="text" name="login" class="form-control"
                                       value="<?php echo htmlspecialchars($formData['login'] ?? ''); ?>"
                                       placeholder="Введите логин" required>
                            </div>

                            <div class="form-group">
                                <label>Пароль:</label>
                                <input type="password" name="password" class="form-control"
                                       placeholder="Введите пароль" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Войти</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white text-center">
                        <h4>✅ Вы успешно авторизованы!</h4>
                    </div>
                    <div class="card-body text-center">
                        <h3>Привет, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>!</h3>
                        <p class="text-muted">Логин: <?php echo htmlspecialchars($_SESSION['user_login']); ?></p>

                        <div class="d-grid gap-2">
                            <a href="logout.php" class="btn btn-danger btn-lg">🚪 Выйти из системы</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>