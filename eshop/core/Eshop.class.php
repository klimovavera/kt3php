<?php
class Eshop {
    private static $db = null;
    public static function init($config) {
        $dsn = "mysql:host={$config['HOST']};dbname={$config['NAME']};charset=utf8";
        try {
            self::$db = new PDO($dsn, $config['USER'], $config['PASS']);
            self::$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Ошибка подключения к БД: " . $e->getMessage());
        }
    }
    
    //  КАТАЛОГ 
public static function addItemToCatalog($book) {
    try {
        echo "<div style='background: yellow; padding: 10px;'>";
        echo "<strong>DEBUG addItemToCatalog:</strong><br>";
        echo "Title: " . htmlspecialchars($book->getTitle()) . "<br>";
        echo "Author: " . htmlspecialchars($book->getAuthor()) . "<br>";
        echo "Price: " . $book->getPrice() . "<br>";
        echo "Pubyear: " . $book->getPubyear() . "<br>";
        
        $stmt = self::$db->prepare("CALL spAddItemToCatalog(:title, :author, :price, :pubyear)");
        echo "Prepared statement OK<br>";
        
        $result = $stmt->execute([
            ':title' => $book->getTitle(),
            ':author' => $book->getAuthor(),
            ':price' => $book->getPrice(),
            ':pubyear' => $book->getPubyear()
        ]);
        
        echo "Execute result: " . ($result ? 'TRUE' : 'FALSE') . "<br>";
        echo "Rows affected: " . $stmt->rowCount() . "<br>";
        echo "</div>";
        
        return $result;
        
    } catch (PDOException $e) {
        echo "<div style='background: red; color: white; padding: 10px;'>";
        echo "<strong>PDO ERROR:</strong> " . $e->getMessage() . "<br>";
        echo "</div>";
        return false;
    }
    
    // INSERT вместо процедуры
    try {
        $sql = "INSERT INTO catalog (title, author, price, pubyear) 
                VALUES (:title, :author, :price, :pubyear)";
        $stmt = self::$db->prepare($sql);
        $result = $stmt->execute([
            ':title' => $book->getTitle(),
            ':author' => $book->getAuthor(),
            ':price' => $book->getPrice(),
            ':pubyear' => $book->getPubyear()
        ]);
        echo "DEBUG: Insert result: " . ($result ? 'true' : 'false') . "<br>";
        echo "DEBUG: Last insert ID: " . self::$db->lastInsertId() . "<br>";
        return $result;
    } catch (PDOException $e) {
        echo "DEBUG: PDO Error: " . $e->getMessage() . "<br>";
        return false;
    }
}

    // Получение каталога товаров
    public static function getItemsFromCatalog() {
        $stmt = self::$db->query("CALL spGetCatalog()");
        $items = [];
        while ($row = $stmt->fetch()) {
            $items[] = new Book($row['title'], $row['author'], $row['price'], $row['pubyear'], $row['id']);
        }
        return new ArrayIterator($items);
    }
    
    //  КОРЗИНА 
    public static function addItemToBasket($itemId, $quantity = 1) {
        Basket::add($itemId, $quantity);
    }
    public static function removeItemFromBasket($itemId) {
        Basket::remove($itemId);
    }
    public static function getItemsFromBasket() {
        $basket = Basket::read();
        if (count($basket) <= 1) return new ArrayIterator([]);
        
        $itemIds = [];
        foreach ($basket as $id => $quantity) {
            if ($id !== 'order-id' && is_numeric($id)) {
                $itemIds[] = (int)$id;
            }
        }
        
        if (empty($itemIds)) return new ArrayIterator([]);
        
        $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
        $stmt = self::$db->prepare("SELECT c.* FROM catalog c WHERE c.id IN ($placeholders)");
        $stmt->execute($itemIds);
        
        $items = [];
        while ($row = $stmt->fetch()) {
            $book = new Book($row['title'], $row['author'], $row['price'], $row['pubyear'], $row['id']);
            $items[] = [
                'book' => $book,
                'quantity' => $basket[$row['id']]
            ];
        }
        return new ArrayIterator($items);
    }
    
    // ЗАКАЗЫ
public static function saveOrder($order) {
    try {
        self::$db->beginTransaction();
        
        $stmt = self::$db->prepare("CALL spSaveOrder(:order_id, :customer, :email, :phone, :address)");
        $stmt->execute([
            ':order_id' => $order->getId(),
            ':customer' => $order->getCustomer(),
            ':email' => $order->getEmail(),
            ':phone' => $order->getPhone(),
            ':address' => $order->getAddress()
        ]);
        
        $stmt = self::$db->prepare("CALL spSaveOrderedItems(:order_id, :item_id, :quantity)");
        
        $items = $order->getItems();
        foreach ($items as $itemId => $quantity) {
            if ($itemId && $quantity > 0) {
                $stmt->execute([
                    ':order_id' => $order->getId(),
                    ':item_id' => $itemId,
                    ':quantity' => $quantity
                ]);
            }
        }
        
        self::$db->commit();
        
        // Очищаем корзину 
        Basket::clear();
        
        return true;
    } catch (Exception $e) {
        if (self::$db->inTransaction()) {
            self::$db->rollBack();
        }
        throw $e;
    }
}
    // Получение всех заказов
    public static function getOrders() {
        $stmt = self::$db->query("CALL spGetOrders()");
        $orders = [];
        while ($row = $stmt->fetch()) {
            $order = new Order(
                $row['customer'],
                $row['email'],
                $row['phone'],
                $row['address']
            );
            $order->setId($row['order_id']);
            $order->setCreated($row['created']);
            $orders[] = $order;
        }
        return new ArrayIterator($orders);
    }
    // Получение товаров конкретного заказа
public static function getOrderedItems($orderId) {
    $stmt = self::$db->prepare("CALL spGetOrderedItems(:order_id)");
    $stmt->execute([':order_id' => $orderId]);
    
    $items = [];
    while ($row = $stmt->fetch()) {
        $book = new Book(
            $row['title'],
            $row['author'],
            $row['price'],
            $row['pubyear'],
            $row['id']
        );
        $book->quantity = $row['quantity'];
        $items[] = $book;
    }
    return new ArrayIterator($items);
}

    // АДМИНИСТРАТОРЫ 
    public static function userAdd($user) {
        $stmt = self::$db->prepare("CALL spSaveAdmin(:login, :password, :email)");
        return $stmt->execute([
            ':login' => $user->getLogin(),
            ':password' => self::createHash($user->getPassword()),
            ':email' => $user->getEmail()
        ]);
    }
    public static function userCheck($user) {
        $stmt = self::$db->prepare("CALL spGetAdmin(:login)");
        $stmt->execute([':login' => $user->getLogin()]);
        $admin = $stmt->fetch();
        
        return ($admin && password_verify($user->getPassword(), $admin['password']));
    }
    public static function userGet($user) {
        $stmt = self::$db->prepare("CALL spGetAdmin(:login)");
        $stmt->execute([':login' => $user->getLogin()]);
        $data = $stmt->fetch();
        
        if ($data) {
            return new User($data['login'], '', $data['email']);
        }
        return null;
    }
    // Создание хэша пароля
    public static function createHash($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    // Проверка авторизации администратора
    public static function isAdmin() {
        return isset($_SESSION['admin']) && $_SESSION['admin'] === true;
    }
    // Авторизация администратора
    public static function logIn($user) {
        if (self::userCheck($user)) {
            $_SESSION['admin'] = true;
            $_SESSION['admin_login'] = $user->getLogin();
            return true;
        }
        return false;
    }
    // Выход из системы
    public static function logOut() {
        unset($_SESSION['admin'], $_SESSION['admin_login']);
        session_destroy();
    }
    // Получение соединения с БД (для отладки)
    public static function getDB() {
        return self::$db;
    }
}
?>