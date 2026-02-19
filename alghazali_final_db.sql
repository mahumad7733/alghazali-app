/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.6.23-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: alghazali_seo
-- ------------------------------------------------------
-- Server version	10.6.23-MariaDB-0ubuntu0.22.04.1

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
-- Table structure for table `batches`
--

DROP TABLE IF EXISTS `batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `batches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_day` int(11) NOT NULL,
  `batch_month` int(11) NOT NULL,
  `batch_year` int(11) NOT NULL,
  `batch_month_name` varchar(50) DEFAULT NULL,
  `status_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `is_closed` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `status_id` (`status_id`),
  CONSTRAINT `batches_ibfk_1` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `batches`
--

LOCK TABLES `batches` WRITE;
/*!40000 ALTER TABLE `batches` DISABLE KEYS */;
INSERT INTO `batches` VALUES (1,16,2,2026,NULL,1,'2026-02-16 22:08:35',0);
/*!40000 ALTER TABLE `batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES (1,'mohmed m alkzale','0770105284','mahumad7733@gmail.com','Ks','Njs',0,'2026-02-16 22:10:03'),(2,'محمد قاسم','0770105284','jdjj27848@gmail.com','Ks','Bhh',0,'2026-02-17 02:50:36'),(3,'عميل تجريبي','0500000000','test@example.com','استفسار عن رحلة','هل لديكم رحلات عمرة في رمضان؟',0,'2026-02-18 23:36:40');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `currencies`
--

DROP TABLE IF EXISTS `currencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `currencies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `currency_name` varchar(50) NOT NULL,
  `currency_symbol` varchar(10) NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `currency_code` varchar(10) DEFAULT NULL,
  `exchange_rate` decimal(10,4) DEFAULT 1.0000,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `currencies`
--

LOCK TABLES `currencies` WRITE;
/*!40000 ALTER TABLE `currencies` DISABLE KEYS */;
INSERT INTO `currencies` VALUES (1,'ريال سعودي','ر.س',0,'2026-02-17 01:03:01','ر.س',1.0000),(2,'دولار أمريكي','$',0,'2026-02-17 01:03:01','$',1.0000),(3,'ريال يمني','ر.ي',1,'2026-02-17 01:03:01','YER',1140.0000);
/*!40000 ALTER TABLE `currencies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_members`
--

DROP TABLE IF EXISTS `group_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `joined_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_group_member` (`group_id`,`user_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `group_members_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `message_groups` (`id`) ON DELETE CASCADE,
  CONSTRAINT `group_members_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_members`
--

LOCK TABLES `group_members` WRITE;
/*!40000 ALTER TABLE `group_members` DISABLE KEYS */;
/*!40000 ALTER TABLE `group_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_messages`
--

DROP TABLE IF EXISTS `group_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_edited` tinyint(1) DEFAULT 0,
  `is_deleted` tinyint(1) DEFAULT 0,
  `edited_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `group_id` (`group_id`),
  KEY `sender_id` (`sender_id`),
  CONSTRAINT `group_messages_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `message_groups` (`id`) ON DELETE CASCADE,
  CONSTRAINT `group_messages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_messages`
--

LOCK TABLES `group_messages` WRITE;
/*!40000 ALTER TABLE `group_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `group_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `internal_messages`
--

DROP TABLE IF EXISTS `internal_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `internal_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_group_message` tinyint(1) DEFAULT 0,
  `group_id` int(11) DEFAULT NULL,
  `is_edited` tinyint(1) DEFAULT 0,
  `is_deleted_by_sender` tinyint(1) DEFAULT 0,
  `is_deleted_by_receiver` tinyint(1) DEFAULT 0,
  `edited_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sender_id` (`sender_id`),
  KEY `receiver_id` (`receiver_id`),
  KEY `fk_group_id` (`group_id`),
  CONSTRAINT `fk_group_id` FOREIGN KEY (`group_id`) REFERENCES `message_groups` (`id`) ON DELETE CASCADE,
  CONSTRAINT `internal_messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `internal_messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `internal_messages`
--

LOCK TABLES `internal_messages` WRITE;
/*!40000 ALTER TABLE `internal_messages` DISABLE KEYS */;
INSERT INTO `internal_messages` VALUES (1,2,1,'رسالة تجريبية','مرحباً بك في نظام المراسلة الجديد',NULL,1,'2026-02-18 00:28:21',0,'2026-02-18 00:40:48',0,NULL,0,0,0,NULL),(2,1,2,NULL,'هذه رسالة مقروءة لاختبار علامتي الصح الزرقاء',NULL,1,'2026-02-18 00:29:34',0,'2026-02-18 00:40:48',0,NULL,0,0,0,NULL),(3,1,2,NULL,'الوو',NULL,0,'2026-02-18 00:30:16',0,'2026-02-18 00:40:48',0,NULL,0,0,0,NULL),(4,3,2,NULL,'الوو',NULL,0,'2026-02-18 00:33:56',0,'2026-02-18 00:40:48',0,NULL,0,0,0,NULL),(5,3,1,NULL,'الوو',NULL,1,'2026-02-18 00:36:57',0,'2026-02-18 00:48:20',0,NULL,0,0,0,NULL),(6,3,1,NULL,'مرحبا ',NULL,1,'2026-02-18 00:42:33',0,'2026-02-18 00:48:20',0,NULL,0,0,0,NULL),(7,3,1,NULL,'الوو',NULL,1,'2026-02-18 00:47:35',0,'2026-02-18 00:48:20',0,NULL,0,0,0,NULL),(8,3,1,NULL,'الوو',NULL,1,'2026-02-18 00:47:37',0,'2026-02-18 00:48:20',0,NULL,0,0,0,NULL),(9,1,3,NULL,'هلا',NULL,1,'2026-02-18 00:48:25',0,'2026-02-18 00:49:09',0,NULL,0,0,0,NULL),(10,1,3,NULL,'هلا',NULL,1,'2026-02-18 00:48:32',0,'2026-02-18 00:49:09',0,NULL,0,0,0,NULL),(11,1,3,NULL,'الوو',NULL,1,'2026-02-18 00:48:45',0,'2026-02-18 00:49:09',0,NULL,0,0,0,NULL),(12,1,2,NULL,'الوو',NULL,0,'2026-02-18 00:50:40',0,'2026-02-18 00:50:40',0,NULL,0,0,0,NULL),(13,1,3,NULL,'كيفك ',NULL,1,'2026-02-18 00:50:50',0,'2026-02-18 00:50:52',0,NULL,0,0,0,NULL),(14,3,1,NULL,'تم حذف هذه الرسالة',NULL,1,'2026-02-18 00:50:59',1,'2026-02-18 01:02:26',0,NULL,0,0,0,NULL),(15,3,1,NULL,'الوو',NULL,1,'2026-02-18 01:01:36',0,'2026-02-18 01:01:39',0,NULL,0,0,0,NULL),(16,3,1,NULL,'الوو',NULL,1,'2026-02-18 01:01:38',0,'2026-02-18 01:01:39',0,NULL,0,0,0,NULL),(17,3,1,NULL,'الوو',NULL,1,'2026-02-18 01:01:42',0,'2026-02-18 01:01:48',0,NULL,0,0,0,NULL),(18,1,3,NULL,'تم حذف هذه الرسالة',NULL,1,'2026-02-18 01:01:48',1,'2026-02-18 01:01:56',0,NULL,0,0,0,NULL),(19,1,3,NULL,'الووو',NULL,0,'2026-02-18 01:23:39',0,'2026-02-18 01:23:39',0,NULL,0,0,0,NULL),(20,1,3,NULL,'تت',NULL,0,'2026-02-18 01:46:06',0,'2026-02-18 01:46:06',0,NULL,0,0,0,NULL),(21,1,3,NULL,'محمد',NULL,0,'2026-02-18 02:04:56',0,'2026-02-18 02:04:56',0,NULL,0,0,0,NULL),(22,3,1,NULL,'هلا',NULL,0,'2026-02-18 02:05:06',0,'2026-02-18 02:05:06',0,NULL,0,0,0,NULL),(23,1,3,NULL,'كيفك',NULL,0,'2026-02-18 02:05:11',0,'2026-02-18 02:05:11',0,NULL,0,0,0,NULL),(24,3,1,NULL,'الحمداللع',NULL,0,'2026-02-18 02:05:45',0,'2026-02-18 02:05:45',0,NULL,0,0,0,NULL),(25,1,3,NULL,'او',NULL,0,'2026-02-18 02:06:26',0,'2026-02-18 02:06:26',0,NULL,0,0,0,NULL);
/*!40000 ALTER TABLE `internal_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `message_groups`
--

DROP TABLE IF EXISTS `message_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `message_groups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `message_groups_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `message_groups`
--

LOCK TABLES `message_groups` WRITE;
/*!40000 ALTER TABLE `message_groups` DISABLE KEYS */;
/*!40000 ALTER TABLE `message_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
INSERT INTO `news` VALUES (4,'آخر الأخبار','مرحباً بكم في وكالة الغزالي للسفريات والسياحة - نقدم لكم أفضل العروض والخدمات المتميزة لرحلات الحج والعمرة والسياحة العالمية.',NULL,1,'2026-02-16 23:40:30');
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notification_settings`
--

DROP TABLE IF EXISTS `notification_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `sound_enabled` tinyint(1) DEFAULT 1,
  `notification_enabled` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `notification_settings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notification_settings`
--

LOCK TABLES `notification_settings` WRITE;
/*!40000 ALTER TABLE `notification_settings` DISABLE KEYS */;
INSERT INTO `notification_settings` VALUES (1,1,1,1,'2026-02-18 01:03:55','2026-02-18 01:03:55'),(2,3,1,1,'2026-02-18 01:03:55','2026-02-18 01:03:55'),(3,2,1,1,'2026-02-18 01:03:55','2026-02-18 01:03:55');
/*!40000 ALTER TABLE `notification_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `passports`
--

DROP TABLE IF EXISTS `passports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `passports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `passport_number` varchar(50) NOT NULL,
  `status_id` int(11) DEFAULT NULL,
  `batch_id` int(11) DEFAULT NULL,
  `office_name` varchar(255) DEFAULT NULL,
  `status_date` date DEFAULT NULL,
  `received_date` date DEFAULT NULL,
  `sent_to_embassy_date` date DEFAULT NULL,
  `embassy_exit_date` date DEFAULT NULL,
  `transport_delivery_date` date DEFAULT NULL,
  `delivery_date` date DEFAULT NULL,
  `query_count` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `cancellation_date` date DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL,
  `visa_number` varchar(100) DEFAULT NULL,
  `visa_issue_date` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `passport_number` (`passport_number`),
  KEY `status_id` (`status_id`),
  KEY `batch_id` (`batch_id`),
  CONSTRAINT `passports_ibfk_1` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`),
  CONSTRAINT `passports_ibfk_2` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `passports`
--

LOCK TABLES `passports` WRITE;
/*!40000 ALTER TABLE `passports` DISABLE KEYS */;
INSERT INTO `passports` VALUES (1,'محمد محمد حسين الغزالي ','88',8,1,'','2026-02-16',NULL,'2026-02-17','2026-02-17','2026-02-17','2026-02-17',52,'2026-02-16 22:08:53','2026-02-17','Hhhs','647373','2026-02-17'),(3,'محمد الغزالي التجريبي','A12345678',1,NULL,'مكتب صنعاء الرئيسي',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-02-18 21:51:20',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `passports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `service_name` varchar(255) NOT NULL,
  `service_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT NULL,
  `nights_count` int(11) DEFAULT NULL,
  `hotel_name` varchar(255) DEFAULT NULL,
  `makkah_days` int(11) DEFAULT NULL,
  `madinah_days` int(11) DEFAULT NULL,
  `quad_price` decimal(10,2) DEFAULT NULL,
  `triple_price` decimal(10,2) DEFAULT NULL,
  `double_price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `currency_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `currency_id` (`currency_id`),
  CONSTRAINT `services_ibfk_1` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'النقل البري','https://alghazali1.odoo.com/web/image/429-e7f9ee80/1000516536.svg',0.00,'ر.س',0,'حسب الطلب',0,0,0.00,0.00,0.00,'2026-02-16 23:16:45',3),(2,'جوازت السفر','https://alghazali1.odoo.com/web/image/432-f49c3af0/1000516615.svg',0.00,'ر.س',0,'حسب الطلب',0,0,0.00,0.00,0.00,'2026-02-16 23:16:45',NULL),(3,'تذكر طيران','https://alghazali1.odoo.com/web/image/433-5a7aab84/1000516535.svg',0.00,'ر.س',0,'حسب الطلب',0,0,0.00,0.00,0.00,'2026-02-16 23:16:45',NULL),(4,'حج وعمرة','https://alghazali1.odoo.com/web/image/431-7aeea8cc/1000516571.svg',0.00,'ر.س',0,'حسب الطلب',0,0,0.00,0.00,0.00,'2026-02-16 23:16:45',NULL),(5,'الزيارة العائلية','https://alghazali1.odoo.com/web/image/434-5652a127/1000516539.svg',0.00,'ر.س',0,'حسب الطلب',0,0,0.00,0.00,0.00,'2026-02-16 23:16:45',NULL),(6,'فيز العمل','https://alghazali1.odoo.com/web/image/430-5f9bd5a2/1000516600.svg',0.00,'ر.س',0,'حسب الطلب',0,0,0.00,0.00,0.00,'2026-02-16 23:16:45',NULL);
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `site_name` varchar(255) DEFAULT NULL,
  `site_logo` varchar(255) DEFAULT NULL,
  `site_favicon` varchar(255) DEFAULT NULL,
  `google_verification` varchar(255) DEFAULT NULL,
  `header_color` varchar(20) DEFAULT NULL,
  `footer_color` varchar(20) DEFAULT NULL,
  `primary_color` varchar(20) DEFAULT NULL,
  `secondary_color` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `batch_repeat_days` int(11) DEFAULT 15,
  `ticker_speed` int(11) DEFAULT 40,
  `ticker_bg_color` varchar(20) DEFAULT '#82c91e',
  `facebook_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `query_modal_config` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`query_modal_config`)),
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `sidebar_color` varchar(20) DEFAULT '#212529',
  `menu_btn_color` varchar(20) DEFAULT '#82c91e',
  `slider_autoplay` tinyint(1) DEFAULT 1,
  `slider_controls` tinyint(1) DEFAULT 1,
  `slider_interval` int(11) DEFAULT 5000,
  `show_ticker` tinyint(1) DEFAULT 1,
  `show_office_name` tinyint(1) DEFAULT 1,
  `copyright_text` text DEFAULT NULL,
  `developer_name` varchar(255) DEFAULT NULL,
  `developer_link` varchar(255) DEFAULT NULL,
  `show_passport_query` tinyint(1) DEFAULT 1,
  `query_bg_color` varchar(50) DEFAULT 'rgba(255, 255, 255, 0.1)',
  `query_btn_color` varchar(20) DEFAULT '#0d6efd',
  `query_title` varchar(255) DEFAULT 'استعلم عن حالة جوازك',
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `allow_editor_delete` tinyint(1) DEFAULT 0,
  `allow_editor_users` tinyint(1) DEFAULT 0,
  `allow_editor_settings` tinyint(1) DEFAULT 0,
  `allow_editor_slider` tinyint(1) DEFAULT 0,
  `allow_editor_pages` tinyint(1) DEFAULT 0,
  `allow_editor_home_content` tinyint(1) DEFAULT 0,
  `allow_editor_messages` tinyint(1) DEFAULT 0,
  `allow_editor_batches` tinyint(1) DEFAULT 1,
  `allow_editor_passports` tinyint(1) DEFAULT 1,
  `allow_editor_statuses` tinyint(1) DEFAULT 1,
  `allow_editor_services` tinyint(1) DEFAULT 1,
  `allow_editor_currencies` tinyint(1) DEFAULT 1,
  `allow_editor_news` tinyint(1) DEFAULT 1,
  `allow_editor_subscribers` tinyint(1) DEFAULT 1,
  `auto_delete_messages` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'الغزالي للسفريات والسياحة ','1771301809_قفقف_081713.png','1771301809_ل1_081743.png','xNXGJaSPqmHNnZ25vEdpI_SQJQ08w5DZRWrVUItjkJc','#ffffff','#000000','#000000','#000000','mahumad7733@gmail.com','770105284','العنوان المعبر',NULL,NULL,15,40,'#3a5233','','','',NULL,'2026-02-16 21:46:25','#212529','#000000',0,0,5000,1,0,'','الغزالي ','https://wa.me/967770105284',1,'#000000','#0d6efd','استعلم عن حالة معاملاتك','','',0,0,0,0,0,0,0,1,1,1,1,1,0,0,1);
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_content`
--

DROP TABLE IF EXISTS `site_content`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_content` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section_key` varchar(50) DEFAULT NULL,
  `section_title` varchar(255) DEFAULT NULL,
  `section_text` text DEFAULT NULL,
  `section_image` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `section_key` (`section_key`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_content`
--

LOCK TABLES `site_content` WRITE;
/*!40000 ALTER TABLE `site_content` DISABLE KEYS */;
INSERT INTO `site_content` VALUES (1,'about_summary','من نحن','نحن وكالة الغزالي للسفريات والسياحة، ملتزمون بتحقيق أحلام عطلتك!',NULL,'2026-02-16 22:27:22',NULL,NULL,NULL),(2,'hajj_umrah','الحج والعمرة','تعمل شركة الغزالي الدولية لخدمات المعتمرين والزوار في هذا المجال منذ أكثر من خمس سنوات...',NULL,'2026-02-16 22:27:22',NULL,NULL,NULL),(3,'mission','الرسالة','نسعى للرقي بخدمات الحج والعمرة وبرامج السياحة والسفر بجودة وتميز لنيل رضى عملاءنا...',NULL,'2026-02-16 22:27:22',NULL,NULL,NULL),(4,'vision','الرؤية','خدمات مميزة بجودة واتقان، اداء المناسك بسهولة ويسر، السعى المستمر لتحقيق رغبات العميل...',NULL,'2026-02-16 22:27:22',NULL,NULL,NULL),(5,'goal','الهدف','تجربة سفر سهلة و ممتعة ومليئة بالسعادة وخدمات مميزة ومتطوره...',NULL,'2026-02-16 22:27:22',NULL,NULL,NULL);
/*!40000 ALTER TABLE `site_content` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `slider_images`
--

DROP TABLE IF EXISTS `slider_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `slider_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image_path` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` text DEFAULT NULL,
  `btn_text` varchar(255) DEFAULT NULL,
  `btn_link` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `slider_images`
--

LOCK TABLES `slider_images` WRITE;
/*!40000 ALTER TABLE `slider_images` DISABLE KEYS */;
INSERT INTO `slider_images` VALUES (5,'1771300953_0.jpg','','','','',0,'2026-02-17 04:02:33'),(7,'1771301209_0.jpg','','',NULL,NULL,0,'2026-02-17 04:06:49');
/*!40000 ALTER TABLE `slider_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `social_links`
--

DROP TABLE IF EXISTS `social_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `social_links` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `platform_name` varchar(50) NOT NULL,
  `platform_icon` varchar(50) NOT NULL,
  `link_url` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `social_links`
--

LOCK TABLES `social_links` WRITE;
/*!40000 ALTER TABLE `social_links` DISABLE KEYS */;
INSERT INTO `social_links` VALUES (1,'وتساب','fab fa-whatsapp','https://wa.me/967770105284','2026-02-16 22:24:56'),(2,'فيس بوك','fab fa-facebook','https://www.facebook.com/share/17z3ECNQWQ/','2026-02-16 22:43:38');
/*!40000 ALTER TABLE `social_links` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `statistics`
--

DROP TABLE IF EXISTS `statistics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `statistics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` enum('visit','query') NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=782 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `statistics`
--

LOCK TABLES `statistics` WRITE;
/*!40000 ALTER TABLE `statistics` DISABLE KEYS */;
INSERT INTO `statistics` VALUES (1,'visit','127.0.0.1','2026-02-16 21:51:03'),(2,'visit','10.116.133.1','2026-02-16 21:51:06'),(3,'visit','10.116.133.1','2026-02-16 21:51:06'),(4,'visit','10.116.133.1','2026-02-16 21:51:16'),(5,'visit','10.116.133.1','2026-02-16 21:58:46'),(6,'visit','10.116.133.1','2026-02-16 22:00:40'),(7,'visit','10.116.133.1','2026-02-16 22:00:40'),(8,'visit','10.116.133.1','2026-02-16 22:02:55'),(9,'visit','10.116.133.1','2026-02-16 22:09:04'),(10,'visit','10.116.133.1','2026-02-16 22:09:06'),(11,'visit','10.116.133.1','2026-02-16 22:09:06'),(12,'visit','10.116.133.1','2026-02-16 22:09:06'),(13,'query','10.116.133.1','2026-02-16 22:09:08'),(14,'visit','10.116.133.1','2026-02-16 22:09:20'),(15,'visit','10.116.133.1','2026-02-16 22:09:20'),(16,'visit','10.116.133.1','2026-02-16 22:12:30'),(17,'visit','10.116.133.1','2026-02-16 22:12:31'),(18,'visit','10.116.133.1','2026-02-16 22:14:53'),(19,'query','10.116.133.1','2026-02-16 22:14:56'),(20,'visit','10.116.133.1','2026-02-16 22:15:34'),(21,'visit','10.116.133.1','2026-02-16 22:15:34'),(22,'visit','10.116.133.1','2026-02-16 22:18:01'),(23,'visit','10.116.133.1','2026-02-16 22:18:54'),(24,'visit','10.116.133.1','2026-02-16 22:19:12'),(25,'visit','10.116.133.1','2026-02-16 22:19:12'),(26,'visit','10.116.133.1','2026-02-16 22:22:19'),(27,'visit','10.116.133.1','2026-02-16 22:22:21'),(28,'visit','10.116.133.1','2026-02-16 22:23:26'),(29,'visit','10.116.133.1','2026-02-16 22:25:17'),(30,'visit','10.116.133.1','2026-02-16 22:25:19'),(31,'query','10.116.133.1','2026-02-16 22:38:03'),(32,'query','10.116.133.1','2026-02-16 22:41:25'),(33,'query','10.116.133.1','2026-02-16 22:52:19'),(34,'query','10.116.133.1','2026-02-16 22:58:31'),(35,'query','10.116.133.1','2026-02-16 23:19:56'),(36,'query','10.116.133.1','2026-02-16 23:21:48'),(37,'query','10.116.133.1','2026-02-16 23:24:02'),(38,'query','10.116.133.1','2026-02-16 23:24:08'),(39,'query','10.116.133.1','2026-02-16 23:24:26'),(40,'query','10.116.133.1','2026-02-16 23:31:48'),(41,'query','10.116.133.1','2026-02-16 23:33:12'),(42,'query','10.116.133.1','2026-02-16 23:33:20'),(43,'query','10.116.133.1','2026-02-16 23:34:54'),(44,'query','10.116.133.1','2026-02-16 23:35:43'),(45,'query','10.116.133.1','2026-02-16 23:37:21'),(46,'query','10.116.133.1','2026-02-16 23:40:55'),(47,'query','10.116.133.1','2026-02-16 23:45:49'),(48,'query','10.116.133.1','2026-02-16 23:55:21'),(49,'query','10.116.133.1','2026-02-16 23:56:17'),(50,'query','10.116.133.1','2026-02-16 23:56:19'),(51,'query','10.116.133.1','2026-02-16 23:56:47'),(52,'query','10.116.133.1','2026-02-16 23:56:50'),(53,'query','10.116.133.1','2026-02-16 23:57:05'),(54,'query','10.90.11.1','2026-02-17 00:51:43'),(55,'query','10.90.11.1','2026-02-17 01:04:42'),(56,'visit','10.90.11.1','2026-02-17 01:05:55'),(57,'visit','10.90.11.1','2026-02-17 01:05:55'),(58,'visit','127.0.0.1','2026-02-17 01:05:56'),(59,'visit','10.90.11.1','2026-02-17 01:05:59'),(60,'visit','127.0.0.1','2026-02-17 01:06:06'),(61,'visit','10.90.11.1','2026-02-17 01:06:07'),(62,'visit','127.0.0.1','2026-02-17 01:06:16'),(63,'visit','127.0.0.1','2026-02-17 01:06:26'),(64,'visit','10.90.11.1','2026-02-17 01:06:26'),(65,'visit','127.0.0.1','2026-02-17 01:06:28'),(66,'visit','127.0.0.1','2026-02-17 01:06:30'),(67,'query','10.90.11.1','2026-02-17 01:06:30'),(68,'visit','127.0.0.1','2026-02-17 01:06:32'),(69,'visit','10.90.11.1','2026-02-17 01:06:35'),(70,'visit','127.0.0.1','2026-02-17 01:06:36'),(71,'visit','127.0.0.1','2026-02-17 01:06:46'),(72,'visit','127.0.0.1','2026-02-17 01:06:52'),(73,'visit','127.0.0.1','2026-02-17 01:06:56'),(74,'visit','127.0.0.1','2026-02-17 01:07:06'),(75,'visit','127.0.0.1','2026-02-17 01:07:16'),(76,'visit','10.90.11.1','2026-02-17 01:07:18'),(77,'visit','10.90.11.1','2026-02-17 01:07:18'),(78,'visit','127.0.0.1','2026-02-17 01:07:26'),(79,'visit','10.90.11.1','2026-02-17 01:07:30'),(80,'visit','127.0.0.1','2026-02-17 01:07:34'),(81,'visit','127.0.0.1','2026-02-17 01:07:36'),(82,'visit','127.0.0.1','2026-02-17 01:07:38'),(83,'visit','10.90.11.1','2026-02-17 01:07:38'),(84,'visit','127.0.0.1','2026-02-17 01:07:40'),(85,'visit','127.0.0.1','2026-02-17 01:07:44'),(86,'visit','127.0.0.1','2026-02-17 01:07:46'),(87,'visit','10.90.11.1','2026-02-17 01:07:48'),(88,'visit','127.0.0.1','2026-02-17 01:07:56'),(89,'visit','127.0.0.1','2026-02-17 01:08:06'),(90,'visit','127.0.0.1','2026-02-17 01:08:08'),(91,'visit','10.90.11.1','2026-02-17 01:08:13'),(92,'visit','10.90.11.1','2026-02-17 01:08:13'),(93,'visit','127.0.0.1','2026-02-17 01:08:16'),(94,'visit','10.90.11.1','2026-02-17 01:08:17'),(95,'visit','127.0.0.1','2026-02-17 01:08:26'),(96,'visit','127.0.0.1','2026-02-17 01:08:28'),(97,'visit','10.90.11.1','2026-02-17 01:08:29'),(98,'visit','127.0.0.1','2026-02-17 01:08:30'),(99,'visit','127.0.0.1','2026-02-17 01:08:32'),(100,'visit','127.0.0.1','2026-02-17 01:08:36'),(101,'visit','127.0.0.1','2026-02-17 01:08:38'),(102,'query','10.90.11.1','2026-02-17 01:08:45'),(103,'visit','127.0.0.1','2026-02-17 01:08:46'),(104,'visit','127.0.0.1','2026-02-17 01:08:56'),(105,'visit','127.0.0.1','2026-02-17 01:08:58'),(106,'visit','10.90.11.1','2026-02-17 01:09:05'),(107,'visit','10.90.11.1','2026-02-17 01:09:05'),(108,'visit','127.0.0.1','2026-02-17 01:09:06'),(109,'visit','127.0.0.1','2026-02-17 01:09:16'),(110,'visit','127.0.0.1','2026-02-17 01:09:26'),(111,'visit','127.0.0.1','2026-02-17 01:09:34'),(112,'visit','127.0.0.1','2026-02-17 01:09:36'),(113,'visit','127.0.0.1','2026-02-17 01:09:38'),(114,'visit','127.0.0.1','2026-02-17 01:09:40'),(115,'visit','127.0.0.1','2026-02-17 01:09:46'),(116,'visit','10.90.11.1','2026-02-17 01:09:47'),(117,'visit','10.90.11.1','2026-02-17 01:09:47'),(118,'visit','10.90.11.1','2026-02-17 01:09:55'),(119,'visit','127.0.0.1','2026-02-17 01:09:56'),(120,'visit','127.0.0.1','2026-02-17 01:10:06'),(121,'visit','127.0.0.1','2026-02-17 01:10:16'),(122,'query','10.90.11.1','2026-02-17 01:10:17'),(123,'visit','127.0.0.1','2026-02-17 01:10:28'),(124,'visit','127.0.0.1','2026-02-17 01:10:34'),(125,'visit','127.0.0.1','2026-02-17 01:10:36'),(126,'visit','127.0.0.1','2026-02-17 01:10:38'),(127,'visit','127.0.0.1','2026-02-17 01:10:42'),(128,'visit','127.0.0.1','2026-02-17 01:10:44'),(129,'visit','127.0.0.1','2026-02-17 01:10:46'),(130,'visit','10.90.11.1','2026-02-17 01:10:46'),(131,'visit','127.0.0.1','2026-02-17 01:10:48'),(132,'visit','127.0.0.1','2026-02-17 01:10:50'),(133,'visit','127.0.0.1','2026-02-17 01:10:58'),(134,'visit','127.0.0.1','2026-02-17 01:11:08'),(135,'visit','127.0.0.1','2026-02-17 01:11:18'),(136,'visit','127.0.0.1','2026-02-17 01:11:28'),(137,'visit','127.0.0.1','2026-02-17 01:11:38'),(138,'visit','127.0.0.1','2026-02-17 01:11:48'),(139,'visit','127.0.0.1','2026-02-17 01:11:58'),(140,'visit','127.0.0.1','2026-02-17 01:12:08'),(141,'visit','127.0.0.1','2026-02-17 01:12:18'),(142,'visit','127.0.0.1','2026-02-17 01:12:28'),(143,'visit','127.0.0.1','2026-02-17 01:12:38'),(144,'visit','127.0.0.1','2026-02-17 01:12:48'),(145,'visit','127.0.0.1','2026-02-17 01:12:58'),(146,'visit','127.0.0.1','2026-02-17 01:13:08'),(147,'visit','127.0.0.1','2026-02-17 01:13:18'),(148,'visit','127.0.0.1','2026-02-17 01:13:28'),(149,'visit','127.0.0.1','2026-02-17 01:13:38'),(150,'visit','127.0.0.1','2026-02-17 01:13:48'),(151,'visit','127.0.0.1','2026-02-17 01:13:58'),(152,'visit','127.0.0.1','2026-02-17 01:14:08'),(153,'visit','127.0.0.1','2026-02-17 01:14:18'),(154,'visit','127.0.0.1','2026-02-17 01:14:28'),(155,'visit','127.0.0.1','2026-02-17 01:14:38'),(156,'visit','127.0.0.1','2026-02-17 01:14:48'),(157,'visit','10.90.11.1','2026-02-17 01:14:57'),(158,'visit','127.0.0.1','2026-02-17 01:14:58'),(159,'visit','127.0.0.1','2026-02-17 01:15:08'),(160,'query','10.90.11.1','2026-02-17 01:15:09'),(161,'visit','127.0.0.1','2026-02-17 01:15:18'),(162,'visit','127.0.0.1','2026-02-17 01:15:28'),(163,'visit','127.0.0.1','2026-02-17 01:15:38'),(164,'visit','10.90.11.1','2026-02-17 01:15:42'),(165,'visit','127.0.0.1','2026-02-17 01:15:48'),(166,'query','10.90.11.1','2026-02-17 01:15:54'),(167,'visit','127.0.0.1','2026-02-17 01:15:58'),(168,'visit','127.0.0.1','2026-02-17 01:16:00'),(169,'visit','10.90.11.1','2026-02-17 01:16:06'),(170,'visit','10.90.11.1','2026-02-17 01:16:07'),(171,'visit','10.90.11.1','2026-02-17 01:16:07'),(172,'visit','127.0.0.1','2026-02-17 01:16:08'),(173,'visit','10.90.11.1','2026-02-17 01:16:13'),(174,'visit','127.0.0.1','2026-02-17 01:16:18'),(175,'visit','127.0.0.1','2026-02-17 01:16:28'),(176,'visit','10.90.11.1','2026-02-17 01:16:32'),(177,'visit','127.0.0.1','2026-02-17 01:16:38'),(178,'visit','127.0.0.1','2026-02-17 01:16:40'),(179,'visit','10.90.11.1','2026-02-17 01:16:44'),(180,'visit','10.90.11.1','2026-02-17 01:16:44'),(181,'visit','127.0.0.1','2026-02-17 01:16:48'),(182,'visit','127.0.0.1','2026-02-17 01:16:58'),(183,'visit','10.90.11.1','2026-02-17 01:17:04'),(184,'visit','127.0.0.1','2026-02-17 01:17:08'),(185,'visit','10.90.11.1','2026-02-17 01:17:10'),(186,'visit','127.0.0.1','2026-02-17 01:17:12'),(187,'visit','127.0.0.1','2026-02-17 01:17:14'),(188,'query','10.90.11.1','2026-02-17 01:17:17'),(189,'visit','127.0.0.1','2026-02-17 01:17:18'),(190,'visit','127.0.0.1','2026-02-17 01:17:20'),(191,'visit','127.0.0.1','2026-02-17 01:17:22'),(192,'visit','127.0.0.1','2026-02-17 01:17:28'),(193,'visit','127.0.0.1','2026-02-17 01:17:30'),(194,'visit','127.0.0.1','2026-02-17 01:17:34'),(195,'visit','127.0.0.1','2026-02-17 01:17:36'),(196,'visit','127.0.0.1','2026-02-17 01:17:38'),(197,'visit','10.90.11.1','2026-02-17 01:17:44'),(198,'visit','10.90.11.1','2026-02-17 01:17:47'),(199,'visit','127.0.0.1','2026-02-17 01:17:48'),(200,'visit','10.90.11.1','2026-02-17 01:17:53'),(201,'visit','10.90.11.1','2026-02-17 01:17:53'),(202,'visit','127.0.0.1','2026-02-17 01:17:58'),(203,'visit','127.0.0.1','2026-02-17 01:18:08'),(204,'visit','127.0.0.1','2026-02-17 01:18:18'),(205,'visit','10.90.11.1','2026-02-17 01:18:20'),(206,'visit','10.90.11.1','2026-02-17 01:18:21'),(207,'visit','127.0.0.1','2026-02-17 01:18:28'),(208,'visit','127.0.0.1','2026-02-17 01:18:38'),(209,'visit','127.0.0.1','2026-02-17 01:18:48'),(210,'visit','127.0.0.1','2026-02-17 01:18:58'),(211,'visit','127.0.0.1','2026-02-17 01:19:00'),(212,'visit','127.0.0.1','2026-02-17 01:19:02'),(213,'visit','127.0.0.1','2026-02-17 01:19:06'),(214,'visit','127.0.0.1','2026-02-17 01:19:08'),(215,'visit','127.0.0.1','2026-02-17 01:19:10'),(216,'visit','10.90.11.1','2026-02-17 01:19:11'),(217,'visit','127.0.0.1','2026-02-17 01:19:12'),(218,'visit','127.0.0.1','2026-02-17 01:19:14'),(219,'visit','127.0.0.1','2026-02-17 01:19:18'),(220,'visit','127.0.0.1','2026-02-17 01:19:20'),(221,'visit','127.0.0.1','2026-02-17 01:19:24'),(222,'query','10.90.11.1','2026-02-17 01:19:25'),(223,'visit','127.0.0.1','2026-02-17 01:19:28'),(224,'visit','127.0.0.1','2026-02-17 01:19:32'),(225,'visit','127.0.0.1','2026-02-17 01:19:38'),(226,'visit','127.0.0.1','2026-02-17 01:19:40'),(227,'visit','127.0.0.1','2026-02-17 01:19:42'),(228,'visit','10.90.11.1','2026-02-17 01:19:48'),(229,'visit','10.90.11.1','2026-02-17 01:19:48'),(230,'visit','127.0.0.1','2026-02-17 01:19:50'),(231,'visit','127.0.0.1','2026-02-17 01:20:00'),(232,'visit','127.0.0.1','2026-02-17 01:20:10'),(233,'visit','127.0.0.1','2026-02-17 01:20:20'),(234,'visit','127.0.0.1','2026-02-17 01:20:30'),(235,'visit','10.90.11.1','2026-02-17 01:20:31'),(236,'query','10.90.11.1','2026-02-17 01:20:37'),(237,'visit','127.0.0.1','2026-02-17 01:20:40'),(238,'visit','127.0.0.1','2026-02-17 01:20:50'),(239,'visit','127.0.0.1','2026-02-17 01:21:00'),(240,'visit','127.0.0.1','2026-02-17 01:21:04'),(241,'visit','10.90.11.1','2026-02-17 01:21:08'),(242,'visit','10.90.11.1','2026-02-17 01:21:08'),(243,'visit','127.0.0.1','2026-02-17 01:21:10'),(244,'visit','127.0.0.1','2026-02-17 01:21:20'),(245,'visit','10.90.11.1','2026-02-17 01:21:21'),(246,'visit','127.0.0.1','2026-02-17 01:21:28'),(247,'query','10.90.11.1','2026-02-17 01:21:29'),(248,'visit','127.0.0.1','2026-02-17 01:21:30'),(249,'visit','127.0.0.1','2026-02-17 01:29:32'),(250,'visit','10.81.98.1','2026-02-17 01:29:43'),(251,'visit','10.81.98.1','2026-02-17 01:29:43'),(252,'visit','10.81.98.1','2026-02-17 01:29:56'),(253,'visit','10.81.98.1','2026-02-17 01:30:06'),(254,'visit','10.81.98.1','2026-02-17 01:30:08'),(255,'visit','10.81.98.1','2026-02-17 01:30:08'),(256,'visit','10.81.98.1','2026-02-17 01:30:08'),(257,'visit','10.81.98.1','2026-02-17 01:33:15'),(258,'visit','10.81.98.1','2026-02-17 01:33:17'),(259,'visit','10.81.98.1','2026-02-17 01:33:17'),(260,'visit','10.81.98.1','2026-02-17 01:33:17'),(261,'query','10.81.98.1','2026-02-17 01:33:19'),(262,'visit','10.81.98.1','2026-02-17 01:36:32'),(263,'visit','10.81.98.1','2026-02-17 01:36:32'),(264,'visit','10.81.98.1','2026-02-17 01:38:36'),(265,'query','10.81.98.1','2026-02-17 01:38:40'),(266,'visit','10.81.98.1','2026-02-17 01:39:57'),(267,'visit','10.81.98.1','2026-02-17 01:39:57'),(268,'visit','10.81.98.1','2026-02-17 01:40:15'),(269,'visit','10.81.98.1','2026-02-17 01:40:54'),(270,'query','10.81.98.1','2026-02-17 01:40:57'),(271,'visit','10.81.98.1','2026-02-17 01:40:57'),(272,'visit','10.81.98.1','2026-02-17 01:40:57'),(273,'visit','10.81.98.1','2026-02-17 01:42:11'),(274,'visit','10.81.98.1','2026-02-17 01:42:11'),(275,'visit','10.81.98.1','2026-02-17 01:42:18'),(276,'visit','10.81.98.1','2026-02-17 01:43:09'),(277,'query','10.81.98.1','2026-02-17 01:43:13'),(278,'visit','10.81.98.1','2026-02-17 01:43:55'),(279,'visit','10.81.98.1','2026-02-17 01:44:21'),(280,'visit','10.81.98.1','2026-02-17 01:44:21'),(281,'visit','10.81.98.1','2026-02-17 01:44:26'),(282,'visit','10.81.98.1','2026-02-17 01:44:39'),(283,'visit','10.81.98.1','2026-02-17 01:44:51'),(284,'visit','10.81.98.1','2026-02-17 01:45:25'),(285,'visit','10.81.98.1','2026-02-17 01:46:22'),(286,'visit','10.81.98.1','2026-02-17 01:46:28'),(287,'visit','10.81.98.1','2026-02-17 01:46:28'),(288,'visit','10.81.98.1','2026-02-17 01:46:57'),(289,'visit','10.81.98.1','2026-02-17 01:47:09'),(290,'visit','10.81.98.1','2026-02-17 01:48:26'),(291,'visit','10.81.98.1','2026-02-17 01:50:36'),(292,'visit','10.81.98.1','2026-02-17 01:51:49'),(293,'visit','10.81.98.1','2026-02-17 01:51:58'),(294,'visit','10.81.98.1','2026-02-17 01:52:01'),(295,'visit','10.81.98.1','2026-02-17 01:56:36'),(296,'query','10.81.98.1','2026-02-17 01:56:43'),(297,'visit','10.81.98.1','2026-02-17 02:03:59'),(298,'visit','10.81.98.1','2026-02-17 02:03:59'),(299,'visit','10.81.98.1','2026-02-17 02:03:59'),(300,'visit','10.81.98.1','2026-02-17 02:04:49'),(301,'visit','10.81.98.1','2026-02-17 02:04:49'),(302,'visit','10.81.98.1','2026-02-17 02:04:49'),(303,'visit','10.81.98.1','2026-02-17 02:05:13'),(304,'visit','10.81.98.1','2026-02-17 02:05:37'),(305,'visit','10.81.98.1','2026-02-17 02:06:18'),(306,'visit','10.81.98.1','2026-02-17 02:06:18'),(307,'visit','10.81.98.1','2026-02-17 02:06:18'),(308,'visit','10.81.98.1','2026-02-17 02:06:53'),(309,'visit','10.81.98.1','2026-02-17 02:07:03'),(310,'visit','10.81.98.1','2026-02-17 02:07:03'),(311,'visit','10.81.98.1','2026-02-17 02:07:03'),(312,'visit','10.81.98.1','2026-02-17 02:07:31'),(313,'visit','10.81.98.1','2026-02-17 02:08:02'),(314,'visit','10.81.98.1','2026-02-17 02:08:02'),(315,'visit','10.81.98.1','2026-02-17 02:08:02'),(316,'visit','10.81.98.1','2026-02-17 02:08:06'),(317,'visit','10.81.98.1','2026-02-17 02:08:29'),(318,'visit','10.81.98.1','2026-02-17 02:08:59'),(319,'visit','10.81.98.1','2026-02-17 02:08:59'),(320,'visit','10.81.98.1','2026-02-17 02:08:59'),(321,'visit','10.81.98.1','2026-02-17 02:09:00'),(322,'query','10.81.98.1','2026-02-17 02:09:05'),(323,'query','10.81.98.1','2026-02-17 02:09:54'),(324,'visit','10.81.98.1','2026-02-17 02:10:11'),(325,'query','10.81.98.1','2026-02-17 02:10:15'),(326,'visit','10.81.98.1','2026-02-17 02:11:04'),(327,'query','10.81.98.1','2026-02-17 02:11:08'),(328,'visit','10.81.98.1','2026-02-17 02:13:02'),(329,'visit','10.81.98.1','2026-02-17 02:14:45'),(330,'visit','127.0.0.1','2026-02-17 02:45:32'),(331,'visit','127.0.0.1','2026-02-17 02:45:34'),(332,'visit','127.0.0.1','2026-02-17 02:45:36'),(333,'visit','10.186.12.1','2026-02-17 02:45:44'),(334,'visit','10.186.12.1','2026-02-17 02:45:44'),(335,'visit','10.186.12.1','2026-02-17 02:45:45'),(336,'visit','127.0.0.1','2026-02-17 02:45:46'),(337,'visit','10.186.12.1','2026-02-17 02:45:51'),(338,'visit','10.186.12.1','2026-02-17 02:45:53'),(339,'visit','10.186.12.1','2026-02-17 02:45:53'),(340,'visit','10.186.12.1','2026-02-17 02:45:54'),(341,'visit','127.0.0.1','2026-02-17 02:45:56'),(342,'visit','127.0.0.1','2026-02-17 02:46:06'),(343,'visit','127.0.0.1','2026-02-17 02:46:08'),(344,'visit','127.0.0.1','2026-02-17 02:46:10'),(345,'visit','127.0.0.1','2026-02-17 02:46:12'),(346,'visit','127.0.0.1','2026-02-17 02:46:14'),(347,'visit','127.0.0.1','2026-02-17 02:46:16'),(348,'visit','127.0.0.1','2026-02-17 02:46:26'),(349,'visit','127.0.0.1','2026-02-17 02:46:36'),(350,'visit','127.0.0.1','2026-02-17 02:46:46'),(351,'visit','127.0.0.1','2026-02-17 02:46:56'),(352,'visit','10.186.12.1','2026-02-17 02:46:58'),(353,'visit','10.186.12.1','2026-02-17 02:47:00'),(354,'visit','10.186.12.1','2026-02-17 02:47:00'),(355,'visit','10.186.12.1','2026-02-17 02:47:00'),(356,'query','10.186.12.1','2026-02-17 02:47:02'),(357,'visit','127.0.0.1','2026-02-17 02:47:06'),(358,'visit','127.0.0.1','2026-02-17 02:47:16'),(359,'visit','127.0.0.1','2026-02-17 02:47:26'),(360,'visit','127.0.0.1','2026-02-17 02:47:28'),(361,'visit','127.0.0.1','2026-02-17 02:47:30'),(362,'visit','127.0.0.1','2026-02-17 02:47:34'),(363,'visit','127.0.0.1','2026-02-17 02:47:36'),(364,'visit','127.0.0.1','2026-02-17 02:47:38'),(365,'visit','127.0.0.1','2026-02-17 02:47:40'),(366,'visit','127.0.0.1','2026-02-17 02:47:42'),(367,'visit','127.0.0.1','2026-02-17 02:47:44'),(368,'visit','127.0.0.1','2026-02-17 02:47:46'),(369,'visit','127.0.0.1','2026-02-17 02:47:50'),(370,'visit','127.0.0.1','2026-02-17 02:47:52'),(371,'visit','127.0.0.1','2026-02-17 02:47:56'),(372,'visit','127.0.0.1','2026-02-17 02:48:00'),(373,'visit','127.0.0.1','2026-02-17 02:48:02'),(374,'visit','127.0.0.1','2026-02-17 02:48:04'),(375,'visit','127.0.0.1','2026-02-17 02:48:06'),(376,'visit','127.0.0.1','2026-02-17 02:48:08'),(377,'visit','127.0.0.1','2026-02-17 02:48:10'),(378,'visit','127.0.0.1','2026-02-17 02:48:12'),(379,'visit','127.0.0.1','2026-02-17 02:48:16'),(380,'visit','127.0.0.1','2026-02-17 02:48:18'),(381,'visit','127.0.0.1','2026-02-17 02:48:20'),(382,'visit','127.0.0.1','2026-02-17 02:48:24'),(383,'visit','127.0.0.1','2026-02-17 02:48:26'),(384,'visit','127.0.0.1','2026-02-17 02:48:28'),(385,'visit','127.0.0.1','2026-02-17 02:48:30'),(386,'visit','127.0.0.1','2026-02-17 02:48:34'),(387,'visit','127.0.0.1','2026-02-17 02:48:36'),(388,'visit','127.0.0.1','2026-02-17 02:48:38'),(389,'visit','127.0.0.1','2026-02-17 02:48:44'),(390,'visit','127.0.0.1','2026-02-17 02:48:46'),(391,'visit','10.186.12.1','2026-02-17 02:48:54'),(392,'visit','10.186.12.1','2026-02-17 02:48:54'),(393,'visit','10.186.12.1','2026-02-17 02:48:55'),(394,'visit','127.0.0.1','2026-02-17 02:48:56'),(395,'visit','127.0.0.1','2026-02-17 02:49:06'),(396,'visit','127.0.0.1','2026-02-17 02:49:16'),(397,'visit','10.186.12.1','2026-02-17 02:49:16'),(398,'visit','127.0.0.1','2026-02-17 02:49:26'),(399,'visit','10.186.12.1','2026-02-17 02:49:33'),(400,'visit','127.0.0.1','2026-02-17 02:49:36'),(401,'visit','127.0.0.1','2026-02-17 02:49:40'),(402,'visit','127.0.0.1','2026-02-17 02:49:42'),(403,'visit','127.0.0.1','2026-02-17 02:49:46'),(404,'visit','127.0.0.1','2026-02-17 02:49:56'),(405,'visit','127.0.0.1','2026-02-17 02:50:06'),(406,'visit','127.0.0.1','2026-02-17 02:50:12'),(407,'visit','127.0.0.1','2026-02-17 02:50:16'),(408,'visit','10.186.12.1','2026-02-17 02:50:17'),(409,'visit','127.0.0.1','2026-02-17 02:50:20'),(410,'visit','10.186.12.1','2026-02-17 02:50:24'),(411,'visit','10.186.12.1','2026-02-17 02:50:24'),(412,'visit','10.186.12.1','2026-02-17 02:50:24'),(413,'visit','127.0.0.1','2026-02-17 02:50:26'),(414,'visit','127.0.0.1','2026-02-17 02:50:36'),(415,'visit','127.0.0.1','2026-02-17 02:50:46'),(416,'visit','127.0.0.1','2026-02-17 02:50:56'),(417,'visit','127.0.0.1','2026-02-17 02:51:06'),(418,'visit','127.0.0.1','2026-02-17 02:51:16'),(419,'visit','127.0.0.1','2026-02-17 02:51:26'),(420,'visit','127.0.0.1','2026-02-17 02:51:36'),(421,'visit','127.0.0.1','2026-02-17 02:51:46'),(422,'visit','127.0.0.1','2026-02-17 02:51:50'),(423,'visit','10.186.12.1','2026-02-17 02:51:52'),(424,'visit','127.0.0.1','2026-02-17 02:51:56'),(425,'visit','10.186.12.1','2026-02-17 02:51:57'),(426,'query','10.186.12.1','2026-02-17 02:52:01'),(427,'visit','127.0.0.1','2026-02-17 02:52:06'),(428,'visit','127.0.0.1','2026-02-17 02:52:16'),(429,'visit','127.0.0.1','2026-02-17 02:52:24'),(430,'visit','127.0.0.1','2026-02-17 02:52:26'),(431,'visit','10.186.12.1','2026-02-17 02:52:30'),(432,'visit','10.186.12.1','2026-02-17 02:52:32'),(433,'visit','10.186.12.1','2026-02-17 02:52:32'),(434,'visit','10.186.12.1','2026-02-17 02:52:32'),(435,'visit','127.0.0.1','2026-02-17 02:52:36'),(436,'visit','127.0.0.1','2026-02-17 02:52:46'),(437,'visit','127.0.0.1','2026-02-17 02:52:56'),(438,'visit','127.0.0.1','2026-02-17 02:53:06'),(439,'visit','127.0.0.1','2026-02-17 02:53:16'),(440,'visit','127.0.0.1','2026-02-17 02:53:26'),(441,'visit','10.186.12.1','2026-02-17 02:53:30'),(442,'visit','127.0.0.1','2026-02-17 02:53:36'),(443,'visit','127.0.0.1','2026-02-17 02:53:46'),(444,'visit','127.0.0.1','2026-02-17 02:53:56'),(445,'visit','127.0.0.1','2026-02-17 02:54:06'),(446,'visit','127.0.0.1','2026-02-17 02:54:16'),(447,'visit','127.0.0.1','2026-02-17 02:54:26'),(448,'visit','127.0.0.1','2026-02-17 02:54:38'),(449,'visit','127.0.0.1','2026-02-17 02:54:46'),(450,'visit','127.0.0.1','2026-02-17 02:54:48'),(451,'visit','127.0.0.1','2026-02-17 02:54:52'),(452,'visit','127.0.0.1','2026-02-17 02:54:58'),(453,'visit','127.0.0.1','2026-02-17 02:55:04'),(454,'visit','127.0.0.1','2026-02-17 02:55:06'),(455,'visit','127.0.0.1','2026-02-17 02:55:08'),(456,'visit','127.0.0.1','2026-02-17 02:55:14'),(457,'visit','127.0.0.1','2026-02-17 02:55:18'),(458,'visit','127.0.0.1','2026-02-17 02:55:20'),(459,'visit','127.0.0.1','2026-02-17 02:55:28'),(460,'visit','127.0.0.1','2026-02-17 02:55:30'),(461,'visit','127.0.0.1','2026-02-17 02:55:32'),(462,'visit','127.0.0.1','2026-02-17 02:55:34'),(463,'visit','10.186.12.1','2026-02-17 02:55:38'),(464,'visit','127.0.0.1','2026-02-17 02:55:38'),(465,'visit','127.0.0.1','2026-02-17 02:55:48'),(466,'visit','127.0.0.1','2026-02-17 02:55:52'),(467,'visit','127.0.0.1','2026-02-17 02:55:56'),(468,'visit','127.0.0.1','2026-02-17 02:55:58'),(469,'visit','127.0.0.1','2026-02-17 02:56:00'),(470,'visit','127.0.0.1','2026-02-17 02:56:04'),(471,'visit','127.0.0.1','2026-02-17 02:56:08'),(472,'visit','127.0.0.1','2026-02-17 02:56:10'),(473,'visit','10.186.12.1','2026-02-17 02:56:15'),(474,'visit','10.186.12.1','2026-02-17 02:56:15'),(475,'visit','10.186.12.1','2026-02-17 02:56:15'),(476,'visit','127.0.0.1','2026-02-17 02:56:16'),(477,'visit','127.0.0.1','2026-02-17 02:56:18'),(478,'visit','127.0.0.1','2026-02-17 02:56:28'),(479,'visit','127.0.0.1','2026-02-17 02:56:38'),(480,'visit','10.186.12.1','2026-02-17 02:56:47'),(481,'visit','127.0.0.1','2026-02-17 02:56:48'),(482,'visit','127.0.0.1','2026-02-17 02:56:58'),(483,'visit','127.0.0.1','2026-02-17 02:57:08'),(484,'visit','127.0.0.1','2026-02-17 02:57:18'),(485,'visit','127.0.0.1','2026-02-17 02:57:26'),(486,'visit','127.0.0.1','2026-02-17 02:57:28'),(487,'visit','10.186.12.1','2026-02-17 02:57:30'),(488,'visit','127.0.0.1','2026-02-17 02:57:38'),(489,'visit','127.0.0.1','2026-02-17 02:57:42'),(490,'visit','127.0.0.1','2026-02-17 02:57:48'),(491,'visit','127.0.0.1','2026-02-17 02:57:58'),(492,'visit','127.0.0.1','2026-02-17 02:58:08'),(493,'visit','127.0.0.1','2026-02-17 02:58:18'),(494,'visit','127.0.0.1','2026-02-17 02:58:28'),(495,'visit','127.0.0.1','2026-02-17 02:58:38'),(496,'visit','127.0.0.1','2026-02-17 02:58:46'),(497,'visit','127.0.0.1','2026-02-17 02:58:48'),(498,'visit','127.0.0.1','2026-02-17 02:58:50'),(499,'visit','10.186.12.1','2026-02-17 02:58:54'),(500,'visit','127.0.0.1','2026-02-17 02:58:54'),(501,'visit','10.186.12.1','2026-02-17 02:58:58'),(502,'visit','127.0.0.1','2026-02-17 02:58:58'),(503,'visit','127.0.0.1','2026-02-17 02:59:08'),(504,'visit','127.0.0.1','2026-02-17 02:59:18'),(505,'visit','127.0.0.1','2026-02-17 02:59:28'),(506,'visit','127.0.0.1','2026-02-17 02:59:30'),(507,'visit','127.0.0.1','2026-02-17 02:59:34'),(508,'visit','127.0.0.1','2026-02-17 02:59:36'),(509,'visit','127.0.0.1','2026-02-17 02:59:38'),(510,'visit','127.0.0.1','2026-02-17 02:59:40'),(511,'visit','10.186.12.1','2026-02-17 02:59:40'),(512,'visit','10.186.12.1','2026-02-17 02:59:40'),(513,'visit','10.186.12.1','2026-02-17 02:59:40'),(514,'visit','127.0.0.1','2026-02-17 02:59:42'),(515,'visit','127.0.0.1','2026-02-17 02:59:48'),(516,'visit','127.0.0.1','2026-02-17 02:59:58'),(517,'visit','127.0.0.1','2026-02-17 03:00:08'),(518,'visit','127.0.0.1','2026-02-17 03:00:18'),(519,'visit','127.0.0.1','2026-02-17 03:00:28'),(520,'visit','10.186.12.1','2026-02-17 03:00:29'),(521,'visit','127.0.0.1','2026-02-17 03:00:34'),(522,'visit','127.0.0.1','2026-02-17 03:00:38'),(523,'visit','127.0.0.1','2026-02-17 03:00:48'),(524,'visit','127.0.0.1','2026-02-17 03:00:58'),(525,'visit','127.0.0.1','2026-02-17 03:01:04'),(526,'visit','127.0.0.1','2026-02-17 03:01:08'),(527,'visit','127.0.0.1','2026-02-17 03:01:10'),(528,'visit','127.0.0.1','2026-02-17 03:01:14'),(529,'visit','127.0.0.1','2026-02-17 03:01:18'),(530,'visit','10.186.12.1','2026-02-17 03:01:19'),(531,'visit','10.186.12.1','2026-02-17 03:01:19'),(532,'visit','10.186.12.1','2026-02-17 03:01:20'),(533,'visit','127.0.0.1','2026-02-17 03:01:20'),(534,'visit','127.0.0.1','2026-02-17 03:01:28'),(535,'visit','127.0.0.1','2026-02-17 03:01:32'),(536,'visit','127.0.0.1','2026-02-17 03:01:36'),(537,'visit','127.0.0.1','2026-02-17 03:01:38'),(538,'visit','127.0.0.1','2026-02-17 03:01:42'),(539,'visit','127.0.0.1','2026-02-17 03:01:48'),(540,'visit','127.0.0.1','2026-02-17 03:01:58'),(541,'visit','127.0.0.1','2026-02-17 03:02:08'),(542,'visit','127.0.0.1','2026-02-17 03:02:18'),(543,'visit','127.0.0.1','2026-02-17 03:02:28'),(544,'visit','127.0.0.1','2026-02-17 03:02:30'),(545,'visit','127.0.0.1','2026-02-17 03:02:32'),(546,'visit','127.0.0.1','2026-02-17 03:02:36'),(547,'visit','127.0.0.1','2026-02-17 03:02:38'),(548,'visit','127.0.0.1','2026-02-17 03:02:48'),(549,'visit','127.0.0.1','2026-02-17 03:02:58'),(550,'visit','127.0.0.1','2026-02-17 03:03:08'),(551,'visit','127.0.0.1','2026-02-17 03:03:12'),(552,'visit','127.0.0.1','2026-02-17 03:03:14'),(553,'visit','127.0.0.1','2026-02-17 03:03:18'),(554,'visit','127.0.0.1','2026-02-17 03:03:30'),(555,'visit','127.0.0.1','2026-02-17 03:03:36'),(556,'visit','127.0.0.1','2026-02-17 03:03:40'),(557,'visit','127.0.0.1','2026-02-17 03:03:44'),(558,'visit','127.0.0.1','2026-02-17 03:03:48'),(559,'visit','127.0.0.1','2026-02-17 03:03:50'),(560,'visit','127.0.0.1','2026-02-17 03:03:54'),(561,'visit','127.0.0.1','2026-02-17 03:04:00'),(562,'visit','127.0.0.1','2026-02-17 03:04:10'),(563,'visit','127.0.0.1','2026-02-17 03:04:20'),(564,'visit','127.0.0.1','2026-02-17 03:04:26'),(565,'visit','127.0.0.1','2026-02-17 03:04:30'),(566,'visit','127.0.0.1','2026-02-17 03:04:34'),(567,'visit','127.0.0.1','2026-02-17 03:04:36'),(568,'visit','127.0.0.1','2026-02-17 03:04:40'),(569,'visit','127.0.0.1','2026-02-17 03:04:42'),(570,'visit','127.0.0.1','2026-02-17 03:04:46'),(571,'visit','127.0.0.1','2026-02-17 03:04:50'),(572,'visit','10.186.12.1','2026-02-17 03:04:51'),(573,'visit','10.186.12.1','2026-02-17 03:04:51'),(574,'visit','10.186.12.1','2026-02-17 03:04:52'),(575,'visit','127.0.0.1','2026-02-17 03:04:52'),(576,'visit','127.0.0.1','2026-02-17 03:05:00'),(577,'visit','127.0.0.1','2026-02-17 03:05:10'),(578,'visit','127.0.0.1','2026-02-17 03:05:20'),(579,'visit','127.0.0.1','2026-02-17 03:05:30'),(580,'visit','10.186.12.1','2026-02-17 03:05:34'),(581,'visit','127.0.0.1','2026-02-17 03:05:40'),(582,'visit','127.0.0.1','2026-02-17 03:05:50'),(583,'visit','127.0.0.1','2026-02-17 03:06:00'),(584,'visit','127.0.0.1','2026-02-17 03:06:10'),(585,'visit','127.0.0.1','2026-02-17 03:06:20'),(586,'visit','127.0.0.1','2026-02-17 03:06:22'),(587,'visit','127.0.0.1','2026-02-17 03:06:28'),(588,'visit','127.0.0.1','2026-02-17 03:06:30'),(589,'visit','127.0.0.1','2026-02-17 03:06:36'),(590,'visit','127.0.0.1','2026-02-17 03:06:38'),(591,'visit','127.0.0.1','2026-02-17 03:06:40'),(592,'visit','127.0.0.1','2026-02-17 03:06:44'),(593,'visit','127.0.0.1','2026-02-17 03:06:46'),(594,'visit','127.0.0.1','2026-02-17 03:06:50'),(595,'visit','127.0.0.1','2026-02-17 03:06:56'),(596,'visit','127.0.0.1','2026-02-17 03:06:58'),(597,'visit','127.0.0.1','2026-02-17 03:07:00'),(598,'visit','127.0.0.1','2026-02-17 03:07:04'),(599,'visit','127.0.0.1','2026-02-17 03:07:08'),(600,'visit','127.0.0.1','2026-02-17 03:07:10'),(601,'visit','127.0.0.1','2026-02-17 03:07:12'),(602,'visit','127.0.0.1','2026-02-17 03:07:14'),(603,'visit','127.0.0.1','2026-02-17 03:07:16'),(604,'visit','127.0.0.1','2026-02-17 03:07:20'),(605,'visit','127.0.0.1','2026-02-17 03:07:26'),(606,'visit','127.0.0.1','2026-02-17 03:07:30'),(607,'visit','127.0.0.1','2026-02-17 03:07:32'),(608,'visit','127.0.0.1','2026-02-17 03:07:36'),(609,'visit','127.0.0.1','2026-02-17 03:07:38'),(610,'visit','127.0.0.1','2026-02-17 03:07:40'),(611,'visit','127.0.0.1','2026-02-17 03:07:42'),(612,'visit','127.0.0.1','2026-02-17 03:07:44'),(613,'visit','127.0.0.1','2026-02-17 03:07:46'),(614,'visit','127.0.0.1','2026-02-17 03:07:48'),(615,'visit','127.0.0.1','2026-02-17 03:07:50'),(616,'visit','127.0.0.1','2026-02-17 03:07:52'),(617,'visit','127.0.0.1','2026-02-17 03:07:56'),(618,'visit','127.0.0.1','2026-02-17 03:08:00'),(619,'visit','127.0.0.1','2026-02-17 03:08:02'),(620,'visit','127.0.0.1','2026-02-17 03:08:04'),(621,'visit','127.0.0.1','2026-02-17 03:08:08'),(622,'visit','127.0.0.1','2026-02-17 03:08:10'),(623,'visit','127.0.0.1','2026-02-17 03:08:14'),(624,'visit','127.0.0.1','2026-02-17 03:08:20'),(625,'visit','127.0.0.1','2026-02-17 03:08:22'),(626,'visit','127.0.0.1','2026-02-17 03:08:30'),(627,'visit','127.0.0.1','2026-02-17 03:08:32'),(628,'visit','127.0.0.1','2026-02-17 03:08:40'),(629,'visit','127.0.0.1','2026-02-17 03:08:50'),(630,'visit','10.186.12.1','2026-02-17 03:08:57'),(631,'visit','127.0.0.1','2026-02-17 03:09:00'),(632,'visit','127.0.0.1','2026-02-17 03:09:02'),(633,'visit','127.0.0.1','2026-02-17 03:09:08'),(634,'visit','127.0.0.1','2026-02-17 03:09:10'),(635,'visit','127.0.0.1','2026-02-17 03:09:20'),(636,'visit','127.0.0.1','2026-02-17 03:09:30'),(637,'visit','127.0.0.1','2026-02-17 03:09:40'),(638,'visit','127.0.0.1','2026-02-17 03:09:50'),(639,'visit','127.0.0.1','2026-02-17 03:10:00'),(640,'visit','127.0.0.1','2026-02-17 03:10:10'),(641,'visit','127.0.0.1','2026-02-17 03:10:20'),(642,'visit','127.0.0.1','2026-02-17 03:10:30'),(643,'visit','127.0.0.1','2026-02-17 03:10:40'),(644,'visit','127.0.0.1','2026-02-17 03:10:50'),(645,'visit','127.0.0.1','2026-02-17 03:11:00'),(646,'visit','127.0.0.1','2026-02-17 03:11:10'),(647,'visit','127.0.0.1','2026-02-17 03:11:20'),(648,'visit','127.0.0.1','2026-02-17 03:11:30'),(649,'visit','127.0.0.1','2026-02-17 03:11:40'),(650,'visit','127.0.0.1','2026-02-17 03:11:50'),(651,'visit','127.0.0.1','2026-02-17 03:12:00'),(652,'visit','127.0.0.1','2026-02-17 03:12:10'),(653,'visit','127.0.0.1','2026-02-17 03:12:22'),(654,'visit','127.0.0.1','2026-02-17 03:12:32'),(655,'visit','127.0.0.1','2026-02-17 03:12:42'),(656,'visit','127.0.0.1','2026-02-17 03:12:52'),(657,'visit','127.0.0.1','2026-02-17 03:13:02'),(658,'visit','127.0.0.1','2026-02-17 03:13:12'),(659,'visit','127.0.0.1','2026-02-17 03:13:22'),(660,'visit','127.0.0.1','2026-02-17 03:13:32'),(661,'visit','127.0.0.1','2026-02-17 03:13:42'),(662,'visit','127.0.0.1','2026-02-17 03:13:52'),(663,'visit','127.0.0.1','2026-02-17 03:14:02'),(664,'visit','127.0.0.1','2026-02-17 03:14:12'),(665,'visit','127.0.0.1','2026-02-17 03:14:22'),(666,'visit','127.0.0.1','2026-02-17 03:14:32'),(667,'visit','127.0.0.1','2026-02-17 03:14:42'),(668,'visit','127.0.0.1','2026-02-17 03:14:52'),(669,'visit','127.0.0.1','2026-02-17 03:15:02'),(670,'visit','127.0.0.1','2026-02-17 03:15:12'),(671,'visit','127.0.0.1','2026-02-17 03:15:22'),(672,'visit','127.0.0.1','2026-02-17 03:15:32'),(673,'visit','127.0.0.1','2026-02-17 03:15:42'),(674,'visit','127.0.0.1','2026-02-17 03:15:52'),(675,'visit','127.0.0.1','2026-02-17 03:16:02'),(676,'visit','127.0.0.1','2026-02-17 03:16:10'),(677,'visit','127.0.0.1','2026-02-17 03:16:12'),(678,'visit','127.0.0.1','2026-02-17 03:56:02'),(679,'visit','10.235.190.1','2026-02-17 03:56:17'),(680,'visit','10.235.190.1','2026-02-17 03:56:17'),(681,'visit','10.235.190.1','2026-02-17 03:56:17'),(682,'visit','10.235.190.1','2026-02-17 03:59:45'),(683,'visit','10.235.190.1','2026-02-17 04:04:21'),(684,'visit','10.235.190.1','2026-02-17 04:06:00'),(685,'visit','127.0.0.1','2026-02-17 04:10:49'),(686,'visit','10.235.190.1','2026-02-17 04:10:59'),(687,'visit','10.235.190.1','2026-02-17 04:10:59'),(688,'visit','10.235.190.1','2026-02-17 04:10:59'),(689,'visit','10.235.190.1','2026-02-17 04:14:22'),(690,'visit','10.235.190.1','2026-02-17 04:14:40'),(691,'visit','10.235.190.1','2026-02-17 04:15:07'),(692,'visit','10.235.190.1','2026-02-17 04:15:26'),(693,'visit','10.235.190.1','2026-02-17 04:15:40'),(694,'visit','10.235.190.1','2026-02-17 04:17:22'),(695,'visit','10.235.190.1','2026-02-17 04:19:10'),(696,'query','10.235.190.1','2026-02-17 04:19:15'),(697,'visit','10.235.190.1','2026-02-17 04:19:32'),(698,'visit','10.235.190.1','2026-02-17 04:19:46'),(699,'visit','10.235.190.1','2026-02-17 04:20:05'),(700,'visit','10.235.190.1','2026-02-17 04:20:30'),(701,'visit','10.235.190.1','2026-02-17 04:24:31'),(702,'visit','10.235.190.1','2026-02-17 04:24:31'),(703,'visit','10.235.190.1','2026-02-17 04:24:32'),(704,'visit','10.219.196.1','2026-02-17 04:50:09'),(705,'visit','127.0.0.1','2026-02-17 06:35:00'),(706,'visit','10.164.193.1','2026-02-17 06:35:14'),(707,'visit','10.164.193.1','2026-02-17 06:35:14'),(708,'visit','10.164.193.1','2026-02-17 06:35:14'),(709,'visit','10.164.193.1','2026-02-17 06:36:27'),(710,'visit','127.0.0.1','2026-02-17 06:39:13'),(711,'visit','10.164.193.1','2026-02-17 06:39:21'),(712,'visit','10.164.193.1','2026-02-17 06:39:21'),(713,'visit','10.164.193.1','2026-02-17 06:39:21'),(714,'visit','10.164.193.1','2026-02-17 06:39:27'),(715,'visit','10.164.193.1','2026-02-17 06:41:18'),(716,'visit','10.164.193.1','2026-02-17 06:42:39'),(717,'visit','10.164.193.1','2026-02-17 06:42:39'),(718,'visit','10.164.193.1','2026-02-17 06:42:40'),(719,'visit','10.164.193.1','2026-02-17 06:44:05'),(720,'visit','10.164.193.1','2026-02-17 06:44:24'),(721,'visit','10.164.193.1','2026-02-17 06:44:26'),(722,'visit','10.164.193.1','2026-02-17 06:44:26'),(723,'visit','10.164.193.1','2026-02-17 06:44:26'),(724,'visit','10.164.193.1','2026-02-17 06:45:09'),(725,'visit','10.164.193.1','2026-02-17 06:47:27'),(726,'visit','10.164.193.1','2026-02-17 06:47:27'),(727,'visit','10.164.193.1','2026-02-17 06:47:28'),(728,'visit','10.164.193.1','2026-02-17 06:48:46'),(729,'visit','10.164.193.1','2026-02-17 06:49:01'),(730,'visit','10.164.193.1','2026-02-17 06:49:58'),(731,'visit','10.164.193.1','2026-02-17 06:49:58'),(732,'visit','10.164.193.1','2026-02-17 06:49:58'),(733,'visit','10.164.193.1','2026-02-17 06:56:02'),(734,'visit','10.164.193.1','2026-02-17 06:56:02'),(735,'visit','10.164.193.1','2026-02-17 06:56:02'),(736,'visit','10.164.193.1','2026-02-17 06:56:43'),(737,'visit','10.164.193.1','2026-02-17 06:56:43'),(738,'visit','10.164.193.1','2026-02-17 06:56:43'),(739,'visit','10.164.193.1','2026-02-17 06:58:38'),(740,'visit','10.107.24.1','2026-02-18 00:16:20'),(741,'visit','10.107.24.1','2026-02-18 00:16:20'),(742,'visit','10.107.24.1','2026-02-18 00:17:40'),(743,'visit','10.107.24.1','2026-02-18 00:17:43'),(744,'visit','10.107.24.1','2026-02-18 00:17:43'),(745,'visit','10.107.24.1','2026-02-18 00:17:43'),(746,'visit','127.0.0.1','2026-02-18 21:53:17'),(747,'visit','127.0.0.1','2026-02-18 21:53:17'),(748,'visit','127.0.0.1','2026-02-18 21:53:17'),(749,'visit','127.0.0.1','2026-02-18 21:53:17'),(750,'visit','10.87.241.1','2026-02-18 21:53:26'),(751,'visit','10.87.241.1','2026-02-18 21:53:26'),(752,'visit','10.87.241.1','2026-02-18 21:53:34'),(753,'visit','10.190.166.1','2026-02-18 22:22:05'),(754,'visit','10.190.166.1','2026-02-18 22:22:05'),(755,'visit','10.190.166.1','2026-02-18 22:22:24'),(756,'visit','10.190.166.1','2026-02-18 22:22:26'),(757,'visit','10.190.166.1','2026-02-18 22:22:26'),(758,'visit','10.190.166.1','2026-02-18 22:22:27'),(759,'visit','10.190.166.1','2026-02-18 22:32:19'),(760,'visit','127.0.0.1','2026-02-18 22:51:37'),(761,'visit','10.202.7.1','2026-02-18 22:53:34'),(762,'visit','10.202.7.1','2026-02-18 22:53:34'),(763,'visit','10.139.180.1','2026-02-18 23:32:24'),(764,'visit','127.0.0.1','2026-02-18 23:34:25'),(765,'visit','10.139.180.1','2026-02-18 23:34:34'),(766,'visit','10.139.180.1','2026-02-18 23:34:34'),(767,'visit','127.0.0.1','2026-02-18 23:35:33'),(768,'visit','10.139.180.1','2026-02-18 23:35:33'),(769,'visit','10.139.180.1','2026-02-18 23:35:43'),(770,'visit','10.139.180.1','2026-02-18 23:35:43'),(771,'visit','10.139.180.1','2026-02-18 23:36:24'),(772,'visit','10.139.180.1','2026-02-18 23:38:43'),(773,'visit','10.139.180.1','2026-02-18 23:38:43'),(774,'visit','10.139.180.1','2026-02-18 23:39:06'),(775,'visit','10.139.180.1','2026-02-18 23:40:56'),(776,'visit','10.139.180.1','2026-02-18 23:40:56'),(777,'visit','10.182.139.1','2026-02-19 00:02:19'),(778,'visit','10.182.139.1','2026-02-19 00:03:23'),(779,'visit','10.182.139.1','2026-02-19 00:07:30'),(780,'visit','10.182.139.1','2026-02-19 00:07:30'),(781,'visit','10.182.139.1','2026-02-19 00:10:35');
/*!40000 ALTER TABLE `statistics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `statuses`
--

DROP TABLE IF EXISTS `statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `statuses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status_name` varchar(100) NOT NULL,
  `summary` text DEFAULT NULL,
  `status_color` varchar(20) DEFAULT '#6c757d',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `show_received_date` tinyint(1) DEFAULT 0,
  `show_sent_to_embassy_date` tinyint(1) DEFAULT 0,
  `show_embassy_exit_date` tinyint(1) DEFAULT 0,
  `show_transport_delivery_date` tinyint(1) DEFAULT 0,
  `show_delivery_date` tinyint(1) DEFAULT 0,
  `show_cancellation_date` tinyint(1) DEFAULT 0,
  `show_summary` tinyint(1) DEFAULT 1,
  `show_office_name` tinyint(1) DEFAULT 0,
  `show_visa_number` tinyint(1) DEFAULT 0,
  `show_visa_issue_date` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `statuses`
--

LOCK TABLES `statuses` WRITE;
/*!40000 ALTER TABLE `statuses` DISABLE KEYS */;
INSERT INTO `statuses` VALUES (1,'جديد','تم استلام الطلب حديثاً','#6c757d','2026-02-16 21:46:25',1,0,0,0,0,0,1,0,0,0),(2,'مسلم لشركة النقل','الجواز في الطريق إلى شركة النقل','#ff0000','2026-02-16 21:46:25',0,0,0,1,0,0,1,0,0,0),(3,'في السفارة','الجواز حالياً في السفارة للمعالجة','#6c757d','2026-02-16 21:46:25',0,1,0,0,0,0,1,0,0,0),(4,'ملغي','تم إلغاء الطلب','#6c757d','2026-02-16 21:46:25',0,0,0,0,0,1,1,0,0,0),(5,'مسلم للعميل','تم تسليم الجواز للعميل بنجاح','#6c757d','2026-02-16 21:46:25',0,0,0,0,1,0,1,0,0,0),(6,'خارج من السفاره','الجواز خرج من السفارة وفي طريقه للتسليم','#ff00ff','2026-02-16 23:01:28',0,0,1,0,0,0,1,0,0,0),(8,'تم اصدار التاشيرة ','تم إصدار التأشيرة بنجاح','#6c757d','2026-02-17 04:54:13',0,0,0,0,0,0,1,0,1,1);
/*!40000 ALTER TABLE `statuses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscribers`
--

DROP TABLE IF EXISTS `subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscribers`
--

LOCK TABLES `subscribers` WRITE;
/*!40000 ALTER TABLE `subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','editor','developer') DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `full_name` varchar(100) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `last_seen` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_online` tinyint(1) DEFAULT 0,
  `notification_enabled` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$TMxuSBnNmzqCzXZZvQCuEOm7u7VPhKVd83GEvOUGqGRs/cnqhUUD6','admin','2026-02-16 21:46:25','محمد','','2026-02-19 00:07:05',1,0),(2,'محمد','$2y$10$adpSWy65tYXzive.pZUE7OPng1SDjvNEVPSG1jpbicgQO8QvUMo7S','developer','2026-02-17 00:56:54',NULL,NULL,'2026-02-18 01:14:11',0,1),(3,'رمزي','$2y$10$xWXJRxAyoLZpDJc52n5RiOw2RRVtCBKFj/RuYiWptJ6qcapVfj/yW','editor','2026-02-18 00:23:55','رمزي','','2026-02-18 02:10:01',1,0),(4,'test_admin','$2y$10$tNrIdAiNNGdIYn.1Z8ThOuXeKautbpB5vqqhogqyhNIqJ0TCxvtfm','developer','2026-02-18 21:45:00',NULL,NULL,'2026-02-18 23:38:12',0,1);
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

-- Dump completed on 2026-02-18 19:11:31
