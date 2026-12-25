<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(APP_NAME) ?> — интернет-магазин</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="header">
    <div class="container header-inner">
        <a href="/index.php" class="logo"><?= e(APP_NAME) ?></a>
        <nav class="nav" aria-label="Основная навигация">
            <a href="/index.php">Каталог</a>
            <a href="/cart.php">Корзина</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Привет, <?= e($_SESSION['user_name'] ?? '') ?>!</span>
                <a href="/profile.php">Профиль</a>
                <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
                    <a href="/admin/add-product.php">Добавить товар</a>
                    <a href="/admin/users.php">Пользователи</a>
                <?php endif; ?>
                <form action="/actions/logout.php" method="post">
                    <?= csrf_field() ?>
                    <button type="submit">Выйти</button>
                </form>
            <?php else: ?>
                <a href="/login.php">Войти</a>
                <a href="/register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
