-- MySQL dump 10.13  Distrib 8.4.13, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: ilabs-ecommerce-db
-- ------------------------------------------------------
-- Server version	8.4.13-0ubuntu0.26.04.2

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `advertisement_popups`
--

DROP TABLE IF EXISTS `advertisement_popups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `advertisement_popups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_delay` int unsigned NOT NULL DEFAULT '0',
  `stay_delay` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `advertisement_popups`
--

LOCK TABLES `advertisement_popups` WRITE;
/*!40000 ALTER TABLE `advertisement_popups` DISABLE KEYS */;
INSERT INTO `advertisement_popups` VALUES (1,'Why TypeScript Is a Game-Changer for Developers','advertisement-popups/01M909MHM6TADDK50BX5JQND0T.jpeg','https://drive.google.com/file/d/123N2kz3mXw4Wemq36J4cDR646AFyjdas/view?usp=sharing',0,0,1,'2026-12-04 10:29:42','2026-12-04 10:29:42');
/*!40000 ALTER TABLE `advertisement_popups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attribute_value_variant`
--

DROP TABLE IF EXISTS `attribute_value_variant`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attribute_value_variant` (
  `variant_id` bigint unsigned NOT NULL,
  `attribute_value_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`variant_id`,`attribute_value_id`),
  KEY `attribute_value_variant_attribute_value_id_foreign` (`attribute_value_id`),
  CONSTRAINT `attribute_value_variant_attribute_value_id_foreign` FOREIGN KEY (`attribute_value_id`) REFERENCES `attribute_values` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attribute_value_variant_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attribute_value_variant`
--

LOCK TABLES `attribute_value_variant` WRITE;
/*!40000 ALTER TABLE `attribute_value_variant` DISABLE KEYS */;
INSERT INTO `attribute_value_variant` VALUES (1,1,NULL,NULL),(4,50,NULL,NULL),(32,4,NULL,NULL),(32,45,NULL,NULL),(168,3,NULL,NULL),(168,43,NULL,NULL),(169,3,NULL,NULL),(169,44,NULL,NULL),(170,3,NULL,NULL),(170,45,NULL,NULL),(171,3,NULL,NULL),(171,46,NULL,NULL),(172,3,NULL,NULL),(172,47,NULL,NULL),(173,3,NULL,NULL),(173,48,NULL,NULL),(174,1,NULL,NULL),(174,43,NULL,NULL),(175,1,NULL,NULL),(175,44,NULL,NULL),(176,1,NULL,NULL),(176,45,NULL,NULL),(177,1,NULL,NULL),(177,46,NULL,NULL),(178,1,NULL,NULL),(178,47,NULL,NULL),(179,1,NULL,NULL),(179,48,NULL,NULL),(180,2,NULL,NULL),(180,43,NULL,NULL),(181,2,NULL,NULL),(181,44,NULL,NULL),(182,2,NULL,NULL),(182,45,NULL,NULL),(183,2,NULL,NULL),(183,46,NULL,NULL),(184,2,NULL,NULL),(184,47,NULL,NULL),(185,2,NULL,NULL),(185,48,NULL,NULL),(186,4,NULL,NULL),(186,43,NULL,NULL),(187,4,NULL,NULL),(187,44,NULL,NULL),(188,4,NULL,NULL),(188,46,NULL,NULL),(189,4,NULL,NULL),(189,47,NULL,NULL),(190,4,NULL,NULL),(190,48,NULL,NULL),(191,5,NULL,NULL),(191,43,NULL,NULL),(192,5,NULL,NULL),(192,44,NULL,NULL),(193,5,NULL,NULL),(193,45,NULL,NULL),(194,5,NULL,NULL),(194,46,NULL,NULL),(195,5,NULL,NULL),(195,47,NULL,NULL),(196,5,NULL,NULL),(196,48,NULL,NULL),(197,43,NULL,NULL),(197,49,NULL,NULL),(198,44,NULL,NULL),(198,49,NULL,NULL),(199,45,NULL,NULL),(199,49,NULL,NULL),(200,46,NULL,NULL),(200,49,NULL,NULL),(201,47,NULL,NULL),(201,49,NULL,NULL),(202,48,NULL,NULL),(202,49,NULL,NULL),(203,51,NULL,NULL);
/*!40000 ALTER TABLE `attribute_value_variant` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attribute_values`
--

DROP TABLE IF EXISTS `attribute_values`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attribute_values` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `attribute_id` bigint unsigned NOT NULL,
  `value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_id` bigint unsigned DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attribute_values_attribute_id_value_unit_id_unique` (`attribute_id`,`value`,`unit_id`),
  KEY `attribute_values_unit_id_foreign` (`unit_id`),
  KEY `attribute_values_attribute_id_index` (`attribute_id`),
  CONSTRAINT `attribute_values_attribute_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attribute_values_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attribute_values`
--

LOCK TABLES `attribute_values` WRITE;
/*!40000 ALTER TABLE `attribute_values` DISABLE KEYS */;
INSERT INTO `attribute_values` VALUES (1,1,'Red',NULL,0,1,'2026-10-14 15:23:35','2026-10-14 15:23:35'),(2,1,'Blue',NULL,0,1,'2026-10-14 15:23:35','2026-10-14 15:23:35'),(3,1,'Yellow',NULL,0,1,'2026-10-14 15:23:35','2026-10-14 15:23:35'),(4,1,'Green',NULL,0,1,'2026-10-14 15:23:35','2026-10-14 15:23:35'),(5,1,'Orange',NULL,0,1,'2026-10-14 15:23:35','2026-10-14 15:23:35'),(43,2,'M',NULL,0,1,'2026-10-19 01:37:48','2026-10-19 01:37:48'),(44,2,'L',NULL,0,1,'2026-10-19 01:45:31','2026-10-19 01:45:31'),(45,2,'X',NULL,0,1,'2026-10-19 01:45:31','2026-10-19 01:45:31'),(46,2,'XL',NULL,0,1,'2026-10-19 01:45:31','2026-10-19 01:45:31'),(47,2,'XXL',NULL,0,1,'2026-10-19 01:45:31','2026-10-19 01:45:31'),(48,2,'XXXL',NULL,0,1,'2026-10-19 01:45:31','2026-10-19 01:45:31'),(49,1,'Indigo',NULL,0,1,'2026-10-19 01:48:20','2026-10-19 01:48:20'),(50,3,'8',2,0,1,'2026-10-19 02:52:30','2026-10-19 02:52:30'),(51,3,'16',2,0,1,'2026-10-19 02:52:30','2026-10-19 02:52:30'),(52,3,'32',2,0,1,'2026-10-19 02:52:30','2026-10-19 02:52:30');
/*!40000 ALTER TABLE `attribute_values` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attributes`
--

DROP TABLE IF EXISTS `attributes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attributes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attributes`
--

LOCK TABLES `attributes` WRITE;
/*!40000 ALTER TABLE `attributes` DISABLE KEYS */;
INSERT INTO `attributes` VALUES (1,'Color',1,'2026-10-14 15:23:35','2026-10-19 01:48:20'),(2,'Size',1,'2026-10-17 11:24:39','2026-10-19 01:45:31'),(3,'Ram',1,'2026-10-19 02:52:30','2026-10-19 02:52:30');
/*!40000 ALTER TABLE `attributes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `automation_settings`
--

DROP TABLE IF EXISTS `automation_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `automation_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `scope` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'global',
  `mode` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `auto_fraud_check` tinyint(1) NOT NULL DEFAULT '1',
  `auto_confirm_orders` tinyint(1) NOT NULL DEFAULT '1',
  `auto_book_courier` tinyint(1) NOT NULL DEFAULT '1',
  `fraud_review_threshold` tinyint unsigned NOT NULL DEFAULT '40',
  `active_courier_provider_id` bigint unsigned DEFAULT NULL,
  `fallback_courier_provider_id` bigint unsigned DEFAULT NULL,
  `auto_fallback_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `automation_settings_scope_unique` (`scope`),
  KEY `automation_settings_active_courier_provider_id_foreign` (`active_courier_provider_id`),
  KEY `automation_settings_fallback_courier_provider_id_foreign` (`fallback_courier_provider_id`),
  CONSTRAINT `automation_settings_active_courier_provider_id_foreign` FOREIGN KEY (`active_courier_provider_id`) REFERENCES `courier_providers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `automation_settings_fallback_courier_provider_id_foreign` FOREIGN KEY (`fallback_courier_provider_id`) REFERENCES `courier_providers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `automation_settings`
--

LOCK TABLES `automation_settings` WRITE;
/*!40000 ALTER TABLE `automation_settings` DISABLE KEYS */;
INSERT INTO `automation_settings` VALUES (1,'global','automatic',1,1,1,40,1,1,1,'2026-10-28 00:52:35','2026-10-28 05:22:23');
/*!40000 ALTER TABLE `automation_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `banner_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `banner_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_slide` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES (1,'awd','banners/01M5A4ARGD9HRA3F1K9X0KJ1C3.png',1,0,0,'2026-10-19 13:06:35','2026-10-19 13:06:35');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `sub_category_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_slug_unique` (`slug`),
  KEY `brands_category_id_is_active_index` (`category_id`,`is_active`),
  KEY `brands_sub_category_id_is_active_index` (`sub_category_id`,`is_active`),
  CONSTRAINT `brands_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `brands_sub_category_id_foreign` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,1,1,'Zespri','zespri',NULL,1,0,'2026-10-14 15:25:05','2026-10-14 15:25:05');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-integration-settings.v2.sslcommerz','a:10:{s:2:\"id\";i:3;s:3:\"key\";s:10:\"sslcommerz\";s:11:\"credentials\";s:312:\"eyJpdiI6InFTdDYrVW1hK1poQk5jV3Y4NzZ6VXc9PSIsInZhbHVlIjoibjk2YWhic3BhMnZhVkErM2RnSCt5L0xaOEpCWUxPdDVETUdRMWtudFZ1U1QvRktqeEh3VnBoY0t1RklEd1Yra1I5d0E2a1FRM1J6MGpRNW9FU1dVWHhicXI2WVV6K3ZqaExFbTBnVVlwckk9IiwibWFjIjoiODM3ZGMwOWY1ODMyNGQyZTBiNWExNDgyNjIwZTY1YTM5NWU3YTMwY2M3ODM0ODE0YTkxMTdhYWZiMjQ0N2NjNiIsInRhZyI6IiJ9\";s:8:\"settings\";s:17:\"{\"sandbox\": true}\";s:10:\"is_enabled\";i:1;s:17:\"connection_status\";s:7:\"unknown\";s:15:\"last_checked_at\";N;s:10:\"last_error\";N;s:10:\"created_at\";s:19:\"2026-11-05 07:25:15\";s:10:\"updated_at\";s:19:\"2026-11-05 07:26:02\";}',1793846869),('laravel-cache-spatie.permission.cache','a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:74:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:12:\"admin.access\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:17:\"attributes.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:17:\"attributes.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:15:\"attributes.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:15:\"attributes.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:14:\"banners.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:14:\"banners.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:12:\"banners.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:12:\"banners.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:13:\"brands.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:13:\"brands.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:11:\"brands.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:11:\"brands.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:17:\"categories.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:17:\"categories.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:15:\"categories.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:15:\"categories.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:18:\"flash_sales.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:18:\"flash_sales.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:16:\"flash_sales.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:16:\"flash_sales.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:14:\"footers.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:14:\"footers.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:12:\"footers.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:12:\"footers.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:29:\"inventory_reservations.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:29:\"inventory_reservations.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:27:\"inventory_reservations.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:27:\"inventory_reservations.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:15:\"products.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:15:\"products.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:13:\"products.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:13:\"products.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:12:\"roles.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:12:\"roles.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:10:\"roles.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:10:\"roles.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:15:\"settings.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:15:\"settings.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:13:\"settings.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:13:\"settings.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:25:\"stock_adjustments.approve\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:24:\"stock_adjustments.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:24:\"stock_adjustments.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:22:\"stock_adjustments.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:22:\"stock_adjustments.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:20:\"stock_entries.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:20:\"stock_entries.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:18:\"stock_entries.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:18:\"stock_entries.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:50;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:21:\"sub_categories.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:51;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:21:\"sub_categories.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:52;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:19:\"sub_categories.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:53;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:19:\"sub_categories.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:54;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:16:\"suppliers.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:55;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:16:\"suppliers.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:56;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:14:\"suppliers.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:57;a:4:{s:1:\"a\";i:58;s:1:\"b\";s:14:\"suppliers.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:58;a:4:{s:1:\"a\";i:59;s:1:\"b\";s:12:\"units.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:59;a:4:{s:1:\"a\";i:60;s:1:\"b\";s:12:\"units.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:60;a:4:{s:1:\"a\";i:61;s:1:\"b\";s:10:\"units.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:61;a:4:{s:1:\"a\";i:62;s:1:\"b\";s:10:\"units.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:62;a:4:{s:1:\"a\";i:63;s:1:\"b\";s:18:\"users.assign_roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:63;a:4:{s:1:\"a\";i:64;s:1:\"b\";s:12:\"users.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:64;a:4:{s:1:\"a\";i:65;s:1:\"b\";s:12:\"users.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:65;a:4:{s:1:\"a\";i:66;s:1:\"b\";s:10:\"users.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:66;a:4:{s:1:\"a\";i:67;s:1:\"b\";s:10:\"users.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:67;a:4:{s:1:\"a\";i:69;s:1:\"b\";s:14:\"coupons.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:68;a:4:{s:1:\"a\";i:70;s:1:\"b\";s:14:\"coupons.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:69;a:4:{s:1:\"a\";i:71;s:1:\"b\";s:12:\"coupons.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:70;a:4:{s:1:\"a\";i:72;s:1:\"b\";s:12:\"coupons.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:71;a:4:{s:1:\"a\";i:73;s:1:\"b\";s:23:\"product_reviews.approve\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:72;a:4:{s:1:\"a\";i:74;s:1:\"b\";s:22:\"product_reviews.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:73;a:4:{s:1:\"a\";i:75;s:1:\"b\";s:20:\"product_reviews.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:1:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:11:\"Super Admin\";s:1:\"c\";s:3:\"web\";}}}',1793929880);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint unsigned NOT NULL,
  `variant_id` bigint unsigned NOT NULL,
  `quantity` decimal(12,3) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_cart_id_variant_id_unique` (`cart_id`,`variant_id`),
  UNIQUE KEY `cart_items_cart_variant_unique` (`cart_id`,`variant_id`),
  KEY `cart_items_variant_id_foreign` (`variant_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
INSERT INTO `cart_items` VALUES (56,1,4,3.000,'2026-11-12 15:49:11','2026-11-12 15:55:42');
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carts_user_id_unique` (`user_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
INSERT INTO `carts` VALUES (1,1,'2026-10-24 01:24:32','2026-10-24 01:24:32');
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Grocery','grocery',NULL,1,0,0,'2026-10-14 15:24:31','2026-10-14 15:24:31'),(2,'Fashion','fashion',NULL,1,0,0,'2026-10-19 01:35:00','2026-10-19 01:35:00');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupon_product`
--

DROP TABLE IF EXISTS `coupon_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupon_product` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupon_product_coupon_id_product_id_unique` (`coupon_id`,`product_id`),
  KEY `coupon_product_product_id_foreign` (`product_id`),
  CONSTRAINT `coupon_product_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `coupon_product_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupon_product`
--

LOCK TABLES `coupon_product` WRITE;
/*!40000 ALTER TABLE `coupon_product` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupon_product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupon_usages`
--

DROP TABLE IF EXISTS `coupon_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupon_usages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned DEFAULT NULL,
  `discount_amount` decimal(12,2) NOT NULL,
  `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'applied',
  `redeemed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `coupon_usages_coupon_id_foreign` (`coupon_id`),
  KEY `coupon_usages_user_id_foreign` (`user_id`),
  CONSTRAINT `coupon_usages_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `coupon_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupon_usages`
--

LOCK TABLES `coupon_usages` WRITE;
/*!40000 ALTER TABLE `coupon_usages` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupon_usages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `scope` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'order',
  `discount_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_value` decimal(12,2) NOT NULL,
  `max_discount_amount` decimal(12,2) DEFAULT NULL,
  `min_order_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `usage_limit` int unsigned DEFAULT NULL,
  `usage_limit_per_user` int unsigned DEFAULT NULL,
  `usage_count` int unsigned NOT NULL DEFAULT '0',
  `starts_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `requires_below_cost_approval` tinyint(1) NOT NULL DEFAULT '0',
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approval_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`),
  KEY `coupons_approved_by_foreign` (`approved_by`),
  KEY `coupons_created_by_foreign` (`created_by`),
  KEY `coupons_updated_by_foreign` (`updated_by`),
  KEY `coupons_is_active_starts_at_expires_at_index` (`is_active`,`starts_at`,`expires_at`),
  CONSTRAINT `coupons_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `coupons_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `coupons_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'KG','Ram','awd','order','fixed',10.00,2.00,0.00,3,1,0,'2026-10-18 13:30:00','2026-10-21 13:30:00',1,0,NULL,NULL,NULL,1,1,'2026-10-18 13:30:48','2026-10-18 13:30:48');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courier_providers`
--

DROP TABLE IF EXISTS `courier_providers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `courier_providers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `credentials` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `settings` json DEFAULT NULL,
  `connection_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unknown',
  `last_checked_at` timestamp NULL DEFAULT NULL,
  `last_error` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courier_providers_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courier_providers`
--

LOCK TABLES `courier_providers` WRITE;
/*!40000 ALTER TABLE `courier_providers` DISABLE KEYS */;
INSERT INTO `courier_providers` VALUES (1,'Steadfast','1234',1,1,'eyJpdiI6ImhWd3NXZHhuTGhSTjB1dVF4NXBhamc9PSIsInZhbHVlIjoiVnIzS3Ria3VHcmZRV3R1ejY4c01ndz09IiwibWFjIjoiNDM0YWM2MDUwNzI2ZTQ0YWU0YzU3OTlmOTFkNmNiZjk5ZDRlZGViOTM3ZmU3OTNhY2RhODMyYTEzMmZlOTExMSIsInRhZyI6IiJ9','{\"c\": \"d\"}','unknown',NULL,NULL,'2026-10-28 05:04:19','2026-10-28 05:04:19');
/*!40000 ALTER TABLE `courier_providers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courier_shipments`
--

DROP TABLE IF EXISTS `courier_shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `courier_shipments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `courier_provider_id` bigint unsigned NOT NULL,
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `consignment_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tracking_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider_reference` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `idempotency_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cod_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `delivery_charge` decimal(12,2) NOT NULL DEFAULT '0.00',
  `provider_response` json DEFAULT NULL,
  `booked_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `failed_at` timestamp NULL DEFAULT NULL,
  `failure_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courier_shipments_idempotency_key_unique` (`idempotency_key`),
  KEY `courier_shipments_courier_provider_id_foreign` (`courier_provider_id`),
  KEY `courier_shipments_order_id_created_at_index` (`order_id`,`created_at`),
  KEY `courier_shipments_status_index` (`status`),
  KEY `courier_shipments_consignment_id_index` (`consignment_id`),
  KEY `courier_shipments_tracking_code_index` (`tracking_code`),
  CONSTRAINT `courier_shipments_courier_provider_id_foreign` FOREIGN KEY (`courier_provider_id`) REFERENCES `courier_providers` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `courier_shipments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courier_shipments`
--

LOCK TABLES `courier_shipments` WRITE;
/*!40000 ALTER TABLE `courier_shipments` DISABLE KEYS */;
/*!40000 ALTER TABLE `courier_shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery_charges`
--

DROP TABLE IF EXISTS `delivery_charges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `delivery_charges` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `inside_dhaka_charge` decimal(10,2) NOT NULL DEFAULT '0.00',
  `outside_dhaka_charge` decimal(10,2) NOT NULL DEFAULT '0.00',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `delivery_charges_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_charges`
--

LOCK TABLES `delivery_charges` WRITE;
/*!40000 ALTER TABLE `delivery_charges` DISABLE KEYS */;
INSERT INTO `delivery_charges` VALUES (1,'Standrand Delivary',80.00,120.00,NULL,1,'2026-10-20 16:20:48','2026-10-20 16:22:19');
/*!40000 ALTER TABLE `delivery_charges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
-- Table structure for table `flash_sale_variants`
--

DROP TABLE IF EXISTS `flash_sale_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flash_sale_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `flash_sale_id` bigint unsigned NOT NULL,
  `variant_id` bigint unsigned NOT NULL,
  `sale_price` decimal(15,2) NOT NULL,
  `quantity_limit` int unsigned DEFAULT NULL,
  `sold_quantity` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `flash_sale_variants_flash_sale_id_variant_id_unique` (`flash_sale_id`,`variant_id`),
  KEY `flash_sale_variants_variant_id_foreign` (`variant_id`),
  CONSTRAINT `flash_sale_variants_flash_sale_id_foreign` FOREIGN KEY (`flash_sale_id`) REFERENCES `flash_sales` (`id`) ON DELETE CASCADE,
  CONSTRAINT `flash_sale_variants_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flash_sale_variants`
--

LOCK TABLES `flash_sale_variants` WRITE;
/*!40000 ALTER TABLE `flash_sale_variants` DISABLE KEYS */;
INSERT INTO `flash_sale_variants` VALUES (1,1,1,197.00,20,0,'2026-10-17 15:56:09','2026-10-19 16:17:59'),(3,1,32,2222.00,NULL,0,'2026-10-20 13:45:58','2026-10-20 13:46:57'),(5,2,1,222.00,22,0,'2026-10-21 16:14:50','2026-10-21 16:14:59');
/*!40000 ALTER TABLE `flash_sale_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `flash_sales`
--

DROP TABLE IF EXISTS `flash_sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flash_sales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flash_sales_is_active_starts_at_ends_at_index` (`is_active`,`starts_at`,`ends_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flash_sales`
--

LOCK TABLES `flash_sales` WRITE;
/*!40000 ALTER TABLE `flash_sales` DISABLE KEYS */;
INSERT INTO `flash_sales` VALUES (1,'Ram','<p>adfssdfgsasedf</p>','2026-10-17 21:55:00','2026-10-21 22:17:00',1,'2026-10-17 15:56:09','2026-10-19 16:17:59'),(2,'Macbook Air M1','<p></p>','2026-10-19 22:36:00','2026-10-21 22:37:00',1,'2026-10-19 16:38:03','2026-10-19 16:38:11'),(3,'Ram','<p>awdawd</p>','2026-10-20 19:23:00','2026-10-20 19:23:00',1,'2026-10-20 13:23:54','2026-10-20 13:23:54');
/*!40000 ALTER TABLE `flash_sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `footer_categories`
--

DROP TABLE IF EXISTS `footer_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `footer_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `footer_categories_name_unique` (`name`),
  UNIQUE KEY `footer_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `footer_categories`
--

LOCK TABLES `footer_categories` WRITE;
/*!40000 ALTER TABLE `footer_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `footer_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `footer_subcategories`
--

DROP TABLE IF EXISTS `footer_subcategories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `footer_subcategories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `footer_category_id` bigint unsigned NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `footer_subcategories_slug_unique` (`slug`),
  KEY `footer_subcategories_footer_category_id_foreign` (`footer_category_id`),
  CONSTRAINT `footer_subcategories_footer_category_id_foreign` FOREIGN KEY (`footer_category_id`) REFERENCES `footer_categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `footer_subcategories`
--

LOCK TABLES `footer_subcategories` WRITE;
/*!40000 ALTER TABLE `footer_subcategories` DISABLE KEYS */;
/*!40000 ALTER TABLE `footer_subcategories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fraud_checks`
--

DROP TABLE IF EXISTS `fraud_checks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fraud_checks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `provider` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `score` decimal(5,2) DEFAULT NULL,
  `score_type` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivered_count` int unsigned DEFAULT NULL,
  `returned_count` int unsigned DEFAULT NULL,
  `requires_review` tinyint(1) NOT NULL DEFAULT '0',
  `provider_reference` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `result` json DEFAULT NULL,
  `error_message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `checked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fraud_checks_order_id_created_at_index` (`order_id`,`created_at`),
  KEY `fraud_checks_status_index` (`status`),
  CONSTRAINT `fraud_checks_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fraud_checks`
--

LOCK TABLES `fraud_checks` WRITE;
/*!40000 ALTER TABLE `fraud_checks` DISABLE KEYS */;
/*!40000 ALTER TABLE `fraud_checks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `integration_logs`
--

DROP TABLE IF EXISTS `integration_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `integration_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `provider` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `operation` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` bigint unsigned DEFAULT NULL,
  `http_status` smallint unsigned DEFAULT NULL,
  `attempt_number` smallint unsigned NOT NULL DEFAULT '1',
  `request_metadata` json DEFAULT NULL,
  `response_metadata` json DEFAULT NULL,
  `error_message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `integration_logs_provider_operation_created_at_index` (`provider`,`operation`,`created_at`),
  KEY `integration_logs_reference_type_reference_id_index` (`reference_type`,`reference_id`),
  KEY `integration_logs_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `integration_logs`
--

LOCK TABLES `integration_logs` WRITE;
/*!40000 ALTER TABLE `integration_logs` DISABLE KEYS */;
INSERT INTO `integration_logs` VALUES (1,'sslcommerz','payment_confirmation','success','payment',19,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"26110573623IkBYZej0FW2XEKP\", \"tran_id\": \"SSL261105073607I5SEQSIN\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-05 01:50:10','2026-11-05 01:50:10'),(2,'sslcommerz','payment_confirmation','success','payment',21,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"26110575102IrJwA4InJrgExHJ\", \"tran_id\": \"SSL261105075044HAAZBUBC\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-05 01:51:08','2026-11-05 01:51:08'),(3,'sslcommerz','payment_confirmation','success','payment',23,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"26110575247MOt3Y0ixqwyEhFl\", \"tran_id\": \"SSL261105075238LHEHXELO\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-05 01:52:53','2026-11-05 01:52:53'),(4,'sslcommerz','payment_confirmation','success','payment',24,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261105754282rWvV4cUhzuoi3O\", \"tran_id\": \"SSL261105075421ZZSU8ZOA\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-05 01:54:55','2026-11-05 01:54:55'),(5,'sslcommerz','payment_confirmation','success','payment',25,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"26110580117ET8qTzmmFu2eP3j\", \"tran_id\": \"SSL261105080108JXOZRN31\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-05 02:01:24','2026-11-05 02:01:24'),(6,'sslcommerz','payment_confirmation','success','payment',26,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"26110584243sww8bbkHib2YMTY\", \"tran_id\": \"SSL261105084233VXA3VU9E\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-05 02:42:49','2026-11-05 02:42:49'),(7,'sslcommerz','payment_confirmation','success','payment',33,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261111181659QktPtWloyXFIL4n\", \"tran_id\": \"SSL261111181640GMYAVXIZ\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-11 12:17:02','2026-11-11 12:17:02'),(8,'sslcommerz','payment_confirmation','success','payment',34,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261111182059gUHLn7UVTHcoRvy\", \"tran_id\": \"SSL261111182040ZDYW42RD\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-11 12:21:04','2026-11-11 12:21:04'),(9,'sslcommerz','payment_confirmation','success','payment',36,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261111182354cJE422VTYP7YlMT\", \"tran_id\": \"SSL261111182338PMTUNHU9\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-11 12:23:58','2026-11-11 12:23:58'),(10,'sslcommerz','payment_confirmation','success','payment',39,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261111220531cqTB9MoidXMkVKv\", \"tran_id\": \"SSL261111220454C7IPMTL7\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-11 16:05:36','2026-11-11 16:05:36'),(11,'sslcommerz','payment_confirmation','success','payment',41,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261112205035wWyWl9SkI8oYzUR\", \"tran_id\": \"SSL26111220502486QAD9F4\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-12 14:50:39','2026-11-12 14:50:39'),(12,'sslcommerz','payment_confirmation','success','payment',42,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261112205601MRiaTMaAbnIDRDN\", \"tran_id\": \"SSL261112205548E3DQKNWY\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-12 14:56:03','2026-11-12 14:56:03'),(13,'sslcommerz','payment_confirmation','success','payment',44,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261112212046w1GPMnfDooobcxX\", \"tran_id\": \"SSL261112212035ACJJDOKM\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-12 15:20:48','2026-11-12 15:20:48'),(14,'sslcommerz','payment_confirmation','success','payment',47,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261112214639cTgLCJkzb79sQJx\", \"tran_id\": \"SSL261112214618DP33ISDR\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-12 15:46:40','2026-11-12 15:46:40'),(15,'sslcommerz','payment_validation','failed','payment',48,NULL,1,NULL,'{\"validation_id\": \"261112214824wnGoHjrewIPIJLJ\"}','SSLCOMMERZ validation endpoint returned HTTP 500','2026-11-12 15:48:25','2026-11-12 15:48:25'),(16,'sslcommerz','payment_validation','failed','payment',48,NULL,1,NULL,'{\"validation_id\": \"261112214847kjqbIXDeyulcbWm\"}','SSLCOMMERZ validation endpoint returned HTTP 500','2026-11-12 15:48:48','2026-11-12 15:48:48'),(17,'sslcommerz','payment_validation','failed','payment',48,NULL,1,NULL,'{\"validation_id\": \"261112214902srq8e44BmCQKBaw\"}','SSLCOMMERZ validation endpoint returned HTTP 500','2026-11-12 15:49:03','2026-11-12 15:49:03'),(18,'sslcommerz','payment_confirmation','success','payment',49,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261112221248EfgT3hQArKhUlQ4\", \"tran_id\": \"SSL2611122212322VU9INWB\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-12 16:12:49','2026-11-12 16:12:49'),(19,'sslcommerz','payment_validation','failed','payment',50,NULL,1,NULL,'{\"validation_id\": \"261112221409sEMGohQMKQExS8s\"}','SSLCOMMERZ validation endpoint returned HTTP 500','2026-11-12 16:14:10','2026-11-12 16:14:10'),(20,'sslcommerz','payment_validation','failed','payment',50,NULL,1,NULL,'{\"validation_id\": \"261112221424EvXUFhwFcGEAfZd\"}','SSLCOMMERZ validation endpoint returned HTTP 500','2026-11-12 16:14:25','2026-11-12 16:14:25'),(21,'sslcommerz','payment_validation','failed','payment',51,NULL,1,NULL,'{\"validation_id\": \"261112221511IJDYIqMTzehwEk3\"}','SSLCOMMERZ validation endpoint returned HTTP 500','2026-11-12 16:15:12','2026-11-12 16:15:12'),(22,'sslcommerz','payment_validation','failed','payment',52,NULL,1,NULL,'{\"validation_id\": \"261112221826w8tjxcgW2H2fEBS\"}','SSLCOMMERZ validation endpoint returned HTTP 500','2026-11-12 16:18:27','2026-11-12 16:18:27'),(23,'sslcommerz','payment_validation','failed','payment',53,NULL,1,NULL,'{\"validation_id\": \"261112222458EE7JjaMoWA4Yxc1\"}','SSLCOMMERZ validation endpoint returned HTTP 500','2026-11-12 16:25:00','2026-11-12 16:25:00'),(24,'sslcommerz','payment_validation','failed','payment',53,NULL,1,NULL,'{\"validation_id\": \"261112222520AaEMmUeCQ2kfz4z\"}','SSLCOMMERZ validation endpoint returned HTTP 500','2026-11-12 16:25:21','2026-11-12 16:25:21'),(25,'sslcommerz','payment_confirmation','success','payment',54,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261112222647QIB8cQ5E3q2uYHn\", \"tran_id\": \"SSL261112222632NWBMRFUF\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-12 16:26:48','2026-11-12 16:26:48'),(26,'sslcommerz','payment_confirmation','success','payment',55,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"261112223642MZBuEEuDv4ZQ735\", \"tran_id\": \"SSL261112223613CJCYPXYJ\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-12 16:36:43','2026-11-12 16:36:43'),(27,'sslcommerz','payment_confirmation','success','payment',56,NULL,1,NULL,'{\"reason\": null, \"val_id\": \"2611122237466rRPgi39DMRc6VA\", \"tran_id\": \"SSL261112223715GJI60IQK\", \"order_status\": \"confirmed\", \"payment_status\": \"paid\", \"order_confirmed\": true, \"already_processed\": false, \"manual_review_required\": false}',NULL,'2026-11-12 16:37:48','2026-11-12 16:37:48');
/*!40000 ALTER TABLE `integration_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `integration_settings`
--

DROP TABLE IF EXISTS `integration_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `integration_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `credentials` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `settings` json DEFAULT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `connection_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unknown',
  `last_checked_at` timestamp NULL DEFAULT NULL,
  `last_error` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `integration_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `integration_settings`
--

LOCK TABLES `integration_settings` WRITE;
/*!40000 ALTER TABLE `integration_settings` DISABLE KEYS */;
INSERT INTO `integration_settings` VALUES (3,'sslcommerz','eyJpdiI6InFTdDYrVW1hK1poQk5jV3Y4NzZ6VXc9PSIsInZhbHVlIjoibjk2YWhic3BhMnZhVkErM2RnSCt5L0xaOEpCWUxPdDVETUdRMWtudFZ1U1QvRktqeEh3VnBoY0t1RklEd1Yra1I5d0E2a1FRM1J6MGpRNW9FU1dVWHhicXI2WVV6K3ZqaExFbTBnVVlwckk9IiwibWFjIjoiODM3ZGMwOWY1ODMyNGQyZTBiNWExNDgyNjIwZTY1YTM5NWU3YTMwY2M3ODM0ODE0YTkxMTdhYWZiMjQ0N2NjNiIsInRhZyI6IiJ9','{\"sandbox\": true}',1,'unknown',NULL,NULL,'2026-11-05 01:25:15','2026-11-05 01:26:02');
/*!40000 ALTER TABLE `integration_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventories`
--

DROP TABLE IF EXISTS `inventories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `variant_id` bigint unsigned NOT NULL,
  `on_hand` decimal(15,3) unsigned NOT NULL DEFAULT '0.000',
  `reserved` decimal(15,3) unsigned NOT NULL DEFAULT '0.000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventories_variant_id_unique` (`variant_id`),
  CONSTRAINT `inventories_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventories`
--

LOCK TABLES `inventories` WRITE;
/*!40000 ALTER TABLE `inventories` DISABLE KEYS */;
INSERT INTO `inventories` VALUES (1,1,50.000,49.000,'2026-10-14 15:26:14','2026-11-12 16:37:48'),(2,32,10.000,2.000,'2026-10-19 02:18:15','2026-10-28 16:51:18'),(3,185,3.000,0.000,'2026-10-19 16:28:58','2026-10-19 16:28:58'),(4,4,37.000,37.000,'2026-10-28 16:51:15','2026-11-12 15:47:00');
/*!40000 ALTER TABLE `inventories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_reservations`
--

DROP TABLE IF EXISTS `inventory_reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory_reservations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `variant_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned DEFAULT NULL,
  `quantity` decimal(15,3) NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reserved',
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_reservations_variant_id_foreign` (`variant_id`),
  KEY `inventory_reservations_status_index` (`status`),
  KEY `inventory_reservations_order_id_status_index` (`order_id`,`status`),
  CONSTRAINT `inventory_reservations_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_reservations_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_reservations`
--

LOCK TABLES `inventory_reservations` WRITE;
/*!40000 ALTER TABLE `inventory_reservations` DISABLE KEYS */;
INSERT INTO `inventory_reservations` VALUES (1,1,NULL,2.000,'reserved','2026-10-17 15:46:00','2026-10-17 15:16:25','2026-10-17 15:19:47'),(2,1,NULL,20.000,'reserved','2026-10-17 15:46:00','2026-10-17 15:16:45','2026-10-17 15:16:45'),(3,185,NULL,2.000,'reserved','2026-10-19 17:00:00','2026-10-19 16:31:20','2026-10-19 16:31:20'),(4,4,1,2.000,'reserved',NULL,'2026-10-28 16:51:18','2026-10-28 16:51:18'),(5,32,1,2.000,'reserved',NULL,'2026-10-28 16:51:18','2026-10-28 16:51:18'),(6,4,2,2.000,'reserved',NULL,'2026-10-29 01:12:37','2026-10-29 01:12:37'),(7,4,3,2.000,'reserved',NULL,'2026-10-29 01:15:17','2026-10-29 01:15:17'),(8,4,4,2.000,'released',NULL,'2026-10-29 01:17:06','2026-10-29 01:32:25'),(9,4,5,2.000,'released','2026-10-29 01:32:41','2026-10-29 01:17:41','2026-11-05 01:05:15'),(10,4,6,2.000,'released','2026-10-29 01:39:00','2026-10-29 01:24:00','2026-11-05 01:05:15'),(11,4,7,2.000,'released','2026-10-29 01:40:09','2026-10-29 01:25:09','2026-11-05 01:05:15'),(12,4,8,2.000,'released',NULL,'2026-10-29 02:08:09','2026-10-29 02:08:55'),(13,4,9,10.000,'reserved',NULL,'2026-11-04 03:27:19','2026-11-04 03:27:19'),(14,4,10,10.000,'reserved',NULL,'2026-11-04 03:29:31','2026-11-04 03:29:31'),(15,1,11,30.000,'reserved',NULL,'2026-11-04 03:41:03','2026-11-04 03:41:03'),(16,4,11,1.000,'reserved',NULL,'2026-11-04 03:41:03','2026-11-04 03:41:03'),(17,4,12,1.000,'reserved',NULL,'2026-11-04 09:18:35','2026-11-04 09:18:35'),(18,1,13,3.000,'reserved','2026-11-05 01:25:14','2026-11-05 01:10:14','2026-11-05 01:10:14'),(19,4,14,1.000,'reserved',NULL,'2026-11-05 01:10:53','2026-11-05 01:10:53'),(20,1,15,1.000,'reserved','2026-11-05 01:44:26','2026-11-05 01:29:26','2026-11-05 01:29:26'),(21,1,16,1.000,'reserved','2026-11-05 01:45:22','2026-11-05 01:30:22','2026-11-05 01:30:22'),(22,1,17,1.000,'reserved','2026-11-05 01:46:36','2026-11-05 01:31:36','2026-11-05 01:31:36'),(23,1,18,1.000,'reserved','2026-11-05 01:49:33','2026-11-05 01:34:33','2026-11-05 01:34:33'),(24,1,19,1.000,'fulfilled','2026-11-05 01:51:07','2026-11-05 01:36:07','2026-11-05 01:50:10'),(25,1,20,1.000,'reserved','2026-11-05 01:52:48','2026-11-05 01:37:48','2026-11-05 01:37:48'),(26,1,21,1.000,'fulfilled','2026-11-05 02:05:44','2026-11-05 01:50:44','2026-11-05 01:51:08'),(27,1,22,1.000,'reserved','2026-11-05 02:06:42','2026-11-05 01:51:42','2026-11-05 01:51:42'),(28,1,23,1.000,'fulfilled','2026-11-05 02:07:38','2026-11-05 01:52:38','2026-11-05 01:52:53'),(29,1,24,1.000,'fulfilled','2026-11-05 02:09:21','2026-11-05 01:54:21','2026-11-05 01:54:55'),(30,1,25,1.000,'fulfilled','2026-11-05 02:16:08','2026-11-05 02:01:08','2026-11-05 02:01:24'),(31,1,26,1.000,'fulfilled','2026-11-05 02:57:33','2026-11-05 02:42:33','2026-11-05 02:42:49'),(32,1,27,1.000,'reserved',NULL,'2026-11-05 03:41:12','2026-11-05 03:41:12'),(33,1,28,1.000,'reserved','2026-11-05 03:56:26','2026-11-05 03:41:26','2026-11-05 03:41:26'),(34,1,29,1.000,'reserved','2026-11-05 03:56:36','2026-11-05 03:41:36','2026-11-05 03:41:36'),(35,1,30,1.000,'reserved',NULL,'2026-11-05 03:41:58','2026-11-05 03:41:58'),(36,1,31,1.000,'reserved',NULL,'2026-11-05 03:44:45','2026-11-05 03:44:45'),(37,1,32,1.000,'reserved','2026-11-05 04:00:32','2026-11-05 03:45:32','2026-11-05 03:45:32'),(38,4,33,1.000,'fulfilled','2026-11-11 12:31:40','2026-11-11 12:16:40','2026-11-11 12:17:02'),(39,4,34,1.000,'fulfilled','2026-11-11 12:35:40','2026-11-11 12:20:40','2026-11-11 12:21:04'),(40,4,35,1.000,'reserved','2026-11-11 12:37:35','2026-11-11 12:22:35','2026-11-11 12:22:35'),(41,4,36,1.000,'fulfilled','2026-11-11 12:38:38','2026-11-11 12:23:38','2026-11-11 12:23:58'),(42,4,37,1.000,'reserved','2026-11-11 15:39:57','2026-11-11 15:24:57','2026-11-11 15:24:57'),(43,4,38,1.000,'reserved',NULL,'2026-11-11 16:04:10','2026-11-11 16:04:10'),(44,4,39,1.000,'fulfilled','2026-11-11 16:19:53','2026-11-11 16:04:53','2026-11-11 16:05:36'),(45,4,40,1.000,'reserved','2026-11-12 13:21:51','2026-11-12 13:06:51','2026-11-12 13:06:51'),(46,4,41,1.000,'fulfilled','2026-11-12 15:05:24','2026-11-12 14:50:24','2026-11-12 14:50:39'),(47,4,42,1.000,'fulfilled','2026-11-12 15:10:48','2026-11-12 14:55:48','2026-11-12 14:56:03'),(48,4,43,1.000,'reserved','2026-11-12 15:12:08','2026-11-12 14:57:08','2026-11-12 14:57:08'),(49,4,44,1.000,'fulfilled','2026-11-12 15:35:35','2026-11-12 15:20:35','2026-11-12 15:20:48'),(50,4,45,1.000,'reserved','2026-11-12 15:36:29','2026-11-12 15:21:29','2026-11-12 15:21:29'),(51,4,46,1.000,'reserved','2026-11-12 15:38:15','2026-11-12 15:23:15','2026-11-12 15:23:15'),(52,4,47,1.000,'fulfilled','2026-11-12 16:01:18','2026-11-12 15:46:18','2026-11-12 15:46:40'),(53,4,48,1.000,'reserved','2026-11-12 16:02:00','2026-11-12 15:47:01','2026-11-12 15:47:01'),(54,1,49,1.000,'fulfilled','2026-11-12 16:27:31','2026-11-12 16:12:31','2026-11-12 16:12:49'),(55,1,50,1.000,'reserved','2026-11-12 16:28:02','2026-11-12 16:13:02','2026-11-12 16:13:02'),(56,1,51,1.000,'reserved','2026-11-12 16:29:42','2026-11-12 16:14:42','2026-11-12 16:14:42'),(57,1,52,1.000,'reserved','2026-11-12 16:32:53','2026-11-12 16:17:53','2026-11-12 16:17:53'),(58,1,53,1.000,'reserved','2026-11-12 16:39:25','2026-11-12 16:24:25','2026-11-12 16:24:25'),(59,1,54,1.000,'fulfilled','2026-11-12 16:41:32','2026-11-12 16:26:32','2026-11-12 16:26:48'),(60,1,55,1.000,'fulfilled','2026-11-12 16:51:13','2026-11-12 16:36:13','2026-11-12 16:36:43'),(61,1,56,1.000,'fulfilled','2026-11-12 16:52:15','2026-11-12 16:37:15','2026-11-12 16:37:48');
/*!40000 ALTER TABLE `inventory_reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_09_24_131151_create_banners_table',1),(5,'2026_09_28_164138_create_categories_table',1),(6,'2026_09_28_164142_create_sub_categories_table',1),(7,'2026_09_28_164145_create_brands_table',1),(8,'2026_09_28_165504_add_is_featured_to_categories_table',1),(9,'2026_09_29_154700_create_footers_table',1),(10,'2026_09_29_154729_create_footer_categories_table',1),(11,'2026_09_29_154735_create_footer_subcategories_table',1),(12,'2026_10_01_111036_create_units_table',1),(13,'2026_10_03_160439_create_attributes_table',1),(14,'2026_10_03_160516_create_attribute_values_table',1),(15,'2026_10_05_035000_create_products_table',1),(16,'2026_10_05_035001_create_variants_table',1),(17,'2026_10_05_035002_create_attribute_value_variant_table',1),(18,'2026_10_05_102252_create_suppliers_table',1),(19,'2026_10_05_102253_create_stock_entries_table',1),(20,'2026_10_05_102254_create_stock_entry_items_table',1),(21,'2026_10_05_102302_create_stock_movements_table',1),(22,'2026_10_05_102303_create_inventory_reservations_table',1),(23,'2026_10_05_102304_create_stock_adjustments_table',1),(24,'2026_10_05_102305_create_stock_adjustment_items_table',1),(25,'2026_10_06_003047_add_category_subcategory_brand_to_products_table',1),(26,'2026_10_06_055304_add_images_to_variants_table',1),(27,'2026_10_06_081115_remove_unused_footer_container',1),(28,'2026_10_06_084259_create_settings_table',1),(29,'2026_10_06_093626_create_personal_access_tokens_table',1),(30,'2026_10_06_093647_create_user_profiles_table',1),(31,'2026_10_06_093956_create_user_verifications_table',1),(32,'2026_10_06_125413_create_flash_sales_table',1),(33,'2026_10_06_125451_create_flash_sale_variants_table',1),(34,'2026_10_06_231050_add_stock_entry_id_to_stock_adjustments_table',1),(35,'2026_10_07_004637_add_low_stock_threshold_to_variants_table',1),(36,'2026_10_07_070103_add_unit_id_to_attributes_table',1),(37,'2026_10_07_073206_remove_unit_id_from_attributes_table',1),(38,'2026_10_07_073233_add_unit_id_to_attribute_values_table',1),(39,'2026_10_07_075230_update_attribute_values_unique_constraint',1),(40,'2026_10_07_081902_change_conversion_factor_precision_on_units_table',1),(41,'2026_10_08_084313_create_pending_users_table',1),(42,'2026_10_08_110428_add_is_active_to_users_table',1),(43,'2026_10_08_140359_add_unit_and_quantity_rules_to_variants_table',1),(44,'2026_10_08_140442_change_quantity_to_decimal_in_stock_entry_items_table',1),(45,'2026_10_08_140500_change_quantity_to_decimal_in_stock_movements_table',1),(46,'2026_10_08_140645_change_quantities_to_decimal_in_stock_adjustment_items_table',1),(47,'2026_10_08_140909_create_inventories_table',1),(48,'2026_10_08_141051_change_quantity_to_decimal_in_inventory_reservations_table',1),(49,'2026_10_11_000001_create_permission_tables',1),(50,'2026_10_12_014331_add_created_by_and_updated_by_to_stock_adjustments_table',1),(51,'2026_10_12_021811_add_approved_at_to_stock_adjustments_table',1),(52,'2026_10_17_200014_create_product_reviews_table',2),(53,'2026_10_18_000001_create_coupons_table',3),(54,'2026_10_18_000002_create_coupon_product_table',3),(57,'2026_10_19_072254_create_product_color_galleries_table',4),(58,'2026_10_19_072255_add_product_color_gallery_id_to_variants_table',4),(59,'2026_10_18_223750_create_wishlists_table',5),(64,'2026_10_20_213922_create_delivery_charges_table',6),(65,'2026_10_20_213929_add_delivery_charge_id_to_products_table',6),(67,'2026_10_24_065329_create_carts_table',7),(68,'2026_10_24_065330_create_cart_items_table',8),(69,'2026_10_28_063207_create_orders_table',9),(70,'2026_10_28_063208_create_order_items_table',9),(71,'2026_10_28_063209_create_payments_table',9),(72,'2026_10_28_063210_create_order_status_histories_table',9),(73,'2026_10_28_063211_create_courier_providers_table',9),(74,'2026_10_28_063212_create_courier_shipments_table',9),(75,'2026_10_28_063213_create_fraud_checks_table',9),(76,'2026_10_28_063214_create_automation_settings_table',9),(77,'2026_10_28_063215_create_integration_logs_table',9),(78,'2026_10_28_081522_add_order_id_to_inventory_reservations_table',10),(79,'2026_10_28_081601_add_unique_cart_variant_index_to_cart_items_table',11),(80,'2026_10_28_083701_change_order_items_quantity_to_decimal',12),(81,'2026_10_28_085855_change_cart_and_order_item_quantities_to_decimal',13),(82,'2026_10_28_092608_create_integration_settings_table',14),(83,'2026_10_29_074345_add_delivery_area_to_orders_table',15),(84,'2026_11_05_062351_alter_quantity_on_inventory_reservations_table',16),(85,'2026_11_05_064311_add_manual_review_fields_to_payments_table',17),(86,'2026_11_05_065411_add_manual_review_notes_to_payments_table',18),(87,'2026_11_11_212819_add_checkout_url_to_payments_table',19),(88,'2026_11_12_212121_create_advertisement_popups_table',20);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `variant_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `variant_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sku` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` decimal(12,3) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `line_total` decimal(12,2) NOT NULL,
  `product_snapshot` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  KEY `order_items_variant_id_foreign` (`variant_id`),
  KEY `order_items_order_id_variant_id_index` (`order_id`,`variant_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',2.000,2500.00,0.00,5000.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-10-28 16:51:18','2026-10-28 16:51:18'),(2,1,5,32,'Sundor Kapor','Color: Green, Size: X','Col-Gree-X-0007',2.000,2425.00,0.00,4850.00,'{\"sku\": \"Col-Gree-X-0007\", \"attributes\": [{\"value\": \"Green\", \"attribute\": \"Color\"}, {\"value\": \"X\", \"attribute\": \"Size\"}], \"product_id\": 5, \"unit_price\": 2425, \"variant_id\": 32, \"product_name\": \"Sundor Kapor\", \"variant_name\": \"Color: Green, Size: X\"}','2026-10-28 16:51:18','2026-10-28 16:51:18'),(3,2,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',2.000,2500.00,0.00,5000.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-10-29 01:12:37','2026-10-29 01:12:37'),(4,3,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',2.000,2500.00,0.00,5000.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-10-29 01:15:17','2026-10-29 01:15:17'),(5,4,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',2.000,2500.00,0.00,5000.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-10-29 01:17:06','2026-10-29 01:17:06'),(6,5,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',2.000,2500.00,0.00,5000.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-10-29 01:17:41','2026-10-29 01:17:41'),(7,6,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',2.000,2500.00,0.00,5000.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-10-29 01:24:00','2026-10-29 01:24:00'),(8,7,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',2.000,2500.00,0.00,5000.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-10-29 01:25:09','2026-10-29 01:25:09'),(9,8,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',2.000,2500.00,0.00,5000.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-10-29 02:08:09','2026-10-29 02:08:09'),(10,9,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',10.000,2500.00,0.00,25000.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-04 03:27:19','2026-11-04 03:27:19'),(11,10,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',10.000,2500.00,0.00,25000.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-04 03:29:31','2026-11-04 03:29:31'),(12,11,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',30.000,388.00,0.00,11640.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-04 03:41:03','2026-11-04 03:41:03'),(13,11,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-04 03:41:03','2026-11-04 03:41:03'),(14,12,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-04 09:18:35','2026-11-04 09:18:35'),(15,13,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',3.000,388.00,0.00,1164.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 01:10:14','2026-11-05 01:10:14'),(16,14,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-05 01:10:53','2026-11-05 01:10:53'),(17,15,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 01:29:26','2026-11-05 01:29:26'),(18,16,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 01:30:22','2026-11-05 01:30:22'),(19,17,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 01:31:36','2026-11-05 01:31:36'),(20,18,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 01:34:33','2026-11-05 01:34:33'),(21,19,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 01:36:07','2026-11-05 01:36:07'),(22,20,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 01:37:48','2026-11-05 01:37:48'),(23,21,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 01:50:44','2026-11-05 01:50:44'),(24,22,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 01:51:42','2026-11-05 01:51:42'),(25,23,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 01:52:38','2026-11-05 01:52:38'),(26,24,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 01:54:21','2026-11-05 01:54:21'),(27,25,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 02:01:08','2026-11-05 02:01:08'),(28,26,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 02:42:33','2026-11-05 02:42:33'),(29,27,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 03:41:12','2026-11-05 03:41:12'),(30,28,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 03:41:26','2026-11-05 03:41:26'),(31,29,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 03:41:36','2026-11-05 03:41:36'),(32,30,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 03:41:58','2026-11-05 03:41:58'),(33,31,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 03:44:45','2026-11-05 03:44:45'),(34,32,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-05 03:45:32','2026-11-05 03:45:32'),(35,33,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-11 12:16:40','2026-11-11 12:16:40'),(36,34,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-11 12:20:40','2026-11-11 12:20:40'),(37,35,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-11 12:22:35','2026-11-11 12:22:35'),(38,36,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-11 12:23:38','2026-11-11 12:23:38'),(39,37,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-11 15:24:57','2026-11-11 15:24:57'),(40,38,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-11 16:04:10','2026-11-11 16:04:10'),(41,39,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-11 16:04:53','2026-11-11 16:04:53'),(42,40,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-12 13:06:51','2026-11-12 13:06:51'),(43,41,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-12 14:50:24','2026-11-12 14:50:24'),(44,42,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-12 14:55:48','2026-11-12 14:55:48'),(45,43,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-12 14:57:08','2026-11-12 14:57:08'),(46,44,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-12 15:20:35','2026-11-12 15:20:35'),(47,45,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-12 15:21:29','2026-11-12 15:21:29'),(48,46,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-12 15:23:15','2026-11-12 15:23:15'),(49,47,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-12 15:46:18','2026-11-12 15:46:18'),(50,48,3,4,'Macbook Air M1','Ram: 8','Fru-Zes-Red-2853',1.000,2500.00,0.00,2500.00,'{\"sku\": \"Fru-Zes-Red-2853\", \"attributes\": [{\"value\": \"8\", \"attribute\": \"Ram\"}], \"product_id\": 3, \"unit_price\": 2500, \"variant_id\": 4, \"product_name\": \"Macbook Air M1\", \"variant_name\": \"Ram: 8\"}','2026-11-12 15:47:00','2026-11-12 15:47:00'),(51,49,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-12 16:12:31','2026-11-12 16:12:31'),(52,50,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-12 16:13:02','2026-11-12 16:13:02'),(53,51,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-12 16:14:42','2026-11-12 16:14:42'),(54,52,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-12 16:17:53','2026-11-12 16:17:53'),(55,53,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-12 16:24:25','2026-11-12 16:24:25'),(56,54,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-12 16:26:32','2026-11-12 16:26:32'),(57,55,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-12 16:36:13','2026-11-12 16:36:13'),(58,56,1,1,'Zespri Food','Color: Red','Fru-Zes-Red-6793',1.000,388.00,0.00,388.00,'{\"sku\": \"Fru-Zes-Red-6793\", \"attributes\": [{\"value\": \"Red\", \"attribute\": \"Color\"}], \"product_id\": 1, \"unit_price\": 388, \"variant_id\": 1, \"product_name\": \"Zespri Food\", \"variant_name\": \"Color: Red\"}','2026-11-12 16:37:15','2026-11-12 16:37:15');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_histories`
--

DROP TABLE IF EXISTS `order_status_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_status_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `old_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `new_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `changed_by` bigint unsigned DEFAULT NULL,
  `source` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'system',
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_status_histories_changed_by_foreign` (`changed_by`),
  KEY `order_status_histories_order_id_created_at_index` (`order_id`,`created_at`),
  CONSTRAINT `order_status_histories_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_status_histories_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_histories`
--

LOCK TABLES `order_status_histories` WRITE;
/*!40000 ALTER TABLE `order_status_histories` DISABLE KEYS */;
INSERT INTO `order_status_histories` VALUES (1,1,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-10-28 16:51:18','2026-10-28 16:51:18'),(2,2,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-10-29 01:12:37','2026-10-29 01:12:37'),(3,3,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-10-29 01:15:17','2026-10-29 01:15:17'),(4,4,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-10-29 01:17:06','2026-10-29 01:17:06'),(5,5,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-10-29 01:17:41','2026-10-29 01:17:41'),(6,6,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-10-29 01:24:00','2026-10-29 01:24:00'),(7,7,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-10-29 01:25:09','2026-10-29 01:25:09'),(8,4,'pending','cancelled',1,'customer','Customer cancelled the order within the allowed cancellation window.','2026-10-29 01:32:25','2026-10-29 01:32:25'),(9,8,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-10-29 02:08:09','2026-10-29 02:08:09'),(10,8,'pending','cancelled',1,'customer','Customer cancelled the order within the allowed cancellation window.','2026-10-29 02:08:55','2026-10-29 02:08:55'),(11,9,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-11-04 03:27:19','2026-11-04 03:27:19'),(12,10,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-11-04 03:29:31','2026-11-04 03:29:31'),(13,11,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-11-04 03:41:03','2026-11-04 03:41:03'),(14,12,'pending','pending',1,'checkout','Order placed and stock reserved.','2026-11-04 09:18:35','2026-11-04 09:18:35'),(15,5,'pending','cancelled',NULL,'reservation_expiry','Online payment reservation expired.','2026-11-05 01:05:15','2026-11-05 01:05:15'),(16,6,'pending','cancelled',NULL,'reservation_expiry','Online payment reservation expired.','2026-11-05 01:05:15','2026-11-05 01:05:15'),(17,7,'pending','cancelled',NULL,'reservation_expiry','Online payment reservation expired.','2026-11-05 01:05:15','2026-11-05 01:05:15'),(18,13,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:10:14','2026-11-05 01:10:14'),(19,14,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:10:53','2026-11-05 01:10:53'),(20,15,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:29:26','2026-11-05 01:29:26'),(21,16,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:30:22','2026-11-05 01:30:22'),(22,17,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:31:36','2026-11-05 01:31:36'),(23,18,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:34:33','2026-11-05 01:34:33'),(24,19,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:36:07','2026-11-05 01:36:07'),(25,20,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:37:48','2026-11-05 01:37:48'),(26,19,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-05 01:50:10','2026-11-05 01:50:10'),(27,21,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:50:44','2026-11-05 01:50:44'),(28,21,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-05 01:51:08','2026-11-05 01:51:08'),(29,22,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:51:42','2026-11-05 01:51:42'),(30,23,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:52:38','2026-11-05 01:52:38'),(31,23,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-05 01:52:53','2026-11-05 01:52:53'),(32,24,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 01:54:21','2026-11-05 01:54:21'),(33,24,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-05 01:54:55','2026-11-05 01:54:55'),(34,25,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 02:01:08','2026-11-05 02:01:08'),(35,25,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-05 02:01:24','2026-11-05 02:01:24'),(36,26,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 02:42:33','2026-11-05 02:42:33'),(37,26,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-05 02:42:49','2026-11-05 02:42:49'),(38,27,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 03:41:12','2026-11-05 03:41:12'),(39,28,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 03:41:26','2026-11-05 03:41:26'),(40,29,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 03:41:36','2026-11-05 03:41:36'),(41,30,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 03:41:58','2026-11-05 03:41:58'),(42,31,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 03:44:45','2026-11-05 03:44:45'),(43,32,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-05 03:45:32','2026-11-05 03:45:32'),(44,33,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-11 12:16:40','2026-11-11 12:16:40'),(45,33,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-11 12:17:02','2026-11-11 12:17:02'),(46,34,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-11 12:20:40','2026-11-11 12:20:40'),(47,34,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-11 12:21:04','2026-11-11 12:21:04'),(48,35,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-11 12:22:35','2026-11-11 12:22:35'),(49,36,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-11 12:23:38','2026-11-11 12:23:38'),(50,36,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-11 12:23:58','2026-11-11 12:23:58'),(51,37,'pending','confirmed',NULL,'payment','Order automatically confirmed after successful SSLCOMMERZ payment verification.','2026-11-11 15:24:58','2026-11-11 15:24:58'),(52,38,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-11 16:04:10','2026-11-11 16:04:10'),(53,39,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-11 16:04:53','2026-11-11 16:04:53'),(54,39,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-11 16:05:36','2026-11-11 16:05:36'),(55,40,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 13:06:51','2026-11-12 13:06:51'),(56,41,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 14:50:24','2026-11-12 14:50:24'),(57,41,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-12 14:50:39','2026-11-12 14:50:39'),(58,42,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 14:55:48','2026-11-12 14:55:48'),(59,42,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-12 14:56:03','2026-11-12 14:56:03'),(60,43,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 14:57:08','2026-11-12 14:57:08'),(61,44,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 15:20:35','2026-11-12 15:20:35'),(62,44,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-12 15:20:48','2026-11-12 15:20:48'),(63,45,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 15:21:29','2026-11-12 15:21:29'),(64,46,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 15:23:15','2026-11-12 15:23:15'),(65,47,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 15:46:18','2026-11-12 15:46:18'),(66,47,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-12 15:46:40','2026-11-12 15:46:40'),(67,48,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 15:47:01','2026-11-12 15:47:01'),(68,49,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 16:12:32','2026-11-12 16:12:32'),(69,49,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-12 16:12:49','2026-11-12 16:12:49'),(70,50,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 16:13:02','2026-11-12 16:13:02'),(71,51,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 16:14:42','2026-11-12 16:14:42'),(72,52,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 16:17:53','2026-11-12 16:17:53'),(73,53,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 16:24:25','2026-11-12 16:24:25'),(74,54,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 16:26:32','2026-11-12 16:26:32'),(75,54,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-12 16:26:48','2026-11-12 16:26:48'),(76,55,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 16:36:13','2026-11-12 16:36:13'),(77,55,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-12 16:36:43','2026-11-12 16:36:43'),(78,56,'pending','pending',NULL,'system','Order created and awaiting payment verification.','2026-11-12 16:37:15','2026-11-12 16:37:15'),(79,56,'pending','confirmed',NULL,'sslcommerz','Order automatically confirmed after successful SSLCOMMERZ payment validation.','2026-11-12 16:37:48','2026-11-12 16:37:48');
/*!40000 ALTER TABLE `order_status_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `customer_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_address` json NOT NULL,
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `subtotal` decimal(12,2) NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `shipping_charge` decimal(12,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(12,2) NOT NULL,
  `currency` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BDT',
  `customer_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `admin_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `delivery_area` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_status_created_at_index` (`status`,`created_at`),
  KEY `orders_payment_status_created_at_index` (`payment_status`,`created_at`),
  KEY `orders_customer_phone_index` (`customer_phone`),
  KEY `orders_status_index` (`status`),
  KEY `orders_payment_status_index` (`payment_status`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'ORD-20261028-DZBEYHNMXL',1,'Test Customer','01712345678','customer@example.com','{\"city\": \"Dhaka\", \"address\": \"House 10, Road 5\"}','pending','cod','unpaid',9850.00,0.00,0.00,0.00,9850.00,'BDT','Cash on delivery.',NULL,NULL,NULL,NULL,'2026-10-28 16:51:18','2026-10-28 16:51:18',NULL),(2,'ORD-20261029-10FIUMY2P3',1,'Test Customer','01712345678','customer@example.com','{\"city\": \"Dhaka\", \"address\": \"House 10, Road 5\"}','pending','cod','unpaid',5000.00,0.00,0.00,0.00,5000.00,'BDT','Cash on delivery.',NULL,NULL,NULL,NULL,'2026-10-29 01:12:37','2026-10-29 01:12:37',NULL),(3,'ORD-20261029-HUWT6GFCZO',1,'Test Customer','01712345678','customer@example.com','{\"city\": \"Dhaka\", \"address\": \"House 10, Road 5\"}','pending','cod','unpaid',5000.00,0.00,0.00,0.00,5000.00,'BDT','Cash on delivery.',NULL,NULL,NULL,NULL,'2026-10-29 01:15:17','2026-10-29 01:15:17',NULL),(4,'ORD-20261029-RT2UINI68L',1,'Test Customer','01712345678','customer@example.com','{\"city\": \"Dhaka\", \"address\": \"House 10, Road 5\"}','cancelled','cod','unpaid',5000.00,0.00,0.00,0.00,5000.00,'BDT','Cash on delivery.',NULL,NULL,'2026-10-29 01:32:25',NULL,'2026-10-29 01:17:06','2026-10-29 01:32:25',NULL),(5,'ORD-20261029-OKOXURMUKR',1,'Test Customer','01712345678','customer@example.com','{\"city\": \"Dhaka\", \"address\": \"House 10, Road 5\"}','cancelled','sslcommerz','cancelled',5000.00,0.00,0.00,0.00,5000.00,'BDT','Please call before delivery.',NULL,NULL,'2026-11-05 01:05:15',NULL,'2026-10-29 01:17:41','2026-11-05 01:05:15',NULL),(6,'ORD-20261029-NXTDWXM0DO',1,'Test Customer','01712345678','customer@example.com','{\"city\": \"Dhaka\", \"address\": \"House 10, Road 5\"}','cancelled','sslcommerz','cancelled',5000.00,0.00,0.00,0.00,5000.00,'BDT','Please call before delivery.',NULL,NULL,'2026-11-05 01:05:15',NULL,'2026-10-29 01:24:00','2026-11-05 01:05:15',NULL),(7,'ORD-20261029-03YMW0J1GN',1,'Test Customer','01712345678','customer@example.com','{\"city\": \"Dhaka\", \"address\": \"House 10, Road 5\"}','cancelled','sslcommerz','cancelled',5000.00,0.00,0.00,0.00,5000.00,'BDT','Please call before delivery.',NULL,NULL,'2026-11-05 01:05:15',NULL,'2026-10-29 01:25:09','2026-11-05 01:05:15',NULL),(8,'ORD-20261029-NDFT2LF7SI',1,'Test Customer','01712345678','customer@example.com','{\"city\": \"Dhaka\", \"address\": \"House 10, Road 5\", \"district\": \"Dhaka\"}','cancelled','cod','unpaid',5000.00,0.00,80.00,0.00,5080.00,'BDT','Please call before delivery.',NULL,NULL,'2026-10-29 02:08:55',NULL,'2026-10-29 02:08:09','2026-10-29 02:08:55','inside_dhaka'),(9,'ORD-20261104-Y9HAYGZRJ0',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','cod','unpaid',25000.00,0.00,80.00,0.00,25080.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-04 03:27:19','2026-11-04 03:27:19','inside_dhaka'),(10,'ORD-20261104-E7GEZ8PFFT',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','cod','unpaid',25000.00,0.00,80.00,0.00,25080.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-04 03:29:31','2026-11-04 03:29:31','inside_dhaka'),(11,'ORD-20261104-F3GC3FPY88',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','cod','unpaid',14140.00,0.00,80.00,0.00,14220.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-04 03:41:03','2026-11-04 03:41:03','inside_dhaka'),(12,'ORD-20261104-MEPSMPFXI6',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','cod','unpaid',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-04 09:18:35','2026-11-04 09:18:35','inside_dhaka'),(13,'ORD-20261105-UJVKG52VLY',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',1164.00,0.00,0.00,0.00,1164.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 01:10:14','2026-11-05 01:10:14','inside_dhaka'),(14,'ORD-20261105-X4P3KKTSP8',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','cod','unpaid',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 01:10:53','2026-11-05 01:10:53','inside_dhaka'),(15,'ORD-20261105-ZNAHFBUM3C',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 01:29:26','2026-11-05 01:29:26','inside_dhaka'),(16,'ORD-20261105-ZHMPZHQCOT',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 01:30:22','2026-11-05 01:30:22','inside_dhaka'),(17,'ORD-20261105-3KJ7U7VOL0',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 01:31:36','2026-11-05 01:31:36','inside_dhaka'),(18,'ORD-20261105-0LZELAYKTP',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 01:34:33','2026-11-05 01:34:33','inside_dhaka'),(19,'ORD-20261105-FS91IIAE9V',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,'2026-11-05 01:50:10',NULL,NULL,'2026-11-05 01:36:07','2026-11-05 01:50:10','inside_dhaka'),(20,'ORD-20261105-CHV1XVWRSF',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 01:37:48','2026-11-05 01:37:48','inside_dhaka'),(21,'ORD-20261105-MTPAGNVETY',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,'2026-11-05 01:51:08',NULL,NULL,'2026-11-05 01:50:44','2026-11-05 01:51:08','inside_dhaka'),(22,'ORD-20261105-GNLFYUSB5E',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 01:51:42','2026-11-05 01:51:42','inside_dhaka'),(23,'ORD-20261105-3HQUUFKTW0',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,'2026-11-05 01:52:53',NULL,NULL,'2026-11-05 01:52:38','2026-11-05 01:52:53','inside_dhaka'),(24,'ORD-20261105-AIJK7VHWU7',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,'2026-11-05 01:54:55',NULL,NULL,'2026-11-05 01:54:21','2026-11-05 01:54:55','inside_dhaka'),(25,'ORD-20261105-RZJXGS6XPA',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,'2026-11-05 02:01:24',NULL,NULL,'2026-11-05 02:01:08','2026-11-05 02:01:24','inside_dhaka'),(26,'ORD-20261105-167RFZ9KBS',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,'2026-11-05 02:42:49',NULL,NULL,'2026-11-05 02:42:33','2026-11-05 02:42:49','inside_dhaka'),(27,'ORD-20261105-5GROVZAE8P',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','cod','unpaid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 03:41:12','2026-11-05 03:41:12','inside_dhaka'),(28,'ORD-20261105-R6JRLYS478',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 03:41:26','2026-11-05 03:41:26','inside_dhaka'),(29,'ORD-20261105-OECHVFCA0Q',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 03:41:36','2026-11-05 03:41:36','inside_dhaka'),(30,'ORD-20261105-UCU2GGQUZQ',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','cod','unpaid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 03:41:58','2026-11-05 03:41:58','inside_dhaka'),(31,'ORD-20261105-YSTGW9Y7AN',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','cod','unpaid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 03:44:45','2026-11-05 03:44:45','inside_dhaka'),(32,'ORD-20261105-L0QJJIGEH3',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-05 03:45:32','2026-11-05 03:45:32','inside_dhaka'),(33,'ORD-20261111-H6SV6XOUPL',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,'2026-11-11 12:17:02',NULL,NULL,'2026-11-11 12:16:40','2026-11-11 12:17:02','inside_dhaka'),(34,'ORD-20261111-EVZJVUAHFD',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,'2026-11-11 12:21:04',NULL,NULL,'2026-11-11 12:20:40','2026-11-11 12:21:04','inside_dhaka'),(35,'ORD-20261111-YTBZND9D1L',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-11 12:22:35','2026-11-11 12:22:35','inside_dhaka'),(36,'ORD-20261111-G8TAOD1PWV',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,'2026-11-11 12:23:58',NULL,NULL,'2026-11-11 12:23:38','2026-11-11 12:23:58','inside_dhaka'),(37,'ORD-20261111-KENSTPEETO',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-11 15:24:57','2026-11-11 15:24:57','inside_dhaka'),(38,'ORD-20261111-UPE5PBYR4V',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','cod','unpaid',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-11 16:04:10','2026-11-11 16:04:10','inside_dhaka'),(39,'ORD-20261111-VE70DVU8XT',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,'2026-11-11 16:05:36',NULL,NULL,'2026-11-11 16:04:53','2026-11-11 16:05:36','inside_dhaka'),(40,'ORD-20261112-KMRID7MNPF',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','shipped','sslcommerz','partially_refunded',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.','eaerfaefafsef',NULL,NULL,NULL,'2026-11-12 13:06:51','2026-11-12 13:18:47','inside_dhaka'),(41,'ORD-20261112-MLFLL9OGVX',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,'2026-11-12 14:50:39',NULL,NULL,'2026-11-12 14:50:24','2026-11-12 14:50:39','inside_dhaka'),(42,'ORD-20261112-4DJMTUAGPA',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,'2026-11-12 14:56:03',NULL,NULL,'2026-11-12 14:55:48','2026-11-12 14:56:03','inside_dhaka'),(43,'ORD-20261112-BLUV6TUOHW',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-12 14:57:08','2026-11-12 14:57:08','inside_dhaka'),(44,'ORD-20261112-9RE0CECVD1',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,'2026-11-12 15:20:48',NULL,NULL,'2026-11-12 15:20:35','2026-11-12 15:20:48','inside_dhaka'),(45,'ORD-20261112-657QBCQ486',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-12 15:21:29','2026-11-12 15:21:29','inside_dhaka'),(46,'ORD-20261112-02SMCL5UBO',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-12 15:23:15','2026-11-12 15:23:15','inside_dhaka'),(47,'ORD-20261112-XHQFKUFD6D',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,'2026-11-12 15:46:40',NULL,NULL,'2026-11-12 15:46:18','2026-11-12 15:46:40','inside_dhaka'),(48,'ORD-20261112-AYTZDZDIHP',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',2500.00,0.00,80.00,0.00,2580.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-12 15:47:00','2026-11-12 15:47:00','inside_dhaka'),(49,'ORD-20261112-JDCXOG4G38',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,'2026-11-12 16:12:49',NULL,NULL,'2026-11-12 16:12:31','2026-11-12 16:12:49','inside_dhaka'),(50,'ORD-20261112-WROXAFM9AF',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-12 16:13:02','2026-11-12 16:13:02','inside_dhaka'),(51,'ORD-20261112-MKCBKVO0W8',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-12 16:14:42','2026-11-12 16:14:42','inside_dhaka'),(52,'ORD-20261112-DJCNQ0AK6K',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-12 16:17:53','2026-11-12 16:17:53','inside_dhaka'),(53,'ORD-20261112-RGVBN5ROAX',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','pending','sslcommerz','pending',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,NULL,NULL,NULL,'2026-11-12 16:24:25','2026-11-12 16:24:25','inside_dhaka'),(54,'ORD-20261112-QEMBUZQYGA',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,'2026-11-12 16:26:48',NULL,NULL,'2026-11-12 16:26:32','2026-11-12 16:26:48','inside_dhaka'),(55,'ORD-20261112-PCTL1WZZZJ',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,'2026-11-12 16:36:43',NULL,NULL,'2026-11-12 16:36:13','2026-11-12 16:36:43','inside_dhaka'),(56,'ORD-20261112-Q1IG960ZEG',1,'Eshrak','01700000000','eshrak@example.com','{\"city\": \"Dhaka\", \"address\": \"Mohammadpur\", \"district\": \"Dhaka\"}','confirmed','sslcommerz','paid',388.00,0.00,0.00,0.00,388.00,'BDT','Please handle carefully.',NULL,'2026-11-12 16:37:48',NULL,NULL,'2026-11-12 16:37:15','2026-11-12 16:37:48','inside_dhaka');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `payment_method` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `manual_review_required` tinyint(1) NOT NULL DEFAULT '0',
  `manual_review_reason` text COLLATE utf8mb4_unicode_ci,
  `manual_review_notes` text COLLATE utf8mb4_unicode_ci,
  `manual_reviewed_at` timestamp NULL DEFAULT NULL,
  `manual_reviewed_by` bigint unsigned DEFAULT NULL,
  `gateway` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_session_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_validation_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BDT',
  `gateway_response` json DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `failed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `checkout_url` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_transaction_id_unique` (`transaction_id`),
  KEY `payments_order_id_status_index` (`order_id`,`status`),
  KEY `payments_status_index` (`status`),
  KEY `payments_gateway_session_id_index` (`gateway_session_id`),
  KEY `payments_manual_reviewed_by_foreign` (`manual_reviewed_by`),
  KEY `payments_manual_review_status_index` (`manual_review_required`,`status`),
  CONSTRAINT `payments_manual_reviewed_by_foreign` FOREIGN KEY (`manual_reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,9850.00,'BDT',NULL,NULL,NULL,'2026-10-28 16:51:18','2026-10-28 16:51:18',NULL),(2,2,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,5000.00,'BDT',NULL,NULL,NULL,'2026-10-29 01:12:37','2026-10-29 01:12:37',NULL),(3,3,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,5000.00,'BDT',NULL,NULL,NULL,'2026-10-29 01:15:17','2026-10-29 01:15:17',NULL),(4,4,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,5000.00,'BDT',NULL,NULL,NULL,'2026-10-29 01:17:06','2026-10-29 01:17:06',NULL),(5,5,'sslcommerz','cancelled',0,NULL,NULL,NULL,NULL,'sslcommerz',NULL,NULL,NULL,5000.00,'BDT',NULL,NULL,NULL,'2026-10-29 01:17:41','2026-11-05 01:05:15',NULL),(6,6,'sslcommerz','cancelled',0,NULL,NULL,NULL,NULL,'sslcommerz',NULL,NULL,NULL,5000.00,'BDT',NULL,NULL,NULL,'2026-10-29 01:24:00','2026-11-05 01:05:15',NULL),(7,7,'sslcommerz','cancelled',0,NULL,NULL,NULL,NULL,'sslcommerz',NULL,NULL,NULL,5000.00,'BDT',NULL,NULL,NULL,'2026-10-29 01:25:09','2026-11-05 01:05:15',NULL),(8,8,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,5080.00,'BDT',NULL,NULL,NULL,'2026-10-29 02:08:09','2026-10-29 02:08:09',NULL),(9,9,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,25080.00,'BDT',NULL,NULL,NULL,'2026-11-04 03:27:19','2026-11-04 03:27:19',NULL),(10,10,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,25080.00,'BDT',NULL,NULL,NULL,'2026-11-04 03:29:31','2026-11-04 03:29:31',NULL),(11,11,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,14220.00,'BDT',NULL,NULL,NULL,'2026-11-04 03:41:03','2026-11-04 03:41:03',NULL),(12,12,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,2580.00,'BDT',NULL,NULL,NULL,'2026-11-04 09:18:35','2026-11-04 09:18:35',NULL),(13,13,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz',NULL,NULL,NULL,1164.00,'BDT',NULL,NULL,NULL,'2026-11-05 01:10:14','2026-11-05 01:10:14',NULL),(14,14,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,2580.00,'BDT',NULL,NULL,NULL,'2026-11-05 01:10:53','2026-11-05 01:10:53',NULL),(15,15,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz',NULL,NULL,NULL,388.00,'BDT',NULL,NULL,NULL,'2026-11-05 01:29:26','2026-11-05 01:29:26',NULL),(16,16,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz',NULL,NULL,NULL,388.00,'BDT',NULL,NULL,NULL,'2026-11-05 01:30:22','2026-11-05 01:30:22',NULL),(17,17,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz',NULL,NULL,NULL,388.00,'BDT',NULL,NULL,NULL,'2026-11-05 01:31:36','2026-11-05 01:31:36',NULL),(18,18,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz',NULL,NULL,NULL,388.00,'BDT',NULL,NULL,NULL,'2026-11-05 01:34:33','2026-11-05 01:34:33',NULL),(19,19,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261105073607I5SEQSIN','5C14D900FDD0E79C65160B194B0FA36F','26110573623IkBYZej0FW2XEKP',388.00,'BDT','{\"amount\": \"388.00\", \"status\": \"VALID\", \"val_id\": \"26110573623IkBYZej0FW2XEKP\", \"tran_id\": \"SSL261105073607I5SEQSIN\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-05 01:50:10',NULL,'2026-11-05 01:36:07','2026-11-05 01:50:10',NULL),(20,20,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261105073748UFYJOGGO','1ED8465F56C35FC3CF6ACBF2D3F988D9',NULL,388.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"1ED8465F56C35FC3CF6ACBF2D3F988D9\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcde1ed8465f56c35fc3cf6acbf2d3f988d9\"}',NULL,NULL,'2026-11-05 01:37:48','2026-11-05 01:37:49',NULL),(21,21,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261105075044HAAZBUBC','B9A61661B5A12DBA905DCA5C7FDC2A55','26110575102IrJwA4InJrgExHJ',388.00,'BDT','{\"amount\": \"388.00\", \"status\": \"VALID\", \"val_id\": \"26110575102IrJwA4InJrgExHJ\", \"tran_id\": \"SSL261105075044HAAZBUBC\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-05 01:51:08',NULL,'2026-11-05 01:50:44','2026-11-05 01:51:08',NULL),(22,22,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261105075142PRMOZZEF','833A71AABFA5357C65ECF5E91B03B878',NULL,388.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"833A71AABFA5357C65ECF5E91B03B878\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcde833a71aabfa5357c65ecf5e91b03b878\"}',NULL,NULL,'2026-11-05 01:51:42','2026-11-05 01:51:42',NULL),(23,23,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261105075238LHEHXELO','89540646D25C00B52BC6E1059996AEBD','26110575247MOt3Y0ixqwyEhFl',388.00,'BDT','{\"amount\": \"388.00\", \"status\": \"VALID\", \"val_id\": \"26110575247MOt3Y0ixqwyEhFl\", \"tran_id\": \"SSL261105075238LHEHXELO\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-05 01:52:53',NULL,'2026-11-05 01:52:38','2026-11-05 01:52:53',NULL),(24,24,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261105075421ZZSU8ZOA','E9F14490A2D10A305A5CFAE773452D60','261105754282rWvV4cUhzuoi3O',388.00,'BDT','{\"amount\": \"388.00\", \"status\": \"VALID\", \"val_id\": \"261105754282rWvV4cUhzuoi3O\", \"tran_id\": \"SSL261105075421ZZSU8ZOA\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-05 01:54:55',NULL,'2026-11-05 01:54:21','2026-11-05 01:54:55',NULL),(25,25,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261105080108JXOZRN31','DD09108EF8DE969E9AD887EA23667F09','26110580117ET8qTzmmFu2eP3j',388.00,'BDT','{\"amount\": \"388.00\", \"status\": \"VALID\", \"val_id\": \"26110580117ET8qTzmmFu2eP3j\", \"tran_id\": \"SSL261105080108JXOZRN31\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-05 02:01:24',NULL,'2026-11-05 02:01:08','2026-11-05 02:01:24',NULL),(26,26,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261105084233VXA3VU9E','62116365CFDBD1E9B41651F6B67A10A4','26110584243sww8bbkHib2YMTY',388.00,'BDT','{\"amount\": \"388.00\", \"status\": \"VALID\", \"val_id\": \"26110584243sww8bbkHib2YMTY\", \"tran_id\": \"SSL261105084233VXA3VU9E\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-05 02:42:49',NULL,'2026-11-05 02:42:33','2026-11-05 02:42:49',NULL),(27,27,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,388.00,'BDT',NULL,NULL,NULL,'2026-11-05 03:41:12','2026-11-05 03:41:12',NULL),(28,28,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261105094126AB0KHVLZ','A61AF9BCBF11B05BCEDA4D69C0EFBCC6',NULL,388.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"A61AF9BCBF11B05BCEDA4D69C0EFBCC6\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcdea61af9bcbf11b05bceda4d69c0efbcc6\"}',NULL,NULL,'2026-11-05 03:41:26','2026-11-05 03:41:27',NULL),(29,29,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261105094136BQX3EW3L','3E91F104072A1348EEB7BC5E4B38468D',NULL,388.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"3E91F104072A1348EEB7BC5E4B38468D\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcde3e91f104072a1348eeb7bc5e4b38468d\"}',NULL,NULL,'2026-11-05 03:41:36','2026-11-05 03:41:37',NULL),(30,30,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,388.00,'BDT',NULL,NULL,NULL,'2026-11-05 03:41:58','2026-11-05 03:41:58',NULL),(31,31,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,388.00,'BDT',NULL,NULL,NULL,'2026-11-05 03:44:45','2026-11-05 03:44:45',NULL),(32,32,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL2611050945328GEKBWAA','0A23EF697B75631A8D8B927929551A50',NULL,388.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"0A23EF697B75631A8D8B927929551A50\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcde0a23ef697b75631a8d8b927929551a50\"}',NULL,NULL,'2026-11-05 03:45:32','2026-11-05 03:45:33',NULL),(33,33,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261111181640GMYAVXIZ','E105E5A330F84C85E229A12B6575655E','261111181659QktPtWloyXFIL4n',2580.00,'BDT','{\"amount\": \"2580.00\", \"status\": \"VALID\", \"val_id\": \"261111181659QktPtWloyXFIL4n\", \"tran_id\": \"SSL261111181640GMYAVXIZ\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-11 12:17:02',NULL,'2026-11-11 12:16:40','2026-11-11 12:17:02',NULL),(34,34,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261111182040ZDYW42RD','D266B3B7D2AE17B1E3875B8E68211906','261111182059gUHLn7UVTHcoRvy',2580.00,'BDT','{\"amount\": \"2580.00\", \"status\": \"VALID\", \"val_id\": \"261111182059gUHLn7UVTHcoRvy\", \"tran_id\": \"SSL261111182040ZDYW42RD\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-11 12:21:04',NULL,'2026-11-11 12:20:40','2026-11-11 12:21:04',NULL),(35,35,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261111182235YJYTUONL','C2CADF65765FF65A96290878F60408A1',NULL,2580.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"C2CADF65765FF65A96290878F60408A1\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcdec2cadf65765ff65a96290878f60408a1\"}',NULL,NULL,'2026-11-11 12:22:35','2026-11-11 12:22:36',NULL),(36,36,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261111182338PMTUNHU9','187D935716B13F1365D0260E1A377122','261111182354cJE422VTYP7YlMT',2580.00,'BDT','{\"amount\": \"2580.00\", \"status\": \"VALID\", \"val_id\": \"261111182354cJE422VTYP7YlMT\", \"tran_id\": \"SSL261111182338PMTUNHU9\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-11 12:23:58',NULL,'2026-11-11 12:23:38','2026-11-11 12:23:58',NULL),(37,37,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261111212458CBXNNUEL','F1FC567C83C7A7B0AE8EBA05CC4776BA',NULL,2580.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"F1FC567C83C7A7B0AE8EBA05CC4776BA\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcdef1fc567c83c7a7b0ae8eba05cc4776ba\"}',NULL,NULL,'2026-11-11 15:24:57','2026-11-11 16:02:23','https://sandbox.sslcommerz.com/EasyCheckOut/testcdef1fc567c83c7a7b0ae8eba05cc4776ba'),(38,38,'cod','unpaid',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,2580.00,'BDT',NULL,NULL,NULL,'2026-11-11 16:04:10','2026-11-11 16:04:10',NULL),(39,39,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261111220454C7IPMTL7','F174B67162C7F39023A8A1FDE1256CF2','261111220531cqTB9MoidXMkVKv',2580.00,'BDT','{\"amount\": \"2580.00\", \"status\": \"VALID\", \"val_id\": \"261111220531cqTB9MoidXMkVKv\", \"tran_id\": \"SSL261111220454C7IPMTL7\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-11 16:05:36',NULL,'2026-11-11 16:04:53','2026-11-11 16:05:36','https://sandbox.sslcommerz.com/EasyCheckOut/testcdef174b67162c7f39023a8a1fde1256cf2'),(40,40,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112190651E67VXDUN','F8A8EB18B291EC5EB2FBBB4FF9E619C3',NULL,2580.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"F8A8EB18B291EC5EB2FBBB4FF9E619C3\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcdef8a8eb18b291ec5eb2fbbb4ff9e619c3\"}',NULL,NULL,'2026-11-12 13:06:51','2026-11-12 13:06:51','https://sandbox.sslcommerz.com/EasyCheckOut/testcdef8a8eb18b291ec5eb2fbbb4ff9e619c3'),(41,41,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL26111220502486QAD9F4','5F69ADF8DA775E854F88A87FD79A1527','261112205035wWyWl9SkI8oYzUR',2580.00,'BDT','{\"amount\": \"2580.00\", \"status\": \"VALID\", \"val_id\": \"261112205035wWyWl9SkI8oYzUR\", \"tran_id\": \"SSL26111220502486QAD9F4\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-12 14:50:39',NULL,'2026-11-12 14:50:24','2026-11-12 14:50:39','https://sandbox.sslcommerz.com/EasyCheckOut/testcde5f69adf8da775e854f88a87fd79a1527'),(42,42,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112205548E3DQKNWY','BC9AFC20B3EEE5E1EEC3392835D4C7D9','261112205601MRiaTMaAbnIDRDN',2580.00,'BDT','{\"amount\": \"2580.00\", \"status\": \"VALID\", \"val_id\": \"261112205601MRiaTMaAbnIDRDN\", \"tran_id\": \"SSL261112205548E3DQKNWY\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-12 14:56:03',NULL,'2026-11-12 14:55:48','2026-11-12 14:56:03','https://sandbox.sslcommerz.com/EasyCheckOut/testcdebc9afc20b3eee5e1eec3392835d4c7d9'),(43,43,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL2611122057086J4H2BUH','42E2C50AD5ECA5EF6501FD0FE448FEC6',NULL,2580.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"42E2C50AD5ECA5EF6501FD0FE448FEC6\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcde42e2c50ad5eca5ef6501fd0fe448fec6\"}',NULL,NULL,'2026-11-12 14:57:08','2026-11-12 14:57:09','https://sandbox.sslcommerz.com/EasyCheckOut/testcde42e2c50ad5eca5ef6501fd0fe448fec6'),(44,44,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112212035ACJJDOKM','3881ECBB7CCEEC928221D08ED4753FD8','261112212046w1GPMnfDooobcxX',2580.00,'BDT','{\"amount\": \"2580.00\", \"status\": \"VALID\", \"val_id\": \"261112212046w1GPMnfDooobcxX\", \"tran_id\": \"SSL261112212035ACJJDOKM\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-12 15:20:48',NULL,'2026-11-12 15:20:35','2026-11-12 15:20:48','https://sandbox.sslcommerz.com/EasyCheckOut/testcde3881ecbb7cceec928221d08ed4753fd8'),(45,45,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112212129ADWUMZRT','A1A7A9DD7BCC50D2E477A65D4E67A84B',NULL,2580.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"A1A7A9DD7BCC50D2E477A65D4E67A84B\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcdea1a7a9dd7bcc50d2e477a65d4e67a84b\"}',NULL,NULL,'2026-11-12 15:21:29','2026-11-12 15:21:29','https://sandbox.sslcommerz.com/EasyCheckOut/testcdea1a7a9dd7bcc50d2e477a65d4e67a84b'),(46,46,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112212315Y5MQOOYO','40E6B565E1274DAAF4EBBBE92FF47F3A',NULL,2580.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"40E6B565E1274DAAF4EBBBE92FF47F3A\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcde40e6b565e1274daaf4ebbbe92ff47f3a\"}',NULL,NULL,'2026-11-12 15:23:15','2026-11-12 15:23:15','https://sandbox.sslcommerz.com/EasyCheckOut/testcde40e6b565e1274daaf4ebbbe92ff47f3a'),(47,47,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112214618DP33ISDR','D3188B9D028433DF8222F1E50AE89186','261112214639cTgLCJkzb79sQJx',2580.00,'BDT','{\"amount\": \"2580.00\", \"status\": \"VALID\", \"val_id\": \"261112214639cTgLCJkzb79sQJx\", \"tran_id\": \"SSL261112214618DP33ISDR\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-12 15:46:40',NULL,'2026-11-12 15:46:18','2026-11-12 15:46:40','https://sandbox.sslcommerz.com/EasyCheckOut/testcded3188b9d028433df8222f1e50ae89186'),(48,48,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112214701VLYVAACW','18C7433AAEBD9D242BD5212A9FE9FFBD',NULL,2580.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"18C7433AAEBD9D242BD5212A9FE9FFBD\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcde18c7433aaebd9d242bd5212a9fe9ffbd\"}',NULL,NULL,'2026-11-12 15:47:01','2026-11-12 15:47:01','https://sandbox.sslcommerz.com/EasyCheckOut/testcde18c7433aaebd9d242bd5212a9fe9ffbd'),(49,49,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL2611122212322VU9INWB','F45F6208105AEDD9A99B9D4844769827','261112221248EfgT3hQArKhUlQ4',388.00,'BDT','{\"amount\": \"388.00\", \"status\": \"VALID\", \"val_id\": \"261112221248EfgT3hQArKhUlQ4\", \"tran_id\": \"SSL2611122212322VU9INWB\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-12 16:12:49',NULL,'2026-11-12 16:12:31','2026-11-12 16:12:49','https://sandbox.sslcommerz.com/EasyCheckOut/testcdef45f6208105aedd9a99b9d4844769827'),(50,50,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL2611122213022KBNPV5W','56C4517DA7C3B52EF1D60FA038C6DFA1',NULL,388.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"56C4517DA7C3B52EF1D60FA038C6DFA1\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcde56c4517da7c3b52ef1d60fa038c6dfa1\"}',NULL,NULL,'2026-11-12 16:13:02','2026-11-12 16:13:02','https://sandbox.sslcommerz.com/EasyCheckOut/testcde56c4517da7c3b52ef1d60fa038c6dfa1'),(51,51,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112221442B4C6AWFK','FBBDAD484FBD0D7F288130E1AEE85E86',NULL,388.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"FBBDAD484FBD0D7F288130E1AEE85E86\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcdefbbdad484fbd0d7f288130e1aee85e86\"}',NULL,NULL,'2026-11-12 16:14:42','2026-11-12 16:14:42','https://sandbox.sslcommerz.com/EasyCheckOut/testcdefbbdad484fbd0d7f288130e1aee85e86'),(52,52,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112221753UFFV4GAH','E7F1C75FD6374B6D902C3ECE03D45BFD',NULL,388.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"E7F1C75FD6374B6D902C3ECE03D45BFD\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcdee7f1c75fd6374b6d902c3ece03d45bfd\"}',NULL,NULL,'2026-11-12 16:17:53','2026-11-12 16:17:54','https://sandbox.sslcommerz.com/EasyCheckOut/testcdee7f1c75fd6374b6d902c3ece03d45bfd'),(53,53,'sslcommerz','pending',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL2611122224250SU9W8VL','F99214243E8F0A37C26B88F00CD5564C',NULL,388.00,'BDT','{\"status\": \"SUCCESS\", \"sessionkey\": \"F99214243E8F0A37C26B88F00CD5564C\", \"gateway_page_url\": \"https://sandbox.sslcommerz.com/EasyCheckOut/testcdef99214243e8f0a37c26b88f00cd5564c\"}',NULL,NULL,'2026-11-12 16:24:25','2026-11-12 16:24:26','https://sandbox.sslcommerz.com/EasyCheckOut/testcdef99214243e8f0a37c26b88f00cd5564c'),(54,54,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112222632NWBMRFUF','E5D796B539272B637C1B7AE53DA1402A','261112222647QIB8cQ5E3q2uYHn',388.00,'BDT','{\"amount\": \"388.00\", \"status\": \"VALID\", \"val_id\": \"261112222647QIB8cQ5E3q2uYHn\", \"tran_id\": \"SSL261112222632NWBMRFUF\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-12 16:26:48',NULL,'2026-11-12 16:26:32','2026-11-12 16:26:48','https://sandbox.sslcommerz.com/EasyCheckOut/testcdee5d796b539272b637c1b7ae53da1402a'),(55,55,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112223613CJCYPXYJ','2748B1B8D3DA242CF94F56A16276F77F','261112223642MZBuEEuDv4ZQ735',388.00,'BDT','{\"amount\": \"388.00\", \"status\": \"VALID\", \"val_id\": \"261112223642MZBuEEuDv4ZQ735\", \"tran_id\": \"SSL261112223613CJCYPXYJ\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-12 16:36:43',NULL,'2026-11-12 16:36:13','2026-11-12 16:36:43','https://sandbox.sslcommerz.com/EasyCheckOut/testcde2748b1b8d3da242cf94f56a16276f77f'),(56,56,'sslcommerz','paid',0,NULL,NULL,NULL,NULL,'sslcommerz','SSL261112223715GJI60IQK','93ED65EB667E74FE61064DAA71AC075A','2611122237466rRPgi39DMRc6VA',388.00,'BDT','{\"amount\": \"388.00\", \"status\": \"VALID\", \"val_id\": \"2611122237466rRPgi39DMRc6VA\", \"tran_id\": \"SSL261112223715GJI60IQK\", \"currency\": \"BDT\", \"risk_level\": \"0\"}','2026-11-12 16:37:48',NULL,'2026-11-12 16:37:15','2026-11-12 16:37:48','https://sandbox.sslcommerz.com/EasyCheckOut/testcde93ed65eb667e74fe61064daa71ac075a');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pending_users`
--

DROP TABLE IF EXISTS `pending_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pending_users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `otp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attempts` tinyint unsigned NOT NULL DEFAULT '0',
  `expired_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pending_users_email_unique` (`email`),
  KEY `pending_users_expired_at_index` (`expired_at`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pending_users`
--

LOCK TABLES `pending_users` WRITE;
/*!40000 ALTER TABLE `pending_users` DISABLE KEYS */;
INSERT INTO `pending_users` VALUES (1,'Eshrak','eshrakg62@gmail.com','$2y$12$TkWBIgJAADamAl55pY3XLOldv4pUVqioZOcTsEPVhp2UKFkgxGIee','$2y$12$g2K.C2qUlq0NsgaSYFYjh.qArIxwCLd6f4R8fNtsZEMCFfOiZ/Aua',0,'2026-10-24 01:41:55','2026-10-24 01:31:55','2026-10-24 01:31:55');
/*!40000 ALTER TABLE `pending_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'admin.access','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(2,'attributes.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(3,'attributes.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(4,'attributes.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(5,'attributes.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(6,'banners.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(7,'banners.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(8,'banners.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(9,'banners.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(10,'brands.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(11,'brands.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(12,'brands.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(13,'brands.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(14,'categories.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(15,'categories.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(16,'categories.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(17,'categories.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(18,'flash_sales.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(19,'flash_sales.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(20,'flash_sales.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(21,'flash_sales.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(22,'footers.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(23,'footers.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(24,'footers.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(25,'footers.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(26,'inventory_reservations.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(27,'inventory_reservations.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(28,'inventory_reservations.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(29,'inventory_reservations.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(30,'products.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(31,'products.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(32,'products.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(33,'products.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(34,'roles.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(35,'roles.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(36,'roles.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(37,'roles.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(38,'settings.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(39,'settings.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(40,'settings.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(41,'settings.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(42,'stock_adjustments.approve','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(43,'stock_adjustments.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(44,'stock_adjustments.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(45,'stock_adjustments.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(46,'stock_adjustments.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(47,'stock_entries.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(48,'stock_entries.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(49,'stock_entries.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(50,'stock_entries.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(51,'sub_categories.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(52,'sub_categories.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(53,'sub_categories.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(54,'sub_categories.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(55,'suppliers.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(56,'suppliers.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(57,'suppliers.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(58,'suppliers.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(59,'units.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(60,'units.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(61,'units.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(62,'units.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(63,'users.assign_roles','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(64,'users.create','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(65,'users.delete','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(66,'users.edit','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(67,'users.view','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(69,'coupons.create','web','2026-10-19 02:48:55','2026-10-19 02:48:55'),(70,'coupons.delete','web','2026-10-19 02:48:55','2026-10-19 02:48:55'),(71,'coupons.edit','web','2026-10-19 02:48:55','2026-10-19 02:48:55'),(72,'coupons.view','web','2026-10-19 02:48:55','2026-10-19 02:48:55'),(73,'product_reviews.approve','web','2026-10-19 02:48:55','2026-10-19 02:48:55'),(74,'product_reviews.delete','web','2026-10-19 02:48:55','2026-10-19 02:48:55'),(75,'product_reviews.view','web','2026-10-19 02:48:55','2026-10-19 02:48:55');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES (1,'App\\Models\\User',1,'customer','c288f38cdfbc00ce253c1b2cd170727c8ac6a14b99611aec8c4cbfaff9bd2f06','[\"*\"]',NULL,NULL,'2026-10-19 13:54:30','2026-10-19 13:54:30'),(2,'App\\Models\\User',1,'customer','5ebbcc6897cbedef688f45c3078d9755bf30df026d6a4edda7bf077e6dcdd05e','[\"*\"]',NULL,NULL,'2026-10-19 13:55:29','2026-10-19 13:55:29'),(3,'App\\Models\\User',1,'customer','3d4af777eefe14c9454c17415dce4d89a80b92a732b4b4b07c0f726dd78851a3','[\"*\"]',NULL,NULL,'2026-10-19 13:55:45','2026-10-19 13:55:45'),(4,'App\\Models\\User',1,'customer','db81025e2044ea9dcabf45e38b1e1c2341f0bec96ed6a23bc712e1e8d1b425f4','[\"*\"]',NULL,NULL,'2026-10-19 13:56:23','2026-10-19 13:56:23'),(5,'App\\Models\\User',1,'customer','2876a0d1544b2082021db253bcd553f3b91e811f0332c31ab4f64bb79ff34c43','[\"*\"]',NULL,NULL,'2026-10-19 13:56:34','2026-10-19 13:56:34'),(6,'App\\Models\\User',1,'customer','9add5c1f479794d39498f44fb6a16083481ceb0d488c449071c3f9fa38da5799','[\"*\"]',NULL,NULL,'2026-10-19 13:57:32','2026-10-19 13:57:32'),(7,'App\\Models\\User',1,'customer','994fecd168499fb21d7b4a188f1ee3217a028484b7cc0009be2ae0798bdcfa47','[\"*\"]',NULL,NULL,'2026-10-19 13:57:52','2026-10-19 13:57:52'),(8,'App\\Models\\User',1,'customer','32edcd00a892d486148cfc99d3cfc534b01586aab9799454d1dd6b03981ec68e','[\"*\"]','2026-10-19 15:59:22',NULL,'2026-10-19 15:36:07','2026-10-19 15:59:22'),(9,'App\\Models\\User',1,'customer','53c529612d1e6fce8052dc6eb26fd4da9ca4fd93181f9a179f3aa9e0b50d123e','[\"*\"]','2026-10-20 16:46:08',NULL,'2026-10-19 16:02:22','2026-10-20 16:46:08'),(10,'App\\Models\\User',1,'customer','fe5afcf8666c1d8655906f165489e8867787d8cc0d8f483931e3463f5d305cf3','[\"*\"]','2026-10-21 13:44:58',NULL,'2026-10-21 13:43:02','2026-10-21 13:44:58'),(11,'App\\Models\\User',1,'customer','8d14da5c8940a8fe8245c8014b1d009a5a049e91d098b180a2ee77dab0466098','[\"*\"]','2026-10-21 15:37:27',NULL,'2026-10-21 15:07:05','2026-10-21 15:37:27'),(12,'App\\Models\\User',1,'customer','08e9e3a777b2d478b790f0c492e6a7715d43645268b707a797350ed7dca58f8f','[\"*\"]','2026-10-21 15:47:51',NULL,'2026-10-21 15:46:10','2026-10-21 15:47:51'),(13,'App\\Models\\User',1,'customer','34bd040255a1fe9391e156ea7422e8158aadc9106096f530903b5275bfa9d9dd','[\"*\"]','2026-10-27 15:09:20',NULL,'2026-10-24 01:11:25','2026-10-27 15:09:20'),(14,'App\\Models\\User',1,'customer','1cb0687048730a2c924acb225c46df8c61e8dbead2faa59663a4efbc043d8ca5','[\"*\"]','2026-10-29 16:42:00',NULL,'2026-10-28 16:08:51','2026-10-29 16:42:00'),(15,'App\\Models\\User',1,'customer','f96fa4d25b8fa155e705f62bcc4901b2514b6531629318b2e85e1304eeb3f7fd','[\"*\"]','2026-11-05 03:45:32',NULL,'2026-11-04 03:11:11','2026-11-05 03:45:32'),(16,'App\\Models\\User',1,'customer','90a3e7fe0990237483ba0b3c6904f90f908f7e82a322edb229583824a1663023','[\"*\"]','2026-11-11 16:06:14',NULL,'2026-11-11 12:15:46','2026-11-11 16:06:14'),(17,'App\\Models\\User',1,'customer','12f09dafc4cdeefc161c5745a3e89ad173dd65ba146e404b9745b45735ab4af5','[\"*\"]','2026-11-12 13:06:51',NULL,'2026-11-12 13:06:31','2026-11-12 13:06:51'),(18,'App\\Models\\User',1,'customer','c9910c410c53219c2a8cfb2b61cc25d53030cd3cefea29115081e7ce7002b3de','[\"*\"]','2026-11-12 16:56:43',NULL,'2026-11-12 14:50:03','2026-11-12 16:56:43'),(19,'App\\Models\\User',1,'customer','7b8d4f6aa1c856c6603e2f7af9150518890c289f20a3712feb6f8d0aacee694b','[\"*\"]',NULL,NULL,'2026-11-17 10:14:32','2026-11-17 10:14:32');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_color_galleries`
--

DROP TABLE IF EXISTS `product_color_galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_color_galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `attribute_value_id` bigint unsigned NOT NULL,
  `images` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_color_gallery_unique` (`product_id`,`attribute_value_id`),
  KEY `product_color_galleries_attribute_value_id_foreign` (`attribute_value_id`),
  CONSTRAINT `product_color_galleries_attribute_value_id_foreign` FOREIGN KEY (`attribute_value_id`) REFERENCES `attribute_values` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_color_galleries_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_color_galleries`
--

LOCK TABLES `product_color_galleries` WRITE;
/*!40000 ALTER TABLE `product_color_galleries` DISABLE KEYS */;
INSERT INTO `product_color_galleries` VALUES (1,4,2,'[\"Product/macbook-air-m1fth/Colors/01M58WPREYG7A7FTBJV3VJTCW0.png\"]','2026-10-19 01:34:05','2026-10-19 01:34:05'),(2,5,3,'[\"Product/sundor-kapor/Colors/01M58XEFYHQCDPMEC6ECV44T02.jpeg\", \"Product/sundor-kapor/Colors/01M58XEFYJA9CY6E8APC6W52R8.png\", \"Product/sundor-kapor/Colors/01M58XEFYKGB0V9R39GPF7HYMC.jpeg\", \"Product/sundor-kapor/Colors/01M58XEFYKGB0V9R39GPF7HYMD.jpeg\"]','2026-10-19 01:47:03','2026-10-19 01:47:03'),(3,5,4,'[\"Product/sundor-kapor/Colors/01M58Y1C5BAAQ2HSQHTVTD1EXQ.jpeg\", \"Product/sundor-kapor/Colors/01M58Y1C5CFEHTEMHPG23CNPNK.png\", \"Product/sundor-kapor/Colors/01M58Y1C5CFEHTEMHPG23CNPNM.jpeg\", \"Product/sundor-kapor/Colors/01M58Y1C5DF3H39X3SEK0WNK6Z.jpeg\"]','2026-10-19 01:57:22','2026-10-19 01:57:22'),(4,5,49,'[\"Product/sundor-kapor/Colors/01M5A40KK2SNMGPC4K41F0ZDYX.png\"]','2026-10-19 13:01:02','2026-10-19 13:01:39');
/*!40000 ALTER TABLE `product_color_galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_reviews`
--

DROP TABLE IF EXISTS `product_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `rating` tinyint unsigned NOT NULL,
  `review` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `files` json DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_reviews_user_id_foreign` (`user_id`),
  KEY `product_reviews_approved_by_foreign` (`approved_by`),
  KEY `product_reviews_product_id_approved_at_id_index` (`product_id`,`approved_at`,`id`),
  CONSTRAINT `product_reviews_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_reviews`
--

LOCK TABLES `product_reviews` WRITE;
/*!40000 ALTER TABLE `product_reviews` DISABLE KEYS */;
INSERT INTO `product_reviews` VALUES (1,5,1,3,'Very well product','[]','2026-10-19 16:14:52',1,'2026-10-19 16:13:20','2026-10-19 16:14:52'),(2,5,1,3,'Very well product','[]','2026-10-19 16:15:59',1,'2026-10-19 16:15:47','2026-10-19 16:15:59'),(3,5,1,1,'Very well product','[]','2026-10-19 16:16:32',1,'2026-10-19 16:16:21','2026-10-19 16:16:32'),(4,5,1,2,'Very well product','[]','2026-10-19 16:16:30',1,'2026-10-19 16:16:23','2026-10-19 16:16:30'),(5,5,1,1,'Very well product','[]','2026-10-19 16:16:28',1,'2026-10-19 16:16:25','2026-10-19 16:16:28'),(6,5,1,1,'Very well product','[]','2026-10-19 16:17:34',1,'2026-10-19 16:17:31','2026-10-19 16:17:34'),(7,5,1,3,'Very well product','[{}]',NULL,NULL,'2026-10-21 15:07:09','2026-10-21 15:07:09'),(8,5,1,3,'Very well product','[]',NULL,NULL,'2026-10-21 15:07:26','2026-10-21 15:07:26'),(9,5,1,3,'Very well product','[{}]',NULL,NULL,'2026-10-21 15:07:30','2026-10-21 15:07:30'),(10,5,1,3,'Very well product','[{}]',NULL,NULL,'2026-10-21 15:24:30','2026-10-21 15:24:30'),(11,5,1,3,'Very well product','[]',NULL,NULL,'2026-10-21 15:25:13','2026-10-21 15:25:13'),(12,5,1,3,'Very well product','[{}]',NULL,NULL,'2026-10-21 15:25:18','2026-10-21 15:25:18'),(13,5,1,3,'Very well product','[]',NULL,NULL,'2026-10-21 15:25:39','2026-10-21 15:25:39'),(14,5,1,3,'Very well product','[{}]',NULL,NULL,'2026-10-21 15:25:42','2026-10-21 15:25:42'),(15,5,1,3,'Very well product','[{}]',NULL,NULL,'2026-10-21 15:26:05','2026-10-21 15:26:05'),(16,5,1,3,'Very well product','[\"product-reviews/5/y3tRIgwSWDVzS99rGIMvEXTqYFaxDfOxiWKevwbC.jpg\", \"product-reviews/5/rX2fVBzdRCPNxXBXsBDUg4JqKGPkgAi8xe7zTWBm.webp\"]',NULL,NULL,'2026-10-21 15:36:14','2026-10-21 15:36:14'),(17,5,1,3,'Very well product','[]',NULL,NULL,'2026-10-24 01:11:56','2026-10-24 01:11:56');
/*!40000 ALTER TABLE `product_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category_id` bigint unsigned NOT NULL,
  `subcategory_id` bigint unsigned DEFAULT NULL,
  `brand_id` bigint unsigned DEFAULT NULL,
  `delivery_charge_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_created_by_foreign` (`created_by`),
  KEY `products_updated_by_foreign` (`updated_by`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_subcategory_id_foreign` (`subcategory_id`),
  KEY `products_brand_id_foreign` (`brand_id`),
  KEY `products_delivery_charge_id_foreign` (`delivery_charge_id`),
  CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `products_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_delivery_charge_id_foreign` FOREIGN KEY (`delivery_charge_id`) REFERENCES `delivery_charges` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_subcategory_id_foreign` FOREIGN KEY (`subcategory_id`) REFERENCES `sub_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Zespri Food','zespri-food','<p>ZespriZespriZespri</p>','<p>ZespriZespriZespriawdwd</p>',0,1,NULL,NULL,'2026-10-14 15:25:47','2026-10-14 16:06:57',1,1,1,NULL),(3,'Macbook Air M1','macbook-air-m1','<p></p>','<p></p>',0,1,1,1,'2026-10-17 14:53:59','2026-10-29 01:23:41',1,1,1,1),(4,'Macbook Air M1fth','macbook-air-m1fth','<p>59695</p>','<p>65999</p>',1,1,1,1,'2026-10-19 00:54:30','2026-10-29 01:23:45',1,1,1,1),(5,'Sundor Kapor','sundor-kapor','<p></p>','<p></p>',1,1,1,1,'2026-10-19 01:35:32','2026-10-20 16:38:20',2,2,NULL,1);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(17,1),(18,1),(19,1),(20,1),(21,1),(22,1),(23,1),(24,1),(25,1),(26,1),(27,1),(28,1),(29,1),(30,1),(31,1),(32,1),(33,1),(34,1),(35,1),(36,1),(37,1),(38,1),(39,1),(40,1),(41,1),(42,1),(43,1),(44,1),(45,1),(46,1),(47,1),(48,1),(49,1),(50,1),(51,1),(52,1),(53,1),(54,1),(55,1),(56,1),(57,1),(58,1),(59,1),(60,1),(61,1),(62,1),(63,1),(64,1),(65,1),(66,1),(67,1),(69,1),(70,1),(71,1),(72,1),(73,1),(74,1),(75,1);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Super Admin','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(2,'Admin','web','2026-10-14 15:21:56','2026-10-14 15:21:56'),(3,'Customer','web','2026-10-14 15:21:56','2026-10-14 15:21:56');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('9g5PPJDpOPYmrGT3XGYtwzZk77LyYZf4mQOnm7ib',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ5a3BOREc1TmhEVnNiRGNZcklqSDdtYlI5dVhSTjhvSlAzTjRvMW95IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hZG1pbiIsInJvdXRlIjoiZmlsYW1lbnQuYWRtaW4ucGFnZXMuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXJsIjpbXSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiNzFlZDU0ODRmMGZjYjVhZWE1ODkyNTU1N2QxMmUyMDAyMTE4NTNjMmQ2YzAwYTY5YTZlZjViZWZjM2MxMDljOCIsInRhYmxlcyI6eyI3YmYzMzJmNDA1NTkyOWQ4NmIwMjJlMTA4NWFiNmM0Yl9jb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im1ldHJpYyIsImxhYmVsIjoiXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InZhbHVlIiwibGFiZWwiOiIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV0sIjlhYzQ2YzY0OTA2NDYzNWE0YWFlNDBmN2U5ZmNkMmYxX2NvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibWV0cmljIiwibGFiZWwiOiJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidmFsdWUiLCJsYWJlbCI6IiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XX19',1796384628),('W3X7Bsmu9LCdKaHwNt1Xs8JhjXkGw60tsIf2CaY8',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJmeXhRTHJxRjd1b01LUG5EcDJ1ZmthbFRQbTZqNE9OcG5kM0JLN1pEIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvYWR2ZXJ0aXNlbWVudC1wb3B1cHNcLzFcL2VkaXQiLCJyb3V0ZSI6ImZpbGFtZW50LmFkbWluLnJlc291cmNlcy5hZHZlcnRpc2VtZW50LXBvcHVwcy5lZGl0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXJsIjpbXSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiNzFlZDU0ODRmMGZjYjVhZWE1ODkyNTU1N2QxMmUyMDAyMTE4NTNjMmQ2YzAwYTY5YTZlZjViZWZjM2MxMDljOCIsInRhYmxlcyI6eyI5YWM0NmM2NDkwNjQ2MzVhNGFhZTQwZjdlOWZjZDJmMV9jb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im1ldHJpYyIsImxhYmVsIjoiXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyXHUyMDIyIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InZhbHVlIiwibGFiZWwiOiIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV0sIjdiZjMzMmY0MDU1OTI5ZDg2YjAyMmUxMDg1YWI2YzRiX2NvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibWV0cmljIiwibGFiZWwiOiJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjJcdTIwMjIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidmFsdWUiLCJsYWJlbCI6IiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XSwiYTVjOTk3MzMwOWRlMTM3YmQ4OGUzZTI0NDYxY2QwNWVfY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ0aXRsZSIsImxhYmVsIjoiVGl0bGUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiaW1hZ2UiLCJsYWJlbCI6IkltYWdlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InVybCIsImxhYmVsIjoiVVJMIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN0YXJ0X2RlbGF5IiwibGFiZWwiOiJTdGFydCBkZWxheSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdGF5X2RlbGF5IiwibGFiZWwiOiJTdGF5IGRlbGF5IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImlzX2FjdGl2ZSIsImxhYmVsIjoiSXMgYWN0aXZlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNyZWF0ZWRfYXQiLCJsYWJlbCI6IkNyZWF0ZWQgYXQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCJmaWxhbWVudCI6W119',1796380185);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `copyright_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `addresses` json DEFAULT NULL,
  `phones` json DEFAULT NULL,
  `emails` json DEFAULT NULL,
  `social_links` json DEFAULT NULL,
  `download_options` json DEFAULT NULL,
  `logos` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_adjustment_items`
--

DROP TABLE IF EXISTS `stock_adjustment_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_adjustment_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `stock_adjustment_id` bigint unsigned NOT NULL,
  `variant_id` bigint unsigned NOT NULL,
  `system_quantity` decimal(15,3) unsigned NOT NULL,
  `actual_quantity` decimal(15,3) unsigned NOT NULL,
  `difference` decimal(15,3) NOT NULL,
  `reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_adjustment_items_stock_adjustment_id_foreign` (`stock_adjustment_id`),
  KEY `stock_adjustment_items_variant_id_foreign` (`variant_id`),
  CONSTRAINT `stock_adjustment_items_stock_adjustment_id_foreign` FOREIGN KEY (`stock_adjustment_id`) REFERENCES `stock_adjustments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_adjustment_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_adjustment_items`
--

LOCK TABLES `stock_adjustment_items` WRITE;
/*!40000 ALTER TABLE `stock_adjustment_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_adjustment_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_adjustments`
--

DROP TABLE IF EXISTS `stock_adjustments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_adjustments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `stock_entry_id` bigint unsigned DEFAULT NULL,
  `reference_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_adjustments_reference_no_unique` (`reference_no`),
  KEY `stock_adjustments_created_by_foreign` (`created_by`),
  KEY `stock_adjustments_approved_by_foreign` (`approved_by`),
  KEY `stock_adjustments_stock_entry_id_foreign` (`stock_entry_id`),
  KEY `stock_adjustments_updated_by_foreign` (`updated_by`),
  CONSTRAINT `stock_adjustments_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_adjustments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_adjustments_stock_entry_id_foreign` FOREIGN KEY (`stock_entry_id`) REFERENCES `stock_entries` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_adjustments_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_adjustments`
--

LOCK TABLES `stock_adjustments` WRITE;
/*!40000 ALTER TABLE `stock_adjustments` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_adjustments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_entries`
--

DROP TABLE IF EXISTS `stock_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `supplier_id` bigint unsigned NOT NULL,
  `challan_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `entry_date` date NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_entries_reference_no_unique` (`reference_no`),
  KEY `stock_entries_supplier_id_foreign` (`supplier_id`),
  KEY `stock_entries_created_by_foreign` (`created_by`),
  KEY `stock_entries_updated_by_foreign` (`updated_by`),
  CONSTRAINT `stock_entries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_entries_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_entries_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_entries`
--

LOCK TABLES `stock_entries` WRITE;
/*!40000 ALTER TABLE `stock_entries` DISABLE KEYS */;
INSERT INTO `stock_entries` VALUES (1,1,'CHL-26-587163','REF-26-074840','2026-10-14','posted',NULL,1,1,'2026-10-14 15:26:10','2026-10-14 15:26:14'),(2,1,'CHL-26-182154','REF-26-037025','2026-10-17','posted',NULL,1,1,'2026-10-17 15:15:08','2026-10-17 15:15:12'),(3,1,'CHL-26-392013','REF-26-172702','2026-10-19','posted',NULL,1,1,'2026-10-19 02:18:11','2026-10-19 02:18:15'),(4,1,'CHL-26-309201','REF-26-345291','2026-10-19','posted','awd',1,1,'2026-10-19 16:28:54','2026-10-19 16:28:58'),(5,1,'CHL-26-124909','REF-26-073388','2026-10-28','posted',NULL,1,1,'2026-10-28 16:51:11','2026-10-28 16:51:15');
/*!40000 ALTER TABLE `stock_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_entry_items`
--

DROP TABLE IF EXISTS `stock_entry_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_entry_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `stock_entry_id` bigint unsigned NOT NULL,
  `variant_id` bigint unsigned NOT NULL,
  `quantity` decimal(15,3) unsigned NOT NULL,
  `unit_cost` decimal(15,2) NOT NULL,
  `total_cost` decimal(15,2) NOT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_entry_items_stock_entry_id_foreign` (`stock_entry_id`),
  KEY `stock_entry_items_variant_id_foreign` (`variant_id`),
  CONSTRAINT `stock_entry_items_stock_entry_id_foreign` FOREIGN KEY (`stock_entry_id`) REFERENCES `stock_entries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_entry_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_entry_items`
--

LOCK TABLES `stock_entry_items` WRITE;
/*!40000 ALTER TABLE `stock_entry_items` DISABLE KEYS */;
INSERT INTO `stock_entry_items` VALUES (1,1,1,10.000,120.00,1200.00,NULL,'2026-10-14 15:26:10','2026-10-14 15:26:10'),(2,2,1,50.000,100.00,5000.00,NULL,'2026-10-17 15:15:08','2026-10-17 15:15:08'),(3,3,32,10.000,500.00,5000.00,NULL,'2026-10-19 02:18:11','2026-10-19 02:18:11'),(4,4,185,3.000,3000.00,9000.00,NULL,'2026-10-19 16:28:54','2026-10-19 16:28:54'),(5,5,4,45.000,10.00,450.00,NULL,'2026-10-28 16:51:11','2026-10-28 16:51:11');
/*!40000 ALTER TABLE `stock_entry_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_movements`
--

DROP TABLE IF EXISTS `stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_movements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `variant_id` bigint unsigned NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` decimal(15,3) NOT NULL,
  `unit_cost` decimal(15,2) DEFAULT NULL,
  `reference_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` bigint unsigned DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_movements_variant_id_foreign` (`variant_id`),
  KEY `stock_movements_created_by_foreign` (`created_by`),
  KEY `stock_movements_reference_type_reference_id_index` (`reference_type`,`reference_id`),
  CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_movements_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_movements`
--

LOCK TABLES `stock_movements` WRITE;
/*!40000 ALTER TABLE `stock_movements` DISABLE KEYS */;
INSERT INTO `stock_movements` VALUES (1,1,'in',10.000,120.00,'App\\Models\\StockEntry',1,'Stock entry REF-26-074840',1,'2026-10-14 15:26:14','2026-10-14 15:26:14'),(2,1,'in',50.000,100.00,'App\\Models\\StockEntry',2,'Stock entry REF-26-037025',1,'2026-10-17 15:15:12','2026-10-17 15:15:12'),(3,32,'in',10.000,500.00,'App\\Models\\StockEntry',3,'Stock entry REF-26-172702',1,'2026-10-19 02:18:15','2026-10-19 02:18:15'),(4,185,'in',3.000,3000.00,'App\\Models\\StockEntry',4,'Stock entry REF-26-345291',1,'2026-10-19 16:28:58','2026-10-19 16:28:58'),(5,4,'in',45.000,10.00,'App\\Models\\StockEntry',5,'Stock entry REF-26-073388',1,'2026-10-28 16:51:15','2026-10-28 16:51:15');
/*!40000 ALTER TABLE `stock_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sub_categories`
--

DROP TABLE IF EXISTS `sub_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sub_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sub_categories_slug_unique` (`slug`),
  KEY `sub_categories_category_id_foreign` (`category_id`),
  CONSTRAINT `sub_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sub_categories`
--

LOCK TABLES `sub_categories` WRITE;
/*!40000 ALTER TABLE `sub_categories` DISABLE KEYS */;
INSERT INTO `sub_categories` VALUES (1,1,'Fruits','fruits',NULL,1,0,'2026-10-14 15:24:39','2026-10-14 15:24:39'),(2,2,'Coltings','coltings',NULL,1,0,'2026-10-19 01:35:15','2026-10-19 01:35:15');
/*!40000 ALTER TABLE `sub_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suppliers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `suppliers_created_by_foreign` (`created_by`),
  KEY `suppliers_updated_by_foreign` (`updated_by`),
  CONSTRAINT `suppliers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `suppliers_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'Eshrak G','Innovation Lab 360','01309176398','eshrakg62@gmail.com','Chaduudan, Mohammadpur,Dhaka','Bangladesh',1,NULL,NULL,'2026-10-14 15:24:13','2026-10-14 15:24:13');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `units`
--

DROP TABLE IF EXISTS `units`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `units` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `symbol` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `base_unit_id` bigint unsigned DEFAULT NULL,
  `conversion_factor` decimal(20,6) NOT NULL,
  `allow_decimal` tinyint(1) NOT NULL DEFAULT '0',
  `decimal_places` tinyint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `units_code_unique` (`code`),
  KEY `units_base_unit_id_foreign` (`base_unit_id`),
  CONSTRAINT `units_base_unit_id_foreign` FOREIGN KEY (`base_unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `units`
--

LOCK TABLES `units` WRITE;
/*!40000 ALTER TABLE `units` DISABLE KEYS */;
INSERT INTO `units` VALUES (1,'Kilogram','KG','kg','Weight',NULL,1.000000,1,0,1,1,0,'2026-10-14 15:23:09','2026-10-14 15:23:09'),(2,'Gigabyte','Gb','GB','Digital Storage',NULL,1.000000,0,0,1,1,0,'2026-10-19 02:51:59','2026-11-17 10:33:11');
/*!40000 ALTER TABLE `units` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_profiles`
--

DROP TABLE IF EXISTS `user_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line_1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line_2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_profiles_user_id_unique` (`user_id`),
  CONSTRAINT `user_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_profiles`
--

LOCK TABLES `user_profiles` WRITE;
/*!40000 ALTER TABLE `user_profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_verifications`
--

DROP TABLE IF EXISTS `user_verifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_verifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `otp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'email_verification',
  `attempts` tinyint unsigned NOT NULL DEFAULT '0',
  `expired_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_verifications_user_id_foreign` (`user_id`),
  KEY `user_verifications_email_purpose_index` (`email`,`purpose`),
  KEY `user_verifications_expired_at_index` (`expired_at`),
  CONSTRAINT `user_verifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_verifications`
--

LOCK TABLES `user_verifications` WRITE;
/*!40000 ALTER TABLE `user_verifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_verifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','admin@example.com','2026-10-14 15:21:56','$2y$12$3N/4F5qk.QYCmvCWokszmeGXyU0jcpNNUO0M72fPcsRnNuOGZ1Eva',1,'FsNfRzvaj2I5ALanboI4EsYPRz44rfxMo9PvXpHRKWRWCcwMzyo9X15x65R8','2026-10-14 15:21:56','2026-10-14 15:21:56');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `variants`
--

DROP TABLE IF EXISTS `variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `product_color_gallery_id` bigint unsigned DEFAULT NULL,
  `unit_id` bigint unsigned DEFAULT NULL,
  `sku` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `sale_price` decimal(15,2) DEFAULT NULL,
  `minimum_sale_quantity` decimal(15,3) NOT NULL DEFAULT '1.000',
  `sale_quantity_increment` decimal(15,3) NOT NULL DEFAULT '1.000',
  `low_stock_threshold` int unsigned NOT NULL DEFAULT '5',
  `images` json DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `variants_sku_unique` (`sku`),
  KEY `variants_product_id_foreign` (`product_id`),
  KEY `variants_unit_id_foreign` (`unit_id`),
  KEY `variants_product_color_gallery_id_foreign` (`product_color_gallery_id`),
  CONSTRAINT `variants_product_color_gallery_id_foreign` FOREIGN KEY (`product_color_gallery_id`) REFERENCES `product_color_galleries` (`id`) ON DELETE SET NULL,
  CONSTRAINT `variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `variants_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=204 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `variants`
--

LOCK TABLES `variants` WRITE;
/*!40000 ALTER TABLE `variants` DISABLE KEYS */;
INSERT INTO `variants` VALUES (1,1,NULL,1,'Fru-Zes-Red-6793',400.00,388.00,0.500,5.000,5,'[\"Product/zespri-food/fru-zes-red-6793/01M4XGS0JGT8PD576D2RBR1WEA.png\"]',1,'2026-10-14 15:25:47','2026-10-17 14:52:34'),(4,3,NULL,1,'Fru-Zes-Red-2853',2500.00,NULL,1.000,1.000,5,'[\"Product/macbook-air-m1/fru-zes-red-2853/01M62M79BFG8QWWP650TRMS0ND.png\", \"Product/macbook-air-m1/fru-zes-red-2853/01M62M79BHXCFDBC3DY8FJ09E4.jpeg\", \"Product/macbook-air-m1/fru-zes-red-2853/01M62M79BJ7CFTW87CSSANBCF2.jpeg\"]',1,'2026-10-17 14:53:59','2026-10-29 01:26:05'),(32,5,3,1,'Col-Gree-X-0007',2500.00,2425.00,1.000,1.000,5,'[\"Product/sundor-kapor/col-gree-x-0007/01M5FJAYB8RP4KYDBKKBG4TTTH.jpeg\", \"Product/sundor-kapor/col-gree-x-0007/01M5FJAYB914PPK37DFWVG5BZ9.png\"]',1,'2026-10-19 02:14:43','2026-10-21 15:47:33'),(168,5,2,NULL,'Col-Yell-M-0005',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:25:48','2026-10-19 16:25:48'),(169,5,2,NULL,'Col-Yell-L-0006',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:25:48','2026-10-19 16:25:48'),(170,5,2,NULL,'Col-Yell-X-0007',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:25:48','2026-10-19 16:25:48'),(171,5,2,NULL,'Col-Yell-XL-0008',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:25:48','2026-10-19 16:25:48'),(172,5,2,NULL,'Col-Yell-XXL-0009',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:25:48','2026-10-19 16:25:48'),(173,5,2,NULL,'Col-Yell-XXXL-0010',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:25:48','2026-10-19 16:25:48'),(174,5,NULL,NULL,'Col-Red-M-0005',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(175,5,NULL,NULL,'Col-Red-L-0006',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(176,5,NULL,NULL,'Col-Red-X-0007',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(177,5,NULL,NULL,'Col-Red-XL-0008',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(178,5,NULL,NULL,'Col-Red-XXL-0009',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(179,5,NULL,NULL,'Col-Red-XXXL-0010',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(180,5,NULL,NULL,'Col-Blue-M-0011',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(181,5,NULL,NULL,'Col-Blue-L-0012',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(182,5,NULL,NULL,'Col-Blue-X-0013',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(183,5,NULL,NULL,'Col-Blue-XL-0014',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(184,5,NULL,NULL,'Col-Blue-XXL-0015',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(185,5,NULL,NULL,'Col-Blue-XXXL-0016',3200.00,3136.00,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:30:42'),(186,5,3,NULL,'Col-Gree-M-0017',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(187,5,3,NULL,'Col-Gree-L-0018',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(188,5,3,NULL,'Col-Gree-XL-0019',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(189,5,3,NULL,'Col-Gree-XXL-0020',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(190,5,3,NULL,'Col-Gree-XXXL-0021',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(191,5,NULL,NULL,'Col-Oran-M-0022',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(192,5,NULL,NULL,'Col-Oran-L-0023',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(193,5,NULL,NULL,'Col-Oran-X-0024',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(194,5,NULL,NULL,'Col-Oran-XL-0025',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(195,5,NULL,NULL,'Col-Oran-XXL-0026',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(196,5,NULL,NULL,'Col-Oran-XXXL-0027',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(197,5,4,NULL,'Col-Indi-M-0028',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(198,5,4,NULL,'Col-Indi-L-0029',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(199,5,4,NULL,'Col-Indi-X-0030',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(200,5,4,NULL,'Col-Indi-XL-0031',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(201,5,4,NULL,'Col-Indi-XXL-0032',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(202,5,4,NULL,'Col-Indi-XXXL-0033',2000.00,NULL,1.000,1.000,5,'[]',1,'2026-10-19 16:27:06','2026-10-19 16:27:06'),(203,4,NULL,NULL,'Fru-Zes-Red-16-0005',12.00,NULL,1.000,1.000,5,'[]',1,'2026-10-21 16:06:16','2026-10-21 16:06:16');
/*!40000 ALTER TABLE `variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlists` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_id_product_id_unique` (`user_id`,`product_id`),
  KEY `wishlists_product_id_foreign` (`product_id`),
  KEY `wishlists_user_id_id_index` (`user_id`,`id`),
  CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
INSERT INTO `wishlists` VALUES (3,1,5,'2026-10-21 15:37:24','2026-10-21 15:37:24');
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'ilabs-ecommerce-db'
--

--
-- Dumping routines for database 'ilabs-ecommerce-db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-04 17:48:03
