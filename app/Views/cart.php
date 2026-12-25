<?php declare(strict_types=1); use App\Services\Money; require APP_ROOT . '/includes/header.php'; ?>
<h1>Корзина</h1>
<?php render_flash(); ?>
<?php if ($summary['missing'] > 0): ?>
    <div class="alert alert-error">Некоторые товары недоступны. Очистите корзину и добавьте нужные товары заново.</div>
<?php endif; ?>
<?php if (!$summary['items']): ?>
    <p>Ваша корзина пуста. <a href="/index.php">Вернуться в каталог</a></p>
<?php else: ?>
    <div class="table-wrapper">
        <table class="shop-table">
            <thead><tr><th>Название</th><th>Цена</th><th>Количество</th><th>Сумма</th><th>Действие</th></tr></thead>
            <tbody>
            <?php foreach ($summary['items'] as $item): ?>
                <?php $product = $item['product']; ?>
                <tr>
                    <td><?= e($product->getTitle()) ?></td>
                    <td><?= e(Money::display($product->getPriceCents())) ?></td>
                    <td><?= e($item['quantity']) ?></td>
                    <td><?= e(Money::display($item['subtotal'])) ?></td>
                    <td><form action="/actions/update-cart.php" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="operation" value="remove">
                        <input type="hidden" name="id" value="<?= e($product->getId()) ?>">
                        <button class="link-button" type="submit">Удалить</button>
                    </form></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <h3>Итого к оплате: <?= e(Money::display($summary['total'])) ?></h3>
<?php endif; ?>
<?php if ($cart): ?>
    <form action="/actions/update-cart.php" method="post" class="shop-section">
        <?= csrf_field() ?>
        <input type="hidden" name="operation" value="clear">
        <button class="link-button" type="submit">Очистить корзину</button>
    </form>
<?php endif; ?>
<?php if ($summary['items'] && $summary['missing'] === 0): ?>
    <section class="shop-section">
        <h2>Оформление заказа</h2>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <p><a href="/login.php">Войдите</a>, чтобы оформить заказ.</p>
        <?php else: ?>
            <form action="/actions/create-order.php" method="post" class="shop-form">
                <?= csrf_field() ?>
                <label for="customer_name">Ваше имя</label>
                <input id="customer_name" name="customer_name" value="<?= e($_SESSION['user_name'] ?? '') ?>" maxlength="200" required>
                <label for="phone">Телефон</label>
                <input type="tel" id="phone" name="phone" maxlength="30" autocomplete="tel" required>
                <label for="address">Адрес доставки</label>
                <textarea id="address" name="address" maxlength="500" rows="3" required></textarea>
                <button class="btn" type="submit">Подтвердить заказ</button>
            </form>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php require APP_ROOT . '/includes/footer.php'; ?>
