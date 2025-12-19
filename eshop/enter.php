<?php
require_once 'core/init.php';

if (Eshop::isAdmin()) {
    header('Location: app/admin/admin.php');
    exit;
}

$title = 'Вход для администратора';
require_once 'app/__header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = new User($_POST['login'], $_POST['password'], '');
    
    if (Eshop::logIn($user)) {
        header('Location: app/admin/admin.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>

<h1>Вход для администратора</h1>

<?php if (isset($error)): ?>
<div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="login-form">
    <div class="form-group">
        <label for="login">Логин:</label>
        <input type="text" id="login" name="login" required>
    </div>
    
    <div class="form-group">
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password" required>
    </div>
    
    <button type="submit" class="btn">Войти</button>
</form>

<?php require_once 'app/__footer.php'; ?>