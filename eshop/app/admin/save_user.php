<?php
require_once '../../core/init.php';

if (!Eshop::isAdmin()) {
    header('Location: ../../enter.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = htmlspecialchars(trim($_POST['login'] ?? ''));
    $password = $_POST['password'] ?? '';
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    
    if (empty($login) || empty($password) || empty($email)) {
        die('Ошибка: Заполните все поля!');
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Ошибка: Неверный формат email!');
    }
    
    try {
        $db = Eshop::getDB();
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO admins (login, password, email) VALUES (?, ?, ?)");
        
        if ($stmt->execute([$login, $hashedPassword, $email])) {
            echo 'Администратор успешно добавлен!';
            echo '<br><a href="create_user.php">Добавить еще</a> | ';
            echo '<a href="admin.php">В админку</a>';
            exit;
        } else {
            $error = 'Ошибка при добавлении администратора (возможно, логин уже существует)';
        }
    } catch (Exception $e) {
        $error = 'Ошибка: ' . $e->getMessage();
    }
} else {
    header('Location: create_user.php');
    exit;
}

$title = 'Результат добавления пользователя';
require_once '../__header.php';

if (isset($error)) {
    echo '<div class="error">' . htmlspecialchars($error) . '</div>';
    echo '<p><a href="create_user.php">Вернуться к форме</a></p>';
}

require_once '../__footer.php';
?>