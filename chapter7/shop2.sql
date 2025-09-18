-- Adminer 4.8.1 MySQL 10.4.32-MariaDB dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

DROP DATABASE IF EXISTS `shop2`;
CREATE DATABASE `shop2` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci */;
USE `shop2`;

DROP TABLE IF EXISTS `customer`;

CREATE TABLE `customer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `address` varchar(200) NOT NULL,
  `login` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `login` (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

INSERT INTO `customer` (`id`, `name`, `address`, `login`, `password`) VALUES
(1,	'熊木 和夫',	'東京都新宿区西新宿2-8-1',	'staff',	'wert'),
(2,	'熊木 和子',	'東京都新宿区西新宿2-8-1',	'kkkk',	'wert'),
(3,	'佐々木 和夫',	'東京都新宿区西新宿2-8-1',	'sasaki',	'$2y$10$6FxjmHNggdwr6ugHZT2oIuVYKkmPnz.1kAfZHOedkPOaLLzdxKosq'),
(4,	'佐々木 和子',	'東京都新宿区西新宿2-8-1',	'ssss',	'$2y$10$6FxjmHNggdwr6ugHZT2oIuVYKkmPnz.1kAfZHOedkPOaLLzdxKosq');

DROP TABLE IF EXISTS `favorite`;
CREATE TABLE `favorite` (
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  PRIMARY KEY (`customer_id`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `favorite_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`),
  CONSTRAINT `favorite_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

INSERT INTO `favorite` (`customer_id`, `product_id`) VALUES
(1,	3);

DROP TABLE IF EXISTS `product`;
CREATE TABLE `product` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `price` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

INSERT INTO `product` (`id`, `name`, `price`) VALUES
(1,	'松の実',	700),
(2,	'くるみ',	270),
(3,	'ひまわりの種',	210),
(4,	'アーモンド',	220),
(5,	'カシューナッツ',	250),
(6,	'ジャイアントコーン',	180),
(7,	'ピスタチオ',	310),
(8,	'マカダミアナッツ',	600),
(9,	'かぼちゃの種',	180),
(10,	'ピーナッツ',	150),
(11,	'クコの実',	400);

DROP TABLE IF EXISTS `purchase`;
CREATE TABLE `purchase` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `purchase_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

INSERT INTO `purchase` (`id`, `customer_id`, `date`) VALUES
(1,	2,	'2025-03-03'),
(2,	1,	'2025-03-03'),
(3,	1,	'2025-03-04'),
(4,	1,	'2025-03-04'),
(5,	2,	'2025-03-04'),
(6,	2,	'2025-03-06'),
(7,	2,	'2025-03-07'),
(8,	1,	'2025-03-07'),
(9,	3,	'2025-04-03'),
(10,	3,	'2025-04-03'),
(11,	4,	'2025-04-04'),
(12,	3,	'2025-04-05'),
(13,	4,	'2025-04-06'),
(14,	2,	'2025-04-05'),
(15,	1,	'2025-04-04'),
(16,	3,	'2025-04-09');

DROP TABLE IF EXISTS `purchase_detail`;
CREATE TABLE `purchase_detail` (
  `purchase_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `count` int(11) NOT NULL,
  PRIMARY KEY (`purchase_id`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `purchase_detail_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchase` (`id`),
  CONSTRAINT `purchase_detail_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

INSERT INTO `purchase_detail` (`purchase_id`, `product_id`, `count`) VALUES
(1,	3,	2),
(2,	4,	2),
(2,	5,	2),
(2,	7,	4),
(3,	5,	1),
(4,	4,	2),
(5,	6,	1),
(6,	3,	5),
(6,	9,	2),
(7,	2,	2),
(7,	6,	3),
(7,	11,	12),
(8,	4,	1),
(8,	10,	1),
(9,	4,	2),
(9,	5,	2),
(9,	7,	4),
(10,	5,	1),
(11,	4,	2),
(12,	6,	1),
(13,	9,	2),
(14,	2,	2),
(14,	3,	5),
(15,	6,	3),
(16,	9,	21);
