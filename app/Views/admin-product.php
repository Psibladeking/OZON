<?php declare(strict_types=1); require APP_ROOT . '/includes/header.php'; ?>
<section class="shop-form">
    <h1>Добавить новый товар</h1>
    <?php render_flash(); ?>
    <form action="/admin/save-product.php" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label for="name">Название товара:</label>
        <input type="text" id="name" name="name" maxlength="255" required>
        <label for="price">Цена (руб.):</label>
        <input type="number" id="price" name="price" step="0.01" min="0.01" max="99999999.99" required>
        <label for="description">Описание:</label>
        <textarea id="description" name="description" rows="4" maxlength="4000" required></textarea>
        <label for="category">Категория:</label>
        <input id="category" name="category" maxlength="100" required>
        <label for="image">Изображение товара:</label>
        <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp" required>
        <p class="input-hint">PNG, JPEG или WebP, до 5 МБ и 8 Мп.</p>
        <button class="btn" type="submit">Сохранить товар</button>
    </form>
</section>
<?php require APP_ROOT . '/includes/footer.php'; ?>
