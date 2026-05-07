<?php
require_once 'includes/layout.php';
require_once 'includes/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email)    $errors[] = 'Введите email';
    if (!$password) $errors[] = 'Введите пароль';

    if (empty($errors)) {
        $stmt = oci_parse(getDB(), 'SELECT * FROM shop_user.users WHERE email = :email');
        oci_bind_by_name($stmt, ':email', $email);
        oci_execute($stmt);
        $user = oci_fetch_assoc($stmt);

        if ($user && password_verify($password, $user['PASSWORD'])) {
            $_SESSION['user'] = [
                'id'    => $user['ID'],
                'name'  => $user['NAME'],
                'email' => $user['EMAIL'],
                'role'  => $user['ROLE']
            ];
            header('Location: ' . BASE . '/index.php');
            exit;
        }
        $errors[] = 'Неверный email или пароль';
    }
}

render_header('Вход');
?>

<div class="form-box">
    <h2>🔐 Вход</h2>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e) echo '<p>' . htmlspecialchars($e) . '</p>'; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password">
        </div>
        <button type="submit" class="btn btn-primary">Войти</button>
    </form>
    <p><a href="register.php">Нет аккаунта? Зарегистрироваться</a></p>
</div>

<?php render_footer(); ?>