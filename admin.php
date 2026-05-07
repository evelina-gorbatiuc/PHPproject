<?php
require_once 'includes/layout.php';
require_once 'includes/db.php';

$conn    = getDB();
$action  = $_GET['action'] ?? '';
$id      = (int)($_GET['id'] ?? 0);
$success = '';
$errors  = [];

// УДАЛИТЬ
if ($action === 'delete' && $id > 0) {
    $stmt = oci_parse($conn, 'DELETE FROM shop_user.products WHERE id = :id');
    oci_bind_by_name($stmt, ':id', $id);
    oci_execute($stmt);
    $success = 'Товар удалён.';
    $action = '';
}

// ДОБАВИТЬ
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $category    = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image       = trim($_POST['image'] ?? 'https://placehold.co/400x300?text=New');

    if (empty($name))        $errors[] = 'Введите название';
    if ($price <= 0)         $errors[] = 'Введите корректную цену';
    if (empty($category))    $errors[] = 'Введите категорию';
    if (empty($description)) $errors[] = 'Введите описание';

    if (empty($errors)) {
        $stmt = oci_parse($conn,
            'INSERT INTO shop_user.products (name, price, category, description, image)
             VALUES (:name, :price, :category, :description, :image)');
        oci_bind_by_name($stmt, ':name', $name);
        oci_bind_by_name($stmt, ':price', $price);
        oci_bind_by_name($stmt, ':category', $category);
        oci_bind_by_name($stmt, ':description', $description);
        oci_bind_by_name($stmt, ':image', $image);
        oci_execute($stmt);
        $success = 'Товар добавлен!';
        $action = '';
    }
}

// РЕДАКТИРОВАТЬ
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $category    = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image       = trim($_POST['image'] ?? '');

    if (empty($name))        $errors[] = 'Введите название';
    if ($price <= 0)         $errors[] = 'Введите корректную цену';
    if (empty($category))    $errors[] = 'Введите категорию';
    if (empty($description)) $errors[] = 'Введите описание';

    if (empty($errors)) {
        $stmt = oci_parse($conn,
            'UPDATE shop_user.products
             SET name=:name, price=:price, category=:category,
                 description=:description, image=:image
             WHERE id=:id');
        oci_bind_by_name($stmt, ':name', $name);
        oci_bind_by_name($stmt, ':price', $price);
        oci_bind_by_name($stmt, ':category', $category);
        oci_bind_by_name($stmt, ':description', $description);
        oci_bind_by_name($stmt, ':image', $image);
        oci_bind_by_name($stmt, ':id', $id);
        oci_execute($stmt);
        $success = 'Товар обновлён!';
        $action = '';
    }
}

// Получить товар для редактирования
$editProduct = null;
if ($action === 'edit' && $id > 0 && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = oci_parse($conn, 'SELECT * FROM shop_user.products WHERE id = :id');
    oci_bind_by_name($stmt, ':id', $id);
    oci_execute($stmt);
    $editProduct = oci_fetch_assoc($stmt);
    if ($editProduct && is_object($editProduct['DESCRIPTION'])) {
        $editProduct['DESCRIPTION'] = $editProduct['DESCRIPTION']->load();
    }
}

// Список всех товаров
$stmt = oci_parse($conn, 'SELECT * FROM shop_user.products ORDER BY id');
oci_execute($stmt);
$products = [];
while ($row = oci_fetch_assoc($stmt)) {
    $products[] = $row;
}

render_header('Админка');
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <h1>⚙ Управление товарами</h1>
    <a href="?action=add" class="btn btn-primary">+ Добавить товар</a>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $e): ?>
            <div><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($action === 'add'): ?>
<div class="form-box" style="max-width:600px; margin-bottom:30px;">
    <h2>Новый товар</h2>
    <form method="POST" action="?action=add">
        <div class="form-group">
            <label>Название</label>
            <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Цена (lei)</label>
            <input type="number" name="price" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Категория</label>
            <select name="category">
                <?php foreach (['Обувь','Одежда','Аксессуары','Электроника'] as $cat): ?>
                    <option value="<?= $cat ?>"><?= $cat ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Описание</label>
            <textarea name="description"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label>Ссылка на картинку</label>
            <input type="text" name="image" value="<?= htmlspecialchars($_POST['image'] ?? 'https://placehold.co/400x300?text=New') ?>">
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="admin.php" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>

<?php elseif ($editProduct): ?>
<div class="form-box" style="max-width:600px; margin-bottom:30px;">
    <h2>Редактировать товар</h2>
    <form method="POST" action="?action=edit&id=<?= $id ?>">
        <div class="form-group">
            <label>Название</label>
            <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? $editProduct['NAME']) ?>">
        </div>
        <div class="form-group">
            <label>Цена (lei)</label>
            <input type="number" name="price" value="<?= htmlspecialchars($_POST['price'] ?? $editProduct['PRICE']) ?>">
        </div>
        <div class="form-group">
            <label>Категория</label>
            <select name="category">
                <?php foreach (['Обувь','Одежда','Аксессуары','Электроника'] as $cat): ?>
                    <option value="<?= $cat ?>" <?= ($editProduct['CATEGORY'] === $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Описание</label>
            <textarea name="description"><?= htmlspecialchars($_POST['description'] ?? $editProduct['DESCRIPTION']) ?></textarea>
        </div>
        <div class="form-group">
            <label>Ссылка на картинку</label>
            <input type="text" name="image" value="<?= htmlspecialchars($_POST['image'] ?? $editProduct['IMAGE']) ?>">
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Обновить</button>
            <a href="admin.php" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>
<?php endif; ?>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Категория</th>
            <th>Цена</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= $p['ID'] ?></td>
            <td><?= htmlspecialchars($p['NAME']) ?></td>
            <td><?= htmlspecialchars($p['CATEGORY']) ?></td>
            <td><?= number_format($p['PRICE'], 0, '.', ' ') ?> lei</td>
            <td style="display:flex; gap:8px;">
                <a href="?action=edit&id=<?= $p['ID'] ?>" class="btn btn-secondary">✏ Изменить</a>
                <a href="?action=delete&id=<?= $p['ID'] ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Удалить товар?')">🗑 Удалить</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php render_footer(); ?>