<?php
require_once 'includes/layout.php';
require_once 'includes/db.php';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm'] ?? '');

    if (!$name)                              $errors[] = 'Введите имя';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Неверный формат email';
    if (strlen($password) < 6)               $errors[] = 'Пароль минимум 6 символов';
    if ($password !== $confirm)              $errors[] = 'Пароли не совпадают';

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user';
        $stmt = oci_parse(getDB(),
            'INSERT INTO shop_user.users (name, email, password, role)
             VALUES (:name, :email, :password, :role)');
        oci_bind_by_name($stmt, ':name',     $name);
        oci_bind_by_name($stmt, ':email',    $email);
        oci_bind_by_name($stmt, ':password', $hash);
        oci_bind_by_name($stmt, ':role',     $role);

        if (oci_execute($stmt)) {
            $success = true;
        } else {
            $e = oci_error($stmt);
            $errors[] = str_contains($e['message'], 'ORA-00001')
                ? 'Этот email уже зарегистрирован'
                : 'Ошибка регистрации: ' . $e['message'];
        }
    }
}

render_header('Регистрация');
?>

<div class="form-box">
    <h2>📝 Регистрация</h2>

    <?php if ($success): ?>
        <div class="alert alert-success">
            Вы успешно зарегистрированы! <a href="login.php">Войти</a>
        </div>
    <?php elseif ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e) echo '<p>' . htmlspecialchars($e) . '</p>'; ?>
        </div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST">
        <div class="form-group">
            <label>Имя</label>
            <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password">
        </div>
        <div class="form-group">
            <label>Повторите пароль</label>
            <input type="password" name="confirm">
        </div>
        <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
    </form>
    <p><a href="login.php">Уже есть аккаунт? Войти</a></p>
    <?php endif; ?>
</div>

<?php render_footer(); ?>