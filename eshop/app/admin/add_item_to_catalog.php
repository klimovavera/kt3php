<?php
require_once '../../core/init.php';

if (!Eshop::isAdmin()) {
    header('Location: ../../enter.php');
    exit;
}

$title = 'Добавление товара в каталог';
require_once '../__header.php';
?>

<h1>Добавить товар в каталог</h1>
<p><a href='/eshop/app/admin/admin.php'>Назад в админку</a></p>    

<form action="save_item_to_catalog.php" method="post">
    <div>
        <label>Название:</label> 
        <input type="text" name="title" size="50" required>
    </div>
    <div>
        <label>Автор:</label>
        <input type="text" name="author" size="50" required>
    </div>
    <div>
        <label>Год издания:</label> 
        <input type="text" name="pubyear" size="50" maxlength="4" required>
    </div>
    <div>
        <label>Цена (руб.):</label> 
        <input type="text" name="price" size="50" maxlength="6" required>
    </div>
    <div>
        <input type="submit" value="Добавить">
    </div>
</form>

<?php require_once '../__footer.php'; ?>