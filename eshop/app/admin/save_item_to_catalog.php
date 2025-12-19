<?php
require_once '../../core/init.php';

if (!Eshop::isAdmin()) {
    header('Location: ../../enter.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title'] ?? '');
    $author = htmlspecialchars($_POST['author'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $pubyear = intval($_POST['pubyear'] ?? date('Y'));
    
    if (empty($title) || empty($author) || $price <= 0) {
        die('Ошибка: Заполните все поля правильно!');
    }
    
    $db = Eshop::getDB();
    $stmt = $db->prepare("INSERT INTO catalog (title, author, price, pubyear) VALUES (?, ?, ?, ?)");
    
    if ($stmt->execute([$title, $author, $price, $pubyear])) {

        header('Location: add_item_to_catalog.php?success=1');
        exit;
    } else {
        $error = 'Ошибка при добавлении товара в базу данных';
    }
} else {
    
    header('Location: add_item_to_catalog.php');
    exit;
}

$title = 'Результат добавления товара';
require_once '../__header.php';

if (isset($error)) {
    echo '<div class="error">' . htmlspecialchars($error) . '</div>';
    echo '<p><a href="add_item_to_catalog.php">Вернуться к форме</a></p>';
}

require_once '../__footer.php';
?>