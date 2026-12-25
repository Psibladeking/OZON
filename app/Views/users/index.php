<?php declare(strict_types=1); require APP_ROOT . '/includes/header.php'; ?>
<h1>Пользователи</h1>
<p>Список доступен только администратору. Пароли и хеши не выводятся.</p>
<div class="table-wrapper">
    <table class="shop-table">
        <thead><tr><th>ID</th><th>ФИО</th><th>Email</th><th>Роль</th></tr></thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr><td><?= e($user->getId()) ?></td><td><?= e($user->getFullName()) ?></td><td><?= e($user->getEmail()) ?></td><td><?= e($user->getRole()) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require APP_ROOT . '/includes/footer.php'; ?>
