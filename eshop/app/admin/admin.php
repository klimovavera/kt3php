<?php
require_once '../../core/init.php';

if (!Eshop::isAdmin()) {
    header('Location: ../../enter.php');
    exit;
}

$title = 'Администрирование магазина';
require_once '../__header.php';
?>

<h1>Администрирование магазина</h1>
<h3>Доступные действия:</h3>
<ul>
    <li><a href='../../catalog.php'>Каталог товаров</a></li>
    <li><a href='add_item_to_catalog.php'>Добавление товара в каталог</a></li>
    <li><a href='orders.php'>Просмотр готовых заказов</a></li>
    <li><a href='create_user.php'>Добавить пользователя</a></li>
    <li><a href='logout.php'>Завершить сеанс</a></li>
</ul>

<?php require_once '../__footer.php'; ?>