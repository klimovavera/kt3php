<?php
require_once '../core/init.php';

$base_url = '/eshop/'; 

if (Basket::isEmpty()) {
    header('Location: ' . $base_url . 'catalog.php');
    exit;
}

$title = 'Оформление заказа';
require_once '__header.php';
?>

<h1>Оформление заказа</h1>
<p>Вернуться в <a href='<?= $base_url ?>catalog.php'>каталог</a></p>

<form action="<?= $base_url ?>app/save_order.php" method="post">
    <div>
        <label>Заказчик:</label>
        <input type="text" name="customer" size="50" required />
    </div>
    <div>
        <label>Email заказчика:</label>
        <input type="email" name="email" size="50" required />
    </div>
    <div>
        <label>Телефон для связи:</label>
        <input type="tel" name="phone" size="50" required />
    </div>
    <div>
        <label>Адрес доставки:</label>
        <input type="text" name="address" size="50" required />
    </div>
    <div>
        <input type="submit" value="Заказать" />
    </div>
</form>

<?php require_once '__footer.php'; ?>