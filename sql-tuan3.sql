-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for my_store
CREATE DATABASE IF NOT EXISTS `my_store` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `my_store`;

-- Dumping structure for table my_store.category
CREATE TABLE IF NOT EXISTS `category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table my_store.category: ~5 rows (approximately)
INSERT INTO `category` (`id`, `name`, `description`) VALUES
	(1, 'Điện thoại', 'Danh mục các loại điện thoại'),
	(2, 'Laptop', 'Danh mục các loại laptop'),
	(3, 'Máy tính bảng', 'Danh mục các loại máy tính bảng'),
	(4, 'Phụ kiện', 'Danh mục phụ kiện điện tử'),
	(5, 'Thiết bị âm thanh', 'Danh mục loa, tai nghe, micro');

-- Dumping structure for table my_store.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table my_store.orders: ~0 rows (approximately)
INSERT INTO `orders` (`id`, `name`, `phone`, `address`, `created_at`) VALUES
	(1, 'a', '0123456789', '12343432', '2026-05-27 02:29:54'),
	(2, 'a', '0123456789', '321321313133', '2026-05-27 02:35:16'),
	(3, 'a', '0123456789', '12312313', '2026-05-27 02:43:11'),
	(4, 'a', '2424242', '3131421', '2026-05-27 02:52:57'),
	(5, 'a', '0123456789', '13213132', '2026-05-27 03:09:12'),
	(6, 'a', '0123456789', '31241414', '2026-05-27 03:17:10');

-- Dumping structure for table my_store.order_details
CREATE TABLE IF NOT EXISTS `order_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table my_store.order_details: ~0 rows (approximately)
INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
	(1, 1, 6, 1, 24490000.00),
	(2, 2, 6, 1, 24490000.00),
	(3, 3, 6, 1, 24490000.00),
	(4, 4, 6, 1, 24490000.00),
	(5, 5, 6, 1, 24490000.00),
	(6, 6, 7, 1, 17990000.00);

-- Dumping structure for table my_store.product
CREATE TABLE IF NOT EXISTS `product` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `product_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table my_store.product: ~5 rows (approximately)
INSERT INTO `product` (`id`, `name`, `description`, `price`, `image`, `category_id`) VALUES
	(6, 'Iphone 17', 'Mới Nhất, Nhỏ Gọn Nhất', 24490000.00, 'uploads/iphone-17-xanh-duong-thumb-2-600x600.jpg', 1),
	(7, 'Iphone 15 plus', 'Chip Apple A16 Bionic\r\n', 17990000.00, 'uploads/iphone-15-plus-128gb-den-thumb-600x600.jpg', 1),
	(8, 'Iphone 17 Pro', 'Chip Apple A19 Pro 6 nhân\r\n', 34090000.00, 'uploads/iphone-17-pro-cam-thumb-600x600.jpg', 1),
	(9, 'MacBook Neo 13', 'MacBook mới nhất', 15990000.00, 'uploads/macbook-neo-13-inch-a18-pro-8gb-256gb-thumb-600x600.jpg', 2),
	(10, 'Macbook Air 15', 'MacBook Mạnh Năm 2020', 39990000.00, 'uploads/macbook-air-15-inch-m5-24gb-512gb-thumb-2-639086565094206368-600x600.jpg', 2),
	(11, 'Ốp lưng MagSafe iPhone 17 Pro Max', 'Phụ kiện chính hãng Apple', 1990000.00, 'uploads/op-lung-magsafe-iphone-17-pro-max-aramid-pitaka-ultra-slim-co-pitatap-thumb-639137693581265236-600x600-600x600.jpg', 4),
	(12, 'Bao da Smart Folio cho iPad Pro ', 'Phụ kiện chính hãng Apple', 21990000.00, 'uploads/bao-da-smart-folio-cho-ipad-pro-m4-11-inch-thumb-1-600x600.jpg', 4),
	(13, 'iPad Air M4 11 inch WiFi 128GB', 'Máy tinh Bảng Ngon Hiện Tại', 19390000.00, 'uploads/ipad-air-m4-11-inch-wifi-128gb-xam-thumb-600x600.jpg', 3),
	(14, 'iPad Pro M5 11 inch WiFi 256GB', 'Máy Tính Bảng Ngon Nhất', 28090000.00, 'uploads/ipad-pro-m5-wifi-11-inch-black-thumb-600x600.jpg', 3);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
