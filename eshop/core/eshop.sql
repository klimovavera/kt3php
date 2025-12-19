
DELIMITER $$

-- 1. Добавление товара в каталог
CREATE PROCEDURE spAddItemToCatalog(
    IN p_title VARCHAR(255),
    IN p_author VARCHAR(255),
    IN p_price DECIMAL(10,2),
    IN p_pubyear INT
)
BEGIN
    INSERT INTO catalog (title, author, price, pubyear)
    VALUES (p_title, p_author, p_price, p_pubyear);
END$$

-- 2. Получение каталога
CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT * FROM catalog ORDER BY id;
END$$

-- 3. Получение товаров для корзины (упрощенная версия)
CREATE PROCEDURE spGetItemsForBasket()
BEGIN
    SELECT * FROM catalog;
END$$

-- 4. Сохранение заказа
CREATE PROCEDURE spSaveOrder(
    IN p_order_id VARCHAR(50),
    IN p_customer VARCHAR(255),
    IN p_email VARCHAR(255),
    IN p_phone VARCHAR(20),
    IN p_address TEXT
)
BEGIN
    INSERT INTO orders (order_id, customer, email, phone, address) 
    VALUES (p_order_id, p_customer, p_email, p_phone, p_address);
END$$

-- 5. Сохранение товаров заказа
CREATE PROCEDURE spSaveOrderedItems(
    IN p_order_id VARCHAR(50),
    IN p_item_id INT,
    IN p_quantity INT
)
BEGIN
    INSERT INTO ordered_items (order_id, item_id, quantity) 
    VALUES (p_order_id, p_item_id, p_quantity);
END$$

-- 6. Получение заказов
CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT * FROM orders ORDER BY created DESC;
END$$

-- 7. Получение товаров заказа
CREATE PROCEDURE spGetOrderedItems(
    IN p_order_id VARCHAR(50)
)
BEGIN
    SELECT c.*, oi.quantity 
    FROM ordered_items oi
    JOIN catalog c ON c.id = oi.item_id
    WHERE oi.order_id = p_order_id;
END$$

-- 8. Добавление администратора
CREATE PROCEDURE spSaveAdmin(
    IN p_login VARCHAR(50),
    IN p_password VARCHAR(255),
    IN p_email VARCHAR(255)
)
BEGIN
    INSERT INTO admins (login, password, email) 
    VALUES (p_login, p_password, p_email);
END$$

-- 9. Получение администратора
CREATE PROCEDURE spGetAdmin(
    IN p_login VARCHAR(50)
)
BEGIN
    SELECT * FROM admins WHERE login = p_login;
END$$

DELIMITER ;