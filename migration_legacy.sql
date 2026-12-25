-- Выполнить после database.sql только для обновления старой базы; сначала сделайте резервную копию.
-- DDL в MySQL выполняет неявный COMMIT. При ошибке остановите импорт, не удаляйте строки.
USE shop_db;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='users' AND column_name='last_name'), 'SELECT 1', 'ALTER TABLE users ADD COLUMN last_name VARCHAR(100) NOT NULL DEFAULT ''''');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='users' AND column_name='patronymic'), 'SELECT 1', 'ALTER TABLE users ADD COLUMN patronymic VARCHAR(100) NULL');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='orders' AND column_name='customer_name'), 'SELECT 1', 'ALTER TABLE orders ADD COLUMN customer_name VARCHAR(200) NOT NULL DEFAULT ''''');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='orders' AND column_name='phone'), 'SELECT 1', 'ALTER TABLE orders ADD COLUMN phone VARCHAR(30) NOT NULL DEFAULT ''''');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='order_items' AND column_name='product_title'), 'SELECT 1', 'ALTER TABLE order_items ADD COLUMN product_title VARCHAR(255) NOT NULL DEFAULT ''''');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='users' AND column_name='auth_version'), 'SELECT 1', 'ALTER TABLE users ADD COLUMN auth_version INT UNSIGNED NOT NULL DEFAULT 0');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

ALTER TABLE users MODIFY COLUMN email VARCHAR(254) NOT NULL;
ALTER TABLE orders MODIFY COLUMN total_price DECIMAL(14,2) NOT NULL;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.table_constraints WHERE constraint_schema=DATABASE() AND table_name='orders' AND constraint_name='fk_orders_user'), 'SELECT 1', 'ALTER TABLE orders ADD CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.table_constraints WHERE constraint_schema=DATABASE() AND table_name='order_items' AND constraint_name='fk_items_order'), 'SELECT 1', 'ALTER TABLE order_items ADD CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.table_constraints WHERE constraint_schema=DATABASE() AND table_name='order_items' AND constraint_name='fk_items_product'), 'SELECT 1', 'ALTER TABLE order_items ADD CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Для старых заказов название товара берём из текущей карточки, если снимка ещё нет.
UPDATE order_items oi JOIN products p ON p.id=oi.product_id SET oi.product_title=p.title WHERE oi.product_title='';

-- Добавляем проверки для старой схемы. Некорректные данные требуется исправить вручную.
SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.table_constraints WHERE constraint_schema=DATABASE() AND table_name='users' AND constraint_name='chk_users_role'), 'SELECT 1', 'ALTER TABLE users ADD CONSTRAINT chk_users_role CHECK (role IN (''user'', ''admin''))');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.table_constraints WHERE constraint_schema=DATABASE() AND table_name='products' AND constraint_name='chk_products_price'), 'SELECT 1', 'ALTER TABLE products ADD CONSTRAINT chk_products_price CHECK (price > 0)');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.table_constraints WHERE constraint_schema=DATABASE() AND table_name='orders' AND constraint_name='chk_orders_total'), 'SELECT 1', 'ALTER TABLE orders ADD CONSTRAINT chk_orders_total CHECK (total_price > 0)');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.table_constraints WHERE constraint_schema=DATABASE() AND table_name='order_items' AND constraint_name='chk_items_quantity'), 'SELECT 1', 'ALTER TABLE order_items ADD CONSTRAINT chk_items_quantity CHECK (quantity BETWEEN 1 AND 99)');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.table_constraints WHERE constraint_schema=DATABASE() AND table_name='order_items' AND constraint_name='chk_items_price'), 'SELECT 1', 'ALTER TABLE order_items ADD CONSTRAINT chk_items_price CHECK (price > 0)');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS(SELECT 1 FROM information_schema.statistics WHERE table_schema=DATABASE() AND table_name='orders' AND index_name='idx_orders_user_created'), 'SELECT 1', 'ALTER TABLE orders ADD INDEX idx_orders_user_created (user_id, created_at)');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
