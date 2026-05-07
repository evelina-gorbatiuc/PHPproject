<?php
require_once 'includes/layout.php';
require_once 'includes/db.php';
require_once 'includes/redis.php';

$redis   = getRedis();
$cartKey = 'cart:' . ($_SESSION['user']['id'] ?? session_id());
$action  = $_GET['action'] ?? '';
$id      = (int)($_GET['id'] ?? 0);

// Загрузить товары из Oracle
$conn = getDB();
$stmt = oci_parse($conn, 'SELECT * FROM shop_user.products');
oci_execute($stmt);
$products = [];
while ($row = oci_fetch_assoc($stmt)) $products[$row['ID']] = $row;

// Действия с корзиной
if ($action === 'add' && isset($products[$id])) {
    $redis->hincrby($cartKey, $id, 1);
    $redis->expire($cartKey, 86400);
} elseif ($action === 'remove') {
    (int)$redis->hget($cartKey, $id) <= 1
        ? $redis->hdel($cartKey, $id)
        : $redis->hincrby($cartKey, $id, -1);
} elseif ($action === 'delete') {
    $redis->hdel($cartKey, $id);
} elseif ($action === 'clear') {
    $redis->del($cartKey);
}

if ($action) {
    header('Location: ' . BASE . '/cart.php');
    exit;
}

// Получить корзину и посчитать итог
$cart  = $redis->hgetall($cartKey);
$total = 0;
foreach ($cart as $pid => $qty) {
    if (isset($products[$pid])) $total += $products[$pid]['PRICE'] * $qty;
}

render_header('Корзина');
?>

<h1>🛒 Корзина</h1>

<?php if (empty($cart)): ?>
    <div class="alert alert-error">
        Корзина пуста. <a href="<?= BASE ?>/index.php">Перейти в каталог</a>
    </div>
<?php else: ?>
    <table class="cart-table">
        <thead>
            <tr>
                <th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th><th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cart as $pid => $qty):
                if (!isset($products[$pid])) continue;
                $p = $products[$pid];
            ?>
            <tr>
                <td>
                    <img src="<?= htmlspecialchars($p['IMAGE']) ?>"
                         style="width:60px; height:50px; object-fit:cover; border-radius:6px;">
                    <?= htmlspecialchars($p['NAME']) ?>
                </td>
                <td><?= number_format($p['PRICE'], 0, '.', ' ') ?> lei</td>
                <td>
                    <a href="?action=remove&id=<?= $pid ?>" class="btn btn-secondary">−</a>
                    <strong><?= $qty ?></strong>
                    <a href="?action=add&id=<?= $pid ?>" class="btn btn-secondary">+</a>
                </td>
                <td><strong><?= number_format($p['PRICE'] * $qty, 0, '.', ' ') ?> lei</strong></td>
                <td>
                    <a href="?action=delete&id=<?= $pid ?>" class="btn btn-danger">Удалить</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="cart-total">Итого: <?= number_format($total, 0, '.', ' ') ?> lei</div>

    <div class="cart-actions">
        <a href="?action=clear" class="btn btn-danger">Очистить корзину</a>
        <a href="<?= BASE ?>/index.php" class="btn btn-secondary">Продолжить покупки</a>
        <a href="#" class="btn btn-primary">Оформить заказ</a>
    </div>
<?php endif; ?>

<?php render_footer(); ?>