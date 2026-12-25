-- Пример для администратора MySQL. Замените пароль на собственный случайный.
-- Учетная запись не должна иметь административных прав на сервере MySQL.
-- Если Open Server использует другое имя клиента вместо localhost,
-- укажите точный локальный host своей среды.
CREATE USER 'shop_app'@'localhost' IDENTIFIED BY 'REPLACE_WITH_YOUR_UNIQUE_PASSWORD';
GRANT SELECT, INSERT (name,last_name,patronymic,email,password), UPDATE (password,auth_version) ON shop_db.users TO 'shop_app'@'localhost';
GRANT SELECT, INSERT ON shop_db.products TO 'shop_app'@'localhost';
GRANT SELECT, INSERT ON shop_db.orders TO 'shop_app'@'localhost';
GRANT SELECT, INSERT ON shop_db.order_items TO 'shop_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON shop_db.auth_attempts TO 'shop_app'@'localhost';
