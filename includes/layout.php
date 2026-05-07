<?php
session_start();

define('BASE', '/myproject/shop');

/**
 * Выводит шапку страницы с навигацией.
 * Показывает ссылки в зависимости от роли пользователя.
 *
 * @param string $title Заголовок страницы
 */
function render_header(string $title = 'Магазин'): void {
    $user = $_SESSION['user'] ?? null;
    $base = BASE;
    $name = $user ? htmlspecialchars($user['name']) : '';
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title><?= $title ?></title>
        <link rel="stylesheet" href="<?= $base ?>/style.css">
    </head>
    <body>
    <header>
        <nav>
            <a href="<?= $base ?>/index.php">🛒 MyShop</a>
            <a href="<?= $base ?>/index.php">Каталог</a>
            <a href="<?= $base ?>/cart.php">Корзина</a>
            <?php if ($user): ?>
                <a href="<?= $base ?>/logout.php">Выйти (<?= $name ?>)</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="<?= $base ?>/admin.php">⚙ Админка</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?= $base ?>/login.php">Войти</a>
                <a href="<?= $base ?>/register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
    <?php
}

/**
 * Выводит подвал страницы.
 */
function render_footer(): void {
    ?>
    </main>
    <footer>
        <p>© 2025 MyShop. Все права защищены.</p>
    </footer>
    </body>
    </html>
    <?php
}