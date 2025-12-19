<?php
if (!isset($title)) {
    $title = 'Интернет-магазин книг';
}

$base_url = '/eshop/'; 
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="<?= $base_url ?>css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="<?= $base_url ?>index.php">Главная</a>
            <a href="<?= $base_url ?>catalog.php">Каталог</a>
            <a href="<?= $base_url ?>basket.php">Корзина</a>
            <?php if (Eshop::isAdmin()): ?>
                <a href="<?= $base_url ?>app/admin/admin.php">Админ-панель</a>
                <a href="<?= $base_url ?>app/admin/logout.php">Выйти</a>
            <?php else: ?>
                <a href="<?= $base_url ?>enter.php">Вход для администратора</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>