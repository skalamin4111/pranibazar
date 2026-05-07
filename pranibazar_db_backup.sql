/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: qurbaniposu
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `animal_images`
--

DROP TABLE IF EXISTS `animal_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `animal_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `animal_id` bigint(20) unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `animal_images_animal_id_foreign` (`animal_id`),
  CONSTRAINT `animal_images_animal_id_foreign` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `animal_images`
--

LOCK TABLES `animal_images` WRITE;
/*!40000 ALTER TABLE `animal_images` DISABLE KEYS */;
INSERT INTO `animal_images` VALUES
(1,16,'animals/kNLCzXp9aUzsqEh0TjMe1k0oRDGalZRV2yIAp2kX.jpg',1,'2026-03-14 14:13:51','2026-03-14 14:13:51'),
(2,17,'animals/Gu9PcFovVlV2tYLi5MxKWIAZQcVBKMMwu8TWyCR7.jpg',1,'2026-03-14 14:15:40','2026-03-14 14:15:40'),
(4,19,'animals/cKzMhYgRmCLgC8Z1ucjJ5EfdO1etsSuRQkgjXoHK.webp',1,'2026-03-14 14:22:48','2026-03-14 14:22:48'),
(5,20,'animals/5fnMa3FlOGPo3MLrKo79qYngWt4ZjJoqqeStqVlM.webp',1,'2026-03-14 14:27:24','2026-03-14 14:27:24'),
(6,21,'animals/K2GVH3x9xKRiSkhkoF9Aqy9lCgQs2DPnSptIsx4j.jpg',1,'2026-03-14 14:40:39','2026-03-14 14:40:39'),
(7,22,'animals/sDsgMm4FgxNEu3D3biSR6tENnXJEp5Qwsdl5s9Sr.jpg',1,'2026-03-14 14:45:22','2026-03-14 14:45:22'),
(8,23,'animals/5DJWHqema9CbZaA9q25DAFWA1gqNjHpmiCv8V79A.jpg',1,'2026-03-14 14:48:26','2026-03-14 14:48:26'),
(9,24,'animals/8MtrlhNYOr74iE4Ca1PQs0FYVkh6SvH5Zu4be8Yg.jpg',1,'2026-03-14 14:54:29','2026-03-14 14:54:29'),
(10,25,'animals/ptRrPqUH6HtM8jUzl3oFuZawZHHPeppiZZNtVorg.jpg',1,'2026-03-14 14:59:14','2026-03-14 14:59:14'),
(11,26,'animals/b5DtpjSQYeVv3rBNJIg1vpC4weRfvPwBnvUO1ySM.jpg',1,'2026-03-14 18:33:38','2026-03-14 18:33:38');
/*!40000 ALTER TABLE `animal_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `animals`
--

DROP TABLE IF EXISTS `animals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `animals` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `unique_id` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `farmer_id` bigint(20) unsigned DEFAULT NULL,
  `location_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `breed` varchar(255) DEFAULT NULL,
  `age_years` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `age_months` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `weight_kg` decimal(8,2) DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `body_color` varchar(255) DEFAULT NULL,
  `health_condition` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `description` text DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `views` bigint(20) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `animals_slug_unique` (`slug`),
  UNIQUE KEY `animals_unique_id_unique` (`unique_id`),
  KEY `animals_user_id_foreign` (`user_id`),
  KEY `animals_category_id_foreign` (`category_id`),
  KEY `animals_location_id_foreign` (`location_id`),
  KEY `animals_farmer_id_foreign` (`farmer_id`),
  CONSTRAINT `animals_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `animals_farmer_id_foreign` FOREIGN KEY (`farmer_id`) REFERENCES `farmers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `animals_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `animals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `animals`
--

LOCK TABLES `animals` WRITE;
/*!40000 ALTER TABLE `animals` DISABLE KEYS */;
INSERT INTO `animals` VALUES
(16,NULL,13,7,NULL,151,'Big Cute Deshi Cow for Qurbani','big-cute-deshi-cow-for-qurbani','Khati Deshi',3,5,250.00,'Large','Red','Excellent',250000.00,'Big Cute Deshi Cow for Qurbani','01955801666','01955801666','approved',0,'2026-03-14 14:13:51','2026-03-14 14:13:51'),
(17,NULL,13,7,NULL,215,'White Gold Big Cow for Sale','white-gold-big-cow-for-sale','Khati Deshi',2,2,270.00,'Large','Red','Excellent',260000.00,'White Gold Big Cow for Sale','01955801666','01955801666','approved',0,'2026-03-14 14:15:40','2026-03-14 14:15:40'),
(19,NULL,13,7,NULL,179,'Funny Cow','funny-cow','Funny',2,7,200.00,'Medium','Black & White','Fair',400000.00,'Funny Cow','01955801666','01955801666','approved',0,'2026-03-14 14:22:48','2026-03-14 14:22:48'),
(20,NULL,13,8,NULL,205,'High Quality Male / Female Barbari Qurbani Goat','high-quality-male-female-barbari-qurbani-goat','Barbari',2,6,100.00,'Medium','Brown & White','Excellent',80000.00,'High Quality Male / Female Barbari Qurbani Goat','01955801666','01955801666','approved',0,'2026-03-14 14:27:24','2026-03-14 14:27:24'),
(21,NULL,13,7,NULL,196,'Chocolate Black Large Cow for Qurbani','chocolate-black-large-cow-for-qurbani','Deshi',3,6,400.00,'Large','Chocolate Black','Excellent',500000.00,'Chocolate Black Large Cow for Qurbani','01955801666','01955801666','approved',0,'2026-03-14 14:40:39','2026-03-14 14:40:39'),
(22,NULL,13,7,NULL,146,'Khati Deshi Big Cow for Sale','khati-deshi-big-cow-for-sale','Khati Deshi',2,8,250.00,'Large','Milky White','Excellent',300000.00,'Khati Deshi Big Cow for Sale','01955801666','01955801666','approved',0,'2026-03-14 14:45:22','2026-03-14 14:45:22'),
(23,NULL,13,8,NULL,144,'White Goat','white-goat','Deshi',1,7,50.00,'Medium','White','Good',30000.00,'White Goat','01955801666','01955801666','approved',0,'2026-03-14 14:48:26','2026-03-14 14:48:26'),
(24,NULL,13,10,NULL,237,'Big Camel for Qurbani','big-camel-for-qurbani','Arabian',3,9,500.00,'Medium','Red','Excellent',1000000.00,'Big Camel for Qurbani','01955801666','01955801666','approved',1,'2026-03-14 14:54:29','2026-05-03 14:30:42'),
(25,NULL,13,7,NULL,160,'Extra Large Red Bull','extra-large-red-bull','Khati Deshi',3,5,400.00,'Extra Large','Red','Excellent',700000.00,'Extra Large Red Bull','01955801666','01955801666','approved',3,'2026-03-14 14:59:14','2026-05-05 14:51:09'),
(26,NULL,13,7,NULL,205,'cow','cow','Khati Deshi',2,6,200.00,'Small','Red','Excellent',100000.00,'cow','01955801666','01955801666','approved',3,'2026-03-14 18:33:38','2026-05-04 03:13:35');
/*!40000 ALTER TABLE `animals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(7,'Cow','cow','🐄',1,'2026-03-14 13:42:49','2026-03-14 13:42:49'),
(8,'Goat','goat','🐐',1,'2026-03-14 13:42:49','2026-03-14 13:42:49'),
(9,'Sheep','sheep','🐑',1,'2026-03-14 13:42:49','2026-03-14 13:42:49'),
(10,'Camel','camel','🐪',1,'2026-03-14 13:42:49','2026-03-14 13:42:49'),
(11,'Buffalo','buffalo','🐃',1,'2026-03-14 13:42:49','2026-03-14 13:42:49');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `farmers`
--

DROP TABLE IF EXISTS `farmers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `farmers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `unique_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `fathers_name` varchar(255) DEFAULT NULL,
  `mothers_name` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `mobile_number` varchar(255) NOT NULL,
  `emergency_contact_number` varchar(255) DEFAULT NULL,
  `union_number` varchar(255) NOT NULL,
  `ward_number` varchar(255) NOT NULL,
  `serial_number` int(10) unsigned NOT NULL,
  `added_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `farmers_unique_id_unique` (`unique_id`),
  KEY `farmers_added_by_foreign` (`added_by`),
  CONSTRAINT `farmers_added_by_foreign` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `farmers`
--

LOCK TABLES `farmers` WRITE;
/*!40000 ALTER TABLE `farmers` DISABLE KEYS */;
INSERT INTO `farmers` VALUES
(1,'11020001','Test Farmer',NULL,NULL,NULL,NULL,'01955801666',NULL,'11','2',1,12,'2026-05-03 15:52:27','2026-05-03 15:52:27');
/*!40000 ALTER TABLE `farmers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `locations`
--

DROP TABLE IF EXISTS `locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `locations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `union_name` varchar(255) NOT NULL,
  `ward` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=259 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `locations`
--

LOCK TABLES `locations` WRITE;
/*!40000 ALTER TABLE `locations` DISABLE KEYS */;
INSERT INTO `locations` VALUES
(133,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dumuria',1),
(134,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dumuria',2),
(135,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dumuria',3),
(136,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dumuria',4),
(137,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dumuria',5),
(138,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dumuria',6),
(139,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dumuria',7),
(140,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dumuria',8),
(141,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dumuria',9),
(142,'2026-03-14 14:04:48','2026-03-14 14:04:48','Maguraghona',1),
(143,'2026-03-14 14:04:48','2026-03-14 14:04:48','Maguraghona',2),
(144,'2026-03-14 14:04:48','2026-03-14 14:04:48','Maguraghona',3),
(145,'2026-03-14 14:04:48','2026-03-14 14:04:48','Maguraghona',4),
(146,'2026-03-14 14:04:48','2026-03-14 14:04:48','Maguraghona',5),
(147,'2026-03-14 14:04:48','2026-03-14 14:04:48','Maguraghona',6),
(148,'2026-03-14 14:04:48','2026-03-14 14:04:48','Maguraghona',7),
(149,'2026-03-14 14:04:48','2026-03-14 14:04:48','Maguraghona',8),
(150,'2026-03-14 14:04:48','2026-03-14 14:04:48','Maguraghona',9),
(151,'2026-03-14 14:04:48','2026-03-14 14:04:48','Bhandarpara',1),
(152,'2026-03-14 14:04:48','2026-03-14 14:04:48','Bhandarpara',2),
(153,'2026-03-14 14:04:48','2026-03-14 14:04:48','Bhandarpara',3),
(154,'2026-03-14 14:04:48','2026-03-14 14:04:48','Bhandarpara',4),
(155,'2026-03-14 14:04:48','2026-03-14 14:04:48','Bhandarpara',5),
(156,'2026-03-14 14:04:48','2026-03-14 14:04:48','Bhandarpara',6),
(157,'2026-03-14 14:04:48','2026-03-14 14:04:48','Bhandarpara',7),
(158,'2026-03-14 14:04:48','2026-03-14 14:04:48','Bhandarpara',8),
(159,'2026-03-14 14:04:48','2026-03-14 14:04:48','Bhandarpara',9),
(160,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sahos',1),
(161,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sahos',2),
(162,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sahos',3),
(163,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sahos',4),
(164,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sahos',5),
(165,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sahos',6),
(166,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sahos',7),
(167,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sahos',8),
(168,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sahos',9),
(169,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rudaghara',1),
(170,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rudaghara',2),
(171,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rudaghara',3),
(172,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rudaghara',4),
(173,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rudaghara',5),
(174,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rudaghara',6),
(175,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rudaghara',7),
(176,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rudaghara',8),
(177,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rudaghara',9),
(178,'2026-03-14 14:04:48','2026-03-14 14:04:48','Gutudia',1),
(179,'2026-03-14 14:04:48','2026-03-14 14:04:48','Gutudia',2),
(180,'2026-03-14 14:04:48','2026-03-14 14:04:48','Gutudia',3),
(181,'2026-03-14 14:04:48','2026-03-14 14:04:48','Gutudia',4),
(182,'2026-03-14 14:04:48','2026-03-14 14:04:48','Gutudia',5),
(183,'2026-03-14 14:04:48','2026-03-14 14:04:48','Gutudia',6),
(184,'2026-03-14 14:04:48','2026-03-14 14:04:48','Gutudia',7),
(185,'2026-03-14 14:04:48','2026-03-14 14:04:48','Gutudia',8),
(186,'2026-03-14 14:04:48','2026-03-14 14:04:48','Gutudia',9),
(187,'2026-03-14 14:04:48','2026-03-14 14:04:48','Shovna',1),
(188,'2026-03-14 14:04:48','2026-03-14 14:04:48','Shovna',2),
(189,'2026-03-14 14:04:48','2026-03-14 14:04:48','Shovna',3),
(190,'2026-03-14 14:04:48','2026-03-14 14:04:48','Shovna',4),
(191,'2026-03-14 14:04:48','2026-03-14 14:04:48','Shovna',5),
(192,'2026-03-14 14:04:48','2026-03-14 14:04:48','Shovna',6),
(193,'2026-03-14 14:04:48','2026-03-14 14:04:48','Shovna',7),
(194,'2026-03-14 14:04:48','2026-03-14 14:04:48','Shovna',8),
(195,'2026-03-14 14:04:48','2026-03-14 14:04:48','Shovna',9),
(196,'2026-03-14 14:04:48','2026-03-14 14:04:48','Kharnia',1),
(197,'2026-03-14 14:04:48','2026-03-14 14:04:48','Kharnia',2),
(198,'2026-03-14 14:04:48','2026-03-14 14:04:48','Kharnia',3),
(199,'2026-03-14 14:04:48','2026-03-14 14:04:48','Kharnia',4),
(200,'2026-03-14 14:04:48','2026-03-14 14:04:48','Kharnia',5),
(201,'2026-03-14 14:04:48','2026-03-14 14:04:48','Kharnia',6),
(202,'2026-03-14 14:04:48','2026-03-14 14:04:48','Kharnia',7),
(203,'2026-03-14 14:04:48','2026-03-14 14:04:48','Kharnia',8),
(204,'2026-03-14 14:04:48','2026-03-14 14:04:48','Kharnia',9),
(205,'2026-03-14 14:04:48','2026-03-14 14:04:48','Atalia',1),
(206,'2026-03-14 14:04:48','2026-03-14 14:04:48','Atalia',2),
(207,'2026-03-14 14:04:48','2026-03-14 14:04:48','Atalia',3),
(208,'2026-03-14 14:04:48','2026-03-14 14:04:48','Atalia',4),
(209,'2026-03-14 14:04:48','2026-03-14 14:04:48','Atalia',5),
(210,'2026-03-14 14:04:48','2026-03-14 14:04:48','Atalia',6),
(211,'2026-03-14 14:04:48','2026-03-14 14:04:48','Atalia',7),
(212,'2026-03-14 14:04:48','2026-03-14 14:04:48','Atalia',8),
(213,'2026-03-14 14:04:48','2026-03-14 14:04:48','Atalia',9),
(214,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dhamalia',1),
(215,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dhamalia',2),
(216,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dhamalia',3),
(217,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dhamalia',4),
(218,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dhamalia',5),
(219,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dhamalia',6),
(220,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dhamalia',7),
(221,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dhamalia',8),
(222,'2026-03-14 14:04:48','2026-03-14 14:04:48','Dhamalia',9),
(223,'2026-03-14 14:04:48','2026-03-14 14:04:48','Magurkhali',1),
(224,'2026-03-14 14:04:48','2026-03-14 14:04:48','Magurkhali',2),
(225,'2026-03-14 14:04:48','2026-03-14 14:04:48','Magurkhali',3),
(226,'2026-03-14 14:04:48','2026-03-14 14:04:48','Magurkhali',4),
(227,'2026-03-14 14:04:48','2026-03-14 14:04:48','Magurkhali',5),
(228,'2026-03-14 14:04:48','2026-03-14 14:04:48','Magurkhali',6),
(229,'2026-03-14 14:04:48','2026-03-14 14:04:48','Magurkhali',7),
(230,'2026-03-14 14:04:48','2026-03-14 14:04:48','Magurkhali',8),
(231,'2026-03-14 14:04:48','2026-03-14 14:04:48','Magurkhali',9),
(232,'2026-03-14 14:04:48','2026-03-14 14:04:48','Raghunathpur',1),
(233,'2026-03-14 14:04:48','2026-03-14 14:04:48','Raghunathpur',2),
(234,'2026-03-14 14:04:48','2026-03-14 14:04:48','Raghunathpur',3),
(235,'2026-03-14 14:04:48','2026-03-14 14:04:48','Raghunathpur',4),
(236,'2026-03-14 14:04:48','2026-03-14 14:04:48','Raghunathpur',5),
(237,'2026-03-14 14:04:48','2026-03-14 14:04:48','Raghunathpur',6),
(238,'2026-03-14 14:04:48','2026-03-14 14:04:48','Raghunathpur',7),
(239,'2026-03-14 14:04:48','2026-03-14 14:04:48','Raghunathpur',8),
(240,'2026-03-14 14:04:48','2026-03-14 14:04:48','Raghunathpur',9),
(241,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rangpur',1),
(242,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rangpur',2),
(243,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rangpur',3),
(244,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rangpur',4),
(245,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rangpur',5),
(246,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rangpur',6),
(247,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rangpur',7),
(248,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rangpur',8),
(249,'2026-03-14 14:04:48','2026-03-14 14:04:48','Rangpur',9),
(250,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sharafpur',1),
(251,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sharafpur',2),
(252,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sharafpur',3),
(253,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sharafpur',4),
(254,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sharafpur',5),
(255,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sharafpur',6),
(256,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sharafpur',7),
(257,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sharafpur',8),
(258,'2026-03-14 14:04:48','2026-03-14 14:04:48','Sharafpur',9);
/*!40000 ALTER TABLE `locations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2014_10_12_000000_create_users_table',1),
(2,'2014_10_12_100000_create_password_reset_tokens_table',1),
(3,'2019_08_19_000000_create_failed_jobs_table',1),
(4,'2019_12_14_000001_create_personal_access_tokens_table',1),
(5,'2026_03_12_165008_add_fields_to_users_table',1),
(6,'2026_03_12_165008_create_categories_table',1),
(7,'2026_03_12_165008_create_locations_table',1),
(8,'2026_03_12_165009_create_animals_table',1),
(9,'2026_03_12_165010_create_animal_images_table',1),
(10,'2026_03_12_165011_create_reports_table',1),
(11,'2026_03_12_194221_add_field_officer_and_size_to_tables',1),
(12,'2026_03_12_220127_update_locations_table_for_dumuria_localization',1),
(13,'2026_05_03_173944_create_farmers_table',2),
(14,'2026_05_03_181853_add_personal_info_to_farmers_table',3),
(15,'2026_05_04_173029_add_farmer_and_unique_id_to_animals_table',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `animal_id` bigint(20) unsigned NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` enum('pending','reviewed','dismissed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reports_user_id_foreign` (`user_id`),
  KEY `reports_animal_id_foreign` (`animal_id`),
  CONSTRAINT `reports_animal_id_foreign` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reports`
--

LOCK TABLES `reports` WRITE;
/*!40000 ALTER TABLE `reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('user','field_officer','admin') NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(12,'Admin','admin@qurbaniposu.com','01700000000','admin',1,'2026-03-14 13:43:01','$2y$10$SsKTmZEH6gjheaWE2OI4uOohEapfdbAl2TgwuN78C5uWaK8yW7rFm',NULL,'2026-03-14 13:43:01','2026-03-14 13:43:01'),
(13,'Test Field Officer','test@officer.com','01955801666','field_officer',1,NULL,'$2y$12$7Kyo5qPoktX4Aq.9tZA0AuFFH.YxQJ2r2rvvmSO8l/IsjyUt29qz.',NULL,'2026-03-14 14:10:32','2026-03-14 14:10:32');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-05 20:55:28
