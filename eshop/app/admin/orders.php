<?php
require_once '../../core/init.php';

// Проверка авторизации админа
if (!Eshop::isAdmin()) {
    header('Location: ../../enter.php');
    exit;
}

$title = 'Просмотр заказов';
require_once '../__header.php';
?>

<h1>Поступившие заказы:</h1>
<a href='/eshop/app/admin/admin.php'>Назад в админку</a>
<hr>

<?php
try {
    $orders = Eshop::getOrders();
    
    if (iterator_count($orders) > 0) {
        foreach ($orders as $order) {
            $orderItems = Eshop::getOrderedItems($order->getId());
            $totalSum = 0;
?>
<h2>Заказ номер: <?= htmlspecialchars($order->getId()) ?></h2>
<p><b>Заказчик</b>: <?= htmlspecialchars($order->getCustomer()) ?></p>
<p><b>Email</b>: <?= htmlspecialchars($order->getEmail()) ?></p>
<p><b>Телефон</b>: <?= htmlspecialchars($order->getPhone()) ?></p>
<p><b>Адрес доставки</b>: <?= htmlspecialchars($order->getAddress()) ?></p>
<p><b>Дата размещения заказа</b>: <?= htmlspecialchars($order->getCreated()) ?></p>

<h3>Купленные товары:</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>N п/п</th>
        <th>Название</th>
        <th>Автор</th>
        <th>Год издания</th>
        <th>Цена, руб.</th>
        <th>Количество</th>
        <th>Сумма, руб.</th>
    </tr>
    <?php
    $i = 1;
    foreach ($orderItems as $item) {
        $sum = $item->getPrice() * $item->quantity;
        $totalSum += $sum;
    ?>
    <tr>
        <td><?= $i++ ?></td>
        <td><?= htmlspecialchars($item->getTitle()) ?></td>
        <td><?= htmlspecialchars($item->getAuthor()) ?></td>
        <td><?= $item->getPubyear() ?></td>
        <td><?= number_format($item->getPrice(), 2) ?></td>
        <td><?= $item->quantity ?></td>
        <td><?= number_format($sum, 2) ?></td>
    </tr>
    <?php } ?>
</table>
<p><strong>Всего товаров в заказе на сумму: <?= number_format($totalSum, 2) ?> руб.</strong></p>
<hr>
<?php
        }
    } else {
        echo '<p>Заказов пока нет.</p>';
    }
} catch (Exception $e) {
    echo '<p class="error">Ошибка при получении заказов: ' . htmlspecialchars($e->getMessage()) . '</p>';
}
?>

<?php require_once '../__footer.php'; ?>