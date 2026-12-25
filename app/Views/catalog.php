<?php declare(strict_types=1); use App\Services\Money; require APP_ROOT . '/includes/header.php'; ?>
<h1>Каталог товаров</h1>
<?php render_flash(); ?>
<?php if (!$products): ?><p>Товаров пока нет.</p><?php endif; ?>
<div class="products-grid">
    <?php foreach ($products as $product): ?>
        <article class="product-card">
            <img src="<?= e($product->getImageUrl()) ?>" alt="<?= e($product->getTitle()) ?>" loading="lazy">
            <h3><?= e($product->getTitle()) ?></h3>
            <p><?= e($product->getDescription()) ?></p>
            <?php if ($product->getCategory() !== ''): ?><p><?= e($product->getCategory()) ?></p><?php endif; ?>
            <div class="product-price"><?= e(Money::display($product->getPriceCents())) ?></div>
            <form action="/actions/add_to_cart.php" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e($product->getId()) ?>">
                <button class="btn" type="submit">В корзину</button>
            </form>
        </article>
    <?php endforeach; ?>
</div>
<?php require APP_ROOT . '/includes/footer.php'; ?>
