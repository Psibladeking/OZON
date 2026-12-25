<?php declare(strict_types=1); require APP_ROOT . '/includes/header.php'; ?>
<section class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Создание аккаунта</h1>
            <p>Заполните данные для доступа к личному кабинету</p>
        </div>
        <?php render_flash(); ?>
        <form action="/actions/register_action.php" method="post" class="auth-form">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="last_name">Фамилия</label>
                <input id="last_name" name="last_name" maxlength="100" minlength="2" autocomplete="family-name" required>
            </div>
            <div class="form-group">
                <label for="name">Имя</label>
                <input id="name" name="name" maxlength="100" minlength="2" autocomplete="given-name" required>
            </div>
            <div class="form-group">
                <label for="patronymic">Отчество <span class="input-hint">(при наличии)</span></label>
                <input id="patronymic" name="patronymic" maxlength="100" autocomplete="additional-name">
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" maxlength="254" autocomplete="email" required>
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" minlength="15" maxlength="72" autocomplete="new-password" required>
                <span class="input-hint">Минимум 15 символов, максимум 72 байта. Можно использовать пробелы.</span>
            </div>
            <div class="form-group">
                <label for="confirm_password">Повторите пароль</label>
                <input type="password" id="confirm_password" name="confirm_password" minlength="15" maxlength="72" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn-submit">Зарегистрироваться</button>
        </form>
        <div class="auth-footer">Уже есть аккаунт? <a href="/login.php">Войти</a></div>
    </div>
</section>
<?php require APP_ROOT . '/includes/footer.php'; ?>
