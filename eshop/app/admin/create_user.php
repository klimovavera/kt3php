<?php
require_once '../../core/init.php';

if (!Eshop::isAdmin()) {
    header('Location: ../../enter.php');
    exit;
}

$title = 'Добавление пользователя';
require_once '../__header.php';
?>

<h1>Добавить пользователя</h1>
<p><a href='/eshop/app/admin/admin.php'>Назад в админку</a></p>

<form action="save_user.php" method="post">
    <div>
        <label>Логин:</label> 
        <input type="text" name="login" size="25" required>
    </div>
    <div>
        <label>Пароль:</label> 
        <input type="password" name="password" size="25" required>
    </div>
    <div>
        <label>Email:</label> 
        <input type="email" name="email" size="25" required>
    </div>
    <div>
        <input type="submit" value="Создать">
    </div>
</form>

<?php require_once '../__footer.php'; ?>