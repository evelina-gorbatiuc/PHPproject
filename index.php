<?php
require_once 'includes/layout.php';
require_once 'includes/db.php';

$stmt = oci_parse(getDB(), 'SELECT * FROM shop_user.products ORDER BY id');
oci_execute($stmt);

$products = [];
while ($row = oci_fetch_assoc($stmt)) $products[] = $row;

render_header('Каталог товаров');
?>

<h1>Каталог товаров</h1>

<div class="products-grid">
    <?php foreach ($products as $p): ?>
    <div class="product-card">
        <img src="<?= htmlspecialchars($p['IMAGE'] ?? 'https://placehold.co/400x300?text=No+Image') ?>"
             alt="<?= htmlspecialchars($p['NAME']) ?>">
        <span class="category"><?= htmlspecialchars($p['CATEGORY']) ?></span>
        <h3><?= htmlspecialchars($p['NAME']) ?></h3>
        <div class="price"><?= number_format($p['PRICE'], 0, '.', ' ') ?> lei</div>
        <div class="card-actions">
            <a href="product.php?id=<?= $p['ID'] ?>" class="btn btn-secondary">Подробнее</a>
            <a href="cart.php?action=add&id=<?= $p['ID'] ?>" class="btn btn-primary">В корзину</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php render_footer(); ?>