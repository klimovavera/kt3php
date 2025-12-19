<?php
require_once '../core/init.php';

$base_url = '/eshop/'; 

if (Basket::isEmpty()) {
    header('Location: ' . $base_url . 'catalog.php');
    exit;
}

// Обработка формы заказа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cleaner = new Cleaner();
    $customer = $cleaner->clean($_POST['customer'] ?? '');
    $email = $cleaner->clean($_POST['email'] ?? '');
    $phone = $cleaner->clean($_POST['phone'] ?? '');
    $address = $cleaner->clean($_POST['address'] ?? '');
    
    if (empty($customer) || empty($email) || empty($phone) || empty($address)) {
        die('Ошибка: Заполните все поля формы!');
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Ошибка: Неверный формат email!');
    }
    
    // объект Order
    $order = new Order($customer, $email, $phone, $address);
    
    try {
        if (Eshop::saveOrder($order)) {
            $success = true;
            $orderId = $order->getId();
        } else {
            $error = 'Ошибка при сохранении заказа';
        }
    } catch (Exception $e) {
        $error = 'Ошибка: ' . $e->getMessage();
    }
} else {
    header('Location: ' . $base_url . 'app/create_order.php');
    exit;
}

$title = 'Результат оформления заказа';
require_once '__header.php';

if (isset($success) && $success): ?>
    <h1>Заказ успешно оформлен!</h1>
    <p>Номер вашего заказа: <strong><?= htmlspecialchars($orderId) ?></strong></p>
    <p>Спасибо за покупку! Мы свяжемся с вами в ближайшее время.</p>
    <p><a href="<?= $base_url ?>catalog.php">Вернуться в каталог</a></p>
<?php elseif (isset($error)): ?>
    <h1>Ошибка при оформлении заказа</h1>
    <div class="error"><?= htmlspecialchars($error) ?></div>
    <p><a href="<?= $base_url ?>app/create_order.php">Вернуться к форме заказа</a></p>
<?php endif; ?>

<?php require_once '__footer.php'; ?>