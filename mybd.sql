CREATE DATABASE IF NOT EXISTS eshop DEFAULT CHARACTER SET utf8mb4;
USE eshop;

CREATE TABLE catalog (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    pubyear INT NOT NULL
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50) UNIQUE NOT NULL,
    customer VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    address TEXT NOT NULL,
    created DATETIME NOT NULL
);

CREATE TABLE ordered_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50) NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    created DATETIME NOT NULL
);

DELIMITER //

CREATE PROCEDURE spAddItemToCatalog(IN p_title VARCHAR(255), IN p_author VARCHAR(255), IN p_price DECIMAL(10,2), IN p_pubyear INT)
BEGIN
    INSERT INTO catalog (title, author, price, pubyear) VALUES (p_title, p_author, p_price, p_pubyear);
END //

CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT * FROM catalog;
END //

CREATE PROCEDURE spGetItemsForBasket(IN p_ids VARCHAR(1000))
BEGIN
    SET @sql = CONCAT('SELECT * FROM catalog WHERE id IN (', p_ids, ')');
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END //

CREATE PROCEDURE spSaveOrder(IN p_order_id VARCHAR(50), IN p_customer VARCHAR(255), IN p_email VARCHAR(255), IN p_phone VARCHAR(50), IN p_address TEXT)
BEGIN
    INSERT INTO orders (order_id, customer, email, phone, address, created) 
    VALUES (p_order_id, p_customer, p_email, p_phone, p_address, NOW());
END //

CREATE PROCEDURE spSaveOrderedItems(IN p_order_id VARCHAR(50), IN p_item_id INT, IN p_quantity INT)
BEGIN
    INSERT INTO ordered_items (order_id, item_id, quantity) VALUES (p_order_id, p_item_id, p_quantity);
END //

CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT * FROM orders ORDER BY created DESC;
END //

CREATE PROCEDURE spGetOrderedItems(IN p_order_id VARCHAR(50))
BEGIN
    SELECT c.title, c.author, c.pubyear, c.price, oi.quantity 
    FROM ordered_items oi 
    JOIN catalog c ON oi.item_id = c.id 
    WHERE oi.order_id = p_order_id;
END //

CREATE PROCEDURE spSaveAdmin(IN p_login VARCHAR(50), IN p_password VARCHAR(255), IN p_email VARCHAR(255))
BEGIN
    INSERT INTO admins (login, password, email, created) VALUES (p_login, p_password, p_email, NOW());
END //

CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(50))
BEGIN
    SELECT * FROM admins WHERE login = p_login LIMIT 1;
END //

DELIMITER ;