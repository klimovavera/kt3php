<?php
require_once 'core/init.php';

$base_url = '/eshop/';

$title = 'Корзина покупок';
require_once 'app/__header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_item_id'])) {
        Eshop::removeItemFromBasket($_POST['remove_item_id']);
        header('Location: ' . $base_url . 'basket.php');
        exit;
    }
}
?>

<h1>Корзина покупок</h1>

<?php
$basketItems = Eshop::getItemsFromBasket();
$total = 0;

if (iterator_count($basketItems) > 0):
?>
<table class="basket-table">
    <thead>
        <tr>
            <th>Товар</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Сумма</th>
            <th>Действие</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($basketItems as $item): 
        $book = $item['book'];
        $quantity = $item['quantity'];
        $sum = $book->getPrice() * $quantity;
        $total += $sum;
    ?>
        <tr>
            <td><?= htmlspecialchars($book->getTitle()) ?></td>
            <td><?= number_format($book->getPrice(), 2) ?> руб.</td>
            <td><?= $quantity ?></td>
            <td><?= number_format($sum, 2) ?> руб.</td>
            <td>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="remove_item_id" value="<?= $book->getId() ?>">
                    <button type="submit" class="btn-remove">Удалить</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3"><strong>Итого:</strong></td>
            <td colspan="2"><strong><?= number_format($total, 2) ?> руб.</strong></td>
        </tr>
    </tfoot>
</table>

<div class="basket-actions">
    <a href="<?= $base_url ?>catalog.php" class="btn">Продолжить покупки</a>
    <a href="<?= $base_url ?>app/create_order.php" class="btn btn-primary">Оформить заказ</a>
</div>

<?php else: ?>
<p>Ваша корзина пуста.</p>
<p><a href="<?= $base_url ?>catalog.php" class="btn">Перейти в каталог</a></p>
<?php endif; ?>

<?php require_once 'app/__footer.php'; ?>