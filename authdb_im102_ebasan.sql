-- ============================================================
--  Database: authdb_im102_ebasan  (unified auth + inventory)
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- ── Users (auth) ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
  `id`            int(11)      NOT NULL AUTO_INCREMENT,
  `username`      varchar(50)  NOT NULL,
  `email`         varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role`          enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at`    timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email`    (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ── Categories ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `categories` (
  `id`   int(11)      NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Electronics'),
(2, 'Food'),
(3, 'Office Supplies'),
(4, 'Clothing'),
(5, 'Home Appliances');

-- ── Suppliers ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `suppliers` (
  `id`             int(11)      NOT NULL AUTO_INCREMENT,
  `name`           varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone`          varchar(20)  DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `suppliers` (`id`, `name`, `contact_person`, `phone`) VALUES
(1, 'TechCorp',        'Ruben Ebasan',    '09123456789'),
(2, 'Fresh Foods Inc.','Albhend Bacalso', '09187654321'),
(3, 'SupplyHub',       'Carey Estomo',    '09221112222');

-- ── Products ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `products` (
  `id`          int(11)        NOT NULL AUTO_INCREMENT,
  `name`        varchar(150)   NOT NULL,
  `description` text           DEFAULT NULL,
  `price`       decimal(10,2)  NOT NULL,
  `stock`       int(11)        DEFAULT 0,
  `category_id` int(11)        DEFAULT NULL,
  `supplier_id` int(11)        DEFAULT NULL,
  `created_at`  timestamp      NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `supplier_id` (`supplier_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `products_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`  (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `category_id`, `supplier_id`) VALUES
(4,  'Bread',         'Fresh loaf bread',          50.00,     100, 2, 2),
(5,  'Milk',          '1 liter fresh milk',         90.00,     60,  2, 2),
(6,  'Coffee',        'Premium coffee pack',        250.00,    40,  2, 2),
(7,  'Notebook',      '80-page notebook',           35.00,     150, 3, 3),
(8,  'Ballpen',       'Blue ink pen',               15.00,     300, 3, 3),
(9,  'T-Shirt',       'Cotton t-shirt',             350.00,    80,  4, 3),
(10, 'Jeans',         'Denim jeans',                950.00,    45,  4, 3),
(11, 'Electric Fan',  'Stand fan',                  1800.00,   20,  5, 1),
(12, 'Rice Cooker',   '1.8L rice cooker',           2200.00,   15,  5, 1),
(13, 'Laptop',        '15-inch business laptop',    45000.00,  10,  1, 1),
(14, 'Wireless Mouse','Optical wireless mouse',     500.00,    50,  1, 1),
(15, 'Keyboard',      'Mechanical keyboard',        1200.00,   25,  1, 1);

-- ── AUTO_INCREMENT offsets ────────────────────────────────────
ALTER TABLE `users`      MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `categories` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
ALTER TABLE `suppliers`  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `products`   MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

COMMIT;
