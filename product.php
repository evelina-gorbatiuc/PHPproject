<?php
require_once 'includes/layout.php';
require_once 'includes/db.php';

$id   = (int)($_GET['id'] ?? 0);
$stmt = oci_parse(getDB(), 'SELECT * FROM shop_user.products WHERE id = :id');
oci_bind_by_name($stmt, ':id', $id);
oci_execute($stmt);
$p = oci_fetch_assoc($stmt);

if ($p && is_object($p['DESCRIPTION'])) {
    $p['DESCRIPTION'] = $p['DESCRIPTION']->load();
}

render_header($p ? $p['NAME'] : 'Товар не найден');
?>

<?php if (!$p): ?>
    <div class="alert alert-error">
        Товар не найден. <a href="index.php">Вернуться в каталог</a>
    </div>
<?php else: ?>
    <div class="product-detail">
        <div class="product-detail-image">
            <img src="<?= htmlspecialchars($p['IMAGE'] ?? 'https://placehold.co/400x300?text=No+Image') ?>"
                 alt="<?= htmlspecialchars($p['NAME']) ?>">
        </div>
        <div class="product-detail-info">
            <span class="category"><?= htmlspecialchars($p['CATEGORY']) ?></span>
            <h1><?= htmlspecialchars($p['NAME']) ?></h1>
            <div class="price"><?= number_format($p['PRICE'], 0, '.', ' ') ?> lei</div>
            <p><?= htmlspecialchars($p['DESCRIPTION']) ?></p>
            <a href="cart.php?action=add&id=<?= $p['ID'] ?>" class="btn btn-primary">🛒 В корзину</a>
            <a href="index.php" class="btn btn-secondary">← Назад</a>
        </div>
    </div>
<?php endif; ?>

<?php render_footer(); ?>