<?php
class Basket {
    private static $basket = [];
    private static $cookieName = 'eshop';
    
    public static function init() {
        if (isset($_COOKIE[self::$cookieName])) {
            self::$basket = json_decode($_COOKIE[self::$cookieName], true);
        } else {
            self::create();
        }
    }

    public static function create() {
        self::$basket = ['order-id' => uniqid() . bin2hex(random_bytes(8))];
        self::save();
    }

    public static function read() {
        return self::$basket;
    }

    public static function add($itemId, $quantity = 1) {
        if (isset(self::$basket[$itemId])) {
            self::$basket[$itemId] += $quantity;
        } else {
            self::$basket[$itemId] = $quantity;
        }
        self::save();
    }

    public static function remove($itemId) {
        if (isset(self::$basket[$itemId])) {
            unset(self::$basket[$itemId]);
            self::save();
        }
    }
    
    public static function save() {
        setcookie(
            self::$cookieName,
            json_encode(self::$basket),
            time() + (30 * 24 * 3600), // 30 дней
            '/',
            '',
            false,
            true
        );
    }

public static function clear() {
    $orderId = self::$basket['order-id'] ?? uniqid() . bin2hex(random_bytes(8));
    self::$basket = ['order-id' => $orderId];
    self::save();
}

    public static function isEmpty() {
        return count(self::$basket) <= 1;
    }
    
    public static function getOrderId() {
        return self::$basket['order-id'] ?? '';
    }
}
?>