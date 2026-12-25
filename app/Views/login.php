<?php declare(strict_types=1); require APP_ROOT . '/includes/header.php'; ?>
<section class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h1>С возвращением</h1>
            <p>Войдите в аккаунт, чтобы продолжить работу</p>
        </div>
        <?php render_flash(); ?>
        <form action="/actions/login-action.php" method="post" class="auth-form">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" placeholder="name@example.com" maxlength="254" autocomplete="username" required>
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" placeholder="Введите ваш пароль" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn-submit">Войти в аккаунт</button>
        </form>
        <div class="auth-footer">Ещё нет аккаунта? <a href="/register.php">Зарегистрироваться</a></div>
    </div>
</section>
<?php require APP_ROOT . '/includes/footer.php'; ?>
