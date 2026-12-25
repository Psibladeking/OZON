<?php declare(strict_types=1); use App\Services\Money; require APP_ROOT . '/includes/header.php'; ?>
<section class="profile-wrapper">
    <div class="profile-header">
        <h1>Личный кабинет</h1>
        <p>Управление аккаунтом и безопасностью</p>
    </div>
    <?php render_flash(); ?>
    <div class="profile-grid">
        <div class="profile-card">
            <h2>Мои данные</h2>
            <div class="info-list">
                <div class="info-item"><span class="info-label">ID аккаунта</span><span class="info-value">#<?= e($user->getId()) ?></span></div>
                <div class="info-item"><span class="info-label">ФИО</span><span class="info-value"><?= e($user->getFullName()) ?></span></div>
                <div class="info-item"><span class="info-label">E-mail</span><span class="info-value"><?= e($user->getEmail()) ?></span></div>
            </div>
        </div>
        <div class="profile-card">
            <h2>Смена пароля</h2>
            <form action="/actions/change_password_action.php" method="post" class="password-form">
                <?= csrf_field() ?>
                <div class="form-group"><label for="old_password">Текущий пароль</label><input type="password" id="old_password" name="old_password" autocomplete="current-password" required></div>
                <div class="form-group"><label for="new_password">Новый пароль</label><input type="password" id="new_password" name="new_password" minlength="15" maxlength="72" autocomplete="new-password" required><span class="input-hint">Минимум 15 символов, максимум 72 байта.</span></div>
                <div class="form-group"><label for="confirm_password">Подтверждение пароля</label><input type="password" id="confirm_password" name="confirm_password" minlength="15" maxlength="72" autocomplete="new-password" required></div>
                <button type="submit" class="btn-submit">Обновить пароль</button>
            </form>
        </div>
    </div>
    <section class="profile-card shop-section">
        <h2>Мои заказы</h2>
        <?php if (!$orders): ?><p>Заказов пока нет.</p>
        <?php else: ?>
            <div class="table-wrapper"><table class="shop-table">
                <thead><tr><th>Номер</th><th>Дата</th><th>Сумма</th></tr></thead>
                <tbody><?php foreach ($orders as $order): ?>
                    <tr><td>#<?= e($order['id']) ?></td><td><?= e($order['created_at']) ?></td><td><?= e(Money::display(Money::fromDecimal((string) $order['total_price']))) ?></td></tr>
                <?php endforeach; ?></tbody>
            </table></div>
        <?php endif; ?>
    </section>
</section>
<?php require APP_ROOT . '/includes/footer.php'; ?>
