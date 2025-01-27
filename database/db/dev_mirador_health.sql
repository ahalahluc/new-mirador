-- MySQL dump 10.13  Distrib 8.0.28, for Linux (x86_64)
--
-- Host: dev-1.c2h7at95anw0.us-east-2.rds.amazonaws.com    Database: dev_mirador_health
-- ------------------------------------------------------
-- Server version	8.0.28

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
SET @MYSQLDUMP_TEMP_LOG_BIN = @@SESSION.SQL_LOG_BIN;
SET @@SESSION.SQL_LOG_BIN= 0;

--
-- GTID state at the beginning of the backup 
--

SET @@GLOBAL.GTID_PURGED=/*!80000 '+'*/ '';

--
-- Table structure for table `admin_log`
--

DROP TABLE IF EXISTS `admin_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_log` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `method` varchar(16) NOT NULL,
  `organization_id` bigint DEFAULT '0',
  `user_id` bigint NOT NULL,
  `entity_name` varchar(64) NOT NULL,
  `record_id` bigint NOT NULL,
  `old_value` varchar(2048) DEFAULT NULL,
  `new_value` varchar(2048) DEFAULT NULL,
  `delta` varchar(2048) DEFAULT NULL,
  `changed_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_admin_log-user` (`user_id`),
  CONSTRAINT `FK_admin_log-user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `api_log`
--

DROP TABLE IF EXISTS `api_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_log` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `dispenser_id` bigint DEFAULT '0',
  `url` varchar(512) NOT NULL,
  `header` varchar(512) NOT NULL,
  `request_body` varchar(1024) DEFAULT NULL,
  `response_code` int DEFAULT NULL,
  `response` varchar(1024) DEFAULT NULL,
  `battery_level` float DEFAULT NULL,
  `requested_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `asynchronous_download`
--

DROP TABLE IF EXISTS `asynchronous_download`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `asynchronous_download` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `guid_code` varchar(64) DEFAULT NULL,
  `entity_name` varchar(64) NOT NULL,
  `file_format` varchar(4) NOT NULL,
  `filter_options` varchar(512) DEFAULT NULL,
  `query` text NOT NULL,
  `status` int DEFAULT '0',
  `file_name` varchar(256) DEFAULT NULL,
  `email_status` int DEFAULT '0' COMMENT '0=Email not sent, 1=Email sent',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `authentication`
--

DROP TABLE IF EXISTS `authentication`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `authentication` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `user_id` bigint DEFAULT NULL,
  `dispenser_id` bigint DEFAULT NULL,
  `auth_token` varchar(512) NOT NULL,
  `created_from` varchar(64) DEFAULT NULL COMMENT 'IP Address',
  `generated_at` timestamp NOT NULL,
  `expired_at` timestamp NOT NULL,
  `refresh_token` varchar(128) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `department`
--

DROP TABLE IF EXISTS `department`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `department` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `organization_id` bigint NOT NULL,
  `name` varchar(128) NOT NULL,
  `description` varchar(256) DEFAULT NULL,
  `is_deleted` tinyint NOT NULL DEFAULT '0' COMMENT '0 = Active, 1 = Deleted',
  `created_by` bigint NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_department-organization_name` (`organization_id`,`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `dispenser`
--

DROP TABLE IF EXISTS `dispenser`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dispenser` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `mac_address` varchar(64) NOT NULL,
  `serial_number` varchar(64) DEFAULT NULL,
  `dispenser_model_id` bigint NOT NULL,
  `liquid_threshold_id` bigint NOT NULL,
  `name` varchar(128) DEFAULT NULL,
  `description` varchar(1024) DEFAULT NULL,
  `organization_id` bigint DEFAULT NULL,
  `department_id` bigint DEFAULT NULL,
  `dispenser_group_id` bigint NOT NULL DEFAULT '0',
  `status` varchar(32) NOT NULL DEFAULT 'Approval Pending' COMMENT 'Inactive, Approved, Approval Pending',
  `configuration_id` bigint DEFAULT NULL,
  `configuration_update_id` bigint DEFAULT NULL,
  `firmware_version` varchar(32) DEFAULT NULL,
  `firmware_update_id` bigint DEFAULT NULL,
  `firmware_activation_date` datetime DEFAULT NULL,
  `ble_firmware_version` varchar(32) DEFAULT NULL,
  `ble_firmware_update_id` bigint DEFAULT NULL,
  `ble_firmware_activation_date` datetime DEFAULT NULL,
  `sanitization_counter` int DEFAULT '0',
  `battery_voltage` float DEFAULT '0',
  `battery_status` tinyint DEFAULT '0' COMMENT '0 = CRITICAL, 1 = LOW, 2 = GOOD',
  `last_api_call_received` datetime DEFAULT NULL,
  `is_deleted` tinyint NOT NULL DEFAULT '0' COMMENT '0 = Active, 1 = Deleted',
  `is_hallway` tinyint DEFAULT '0',
  `compliant_events` tinyint NOT NULL DEFAULT '3' COMMENT '0 - None, 1 - Entry Compliant, 2 - Exit Compliant, 3 - Entry & Exit Compliant',
  `created_by` bigint NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_dispenser-mac_address` (`mac_address`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `dispenser_activity_aggregates`
--

DROP TABLE IF EXISTS `dispenser_activity_aggregates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dispenser_activity_aggregates` (
  `activity_date` date NOT NULL,
  `organization_id` bigint NOT NULL,
  `dispenser_id` bigint DEFAULT NULL,
  `user_id` bigint DEFAULT NULL,
  `sanitization` int DEFAULT '0',
  `missed_opportunity` int DEFAULT '0',
  UNIQUE KEY `UK_all_id` (`activity_date`,`organization_id`,`dispenser_id`,`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `dispenser_configuration`
--

DROP TABLE IF EXISTS `dispenser_configuration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dispenser_configuration` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(64) NOT NULL,
  `type` varchar(32) NOT NULL,
  `wake_up_trigger` varchar(16) DEFAULT 'none',
  `sleep_trigger` varchar(16) DEFAULT 'never',
  `interscan_period` smallint NOT NULL DEFAULT '40',
  `inactivity_timeout` smallint NOT NULL DEFAULT '200',
  `checkin_threshold` smallint NOT NULL DEFAULT '-90',
  `checkout_threshold` smallint NOT NULL DEFAULT '-150',
  `hygiene_threshold` smallint NOT NULL DEFAULT '-90',
  `is_deleted` tinyint NOT NULL DEFAULT '0' COMMENT '0 = Active, 1 = Deleted',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `dispenser_configuration_update_log`
--

DROP TABLE IF EXISTS `dispenser_configuration_update_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dispenser_configuration_update_log` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `dispenser_id` bigint DEFAULT '0',
  `old_configuration_id` bigint DEFAULT '0',
  `new_configuration_id` bigint DEFAULT '0',
  `old_configuration` varchar(2048) DEFAULT NULL,
  `new_configuration` varchar(2048) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `dispenser_detail`
--

DROP TABLE IF EXISTS `dispenser_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dispenser_detail` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `dispenser_id` bigint NOT NULL,
  `device_secret` varchar(64) DEFAULT NULL,
  `is_active` tinyint DEFAULT '1' COMMENT '0 = Inactive, 1 = Active',
  `mac_address_sha` varchar(65) DEFAULT NULL,
  `wifi_setting_id` bigint DEFAULT NULL,
  `wifi_setting_ssid` varchar(64) DEFAULT NULL,
  `wifi_setting_update_id` bigint DEFAULT NULL,
  `wifi_activation_date` datetime DEFAULT NULL,
  `wifi_is_primary` tinyint DEFAULT '0' COMMENT '0 = Secondary, 1 = Primary',
  `hardware_configuration_id` bigint DEFAULT NULL,
  `hardware_configuration_update_id` bigint DEFAULT NULL,
  `sanitization_base_counter` int DEFAULT '0',
  `battery_email_notification` tinyint DEFAULT '0' COMMENT '0 = Good, 1 = Good to Low, 2 = Low to Critical',
  `liquid_email_notification` tinyint DEFAULT '0' COMMENT '0 = Good, 1 = Good to Low, 2 = Low to Critical',
  `offline_dispenser_notification` tinyint DEFAULT '0' COMMENT '0 = Active, 1 = Offline, mail sent',
  `last_liquid_refill_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_dispenser_detail_dispenser` (`dispenser_id`),
  CONSTRAINT `FK_dispenser_detail_dispenser` FOREIGN KEY (`dispenser_id`) REFERENCES `dispenser` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `dispenser_group`
--

DROP TABLE IF EXISTS `dispenser_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dispenser_group` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `description` varchar(512) DEFAULT NULL,
  `organization_id` bigint NOT NULL DEFAULT '0',
  `is_hallway` tinyint DEFAULT '0',
  `compliant_events` tinyint NOT NULL DEFAULT '3' COMMENT '0 - None, 1 - Entry Compliant, 2 - Exit Compliant, 3 - Entry & Exit Compliant',
  `is_deleted` tinyint NOT NULL DEFAULT '0' COMMENT '0 = Active, 1 = Deleted',
  `created_by` bigint NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_dispenser_group-name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `dispenser_model`
--

CREATE TABLE `dispenser_model` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `description` varchar(1024) DEFAULT NULL,
  `low_battery_threshold` float NOT NULL,
  `critical_battery_threshold` float NOT NULL,
  `is_deleted` tinyint NOT NULL DEFAULT '0',
  `created_by` bigint NOT NULL,
  `created_at` datetime NOT NULL,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_UNIQUE` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Table structure for table `dispenser_history`
--

DROP TABLE IF EXISTS `dispenser_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dispenser_history` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `dispenser_id` bigint NOT NULL,
  `battery_voltage` float DEFAULT NULL,
  `dispense_count` int DEFAULT NULL,
  `status` tinyint DEFAULT NULL COMMENT '0 = OFFLINE, 1 = ONLINE',
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_dispenser_history-dispenser` (`dispenser_id`),
  CONSTRAINT `FK_dispenser_history-dispenser` FOREIGN KEY (`dispenser_id`) REFERENCES `dispenser` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `dispenser_tag_activity`
--

DROP TABLE IF EXISTS `dispenser_tag_activity`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dispenser_tag_activity` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `dispenser_id` bigint NOT NULL,
  `tag_id` bigint DEFAULT NULL,
  `user_id` bigint DEFAULT NULL,
  `dispenser_group_id` bigint NOT NULL DEFAULT '0',
  `organization_id` bigint NOT NULL,
  `sanitized_at` datetime DEFAULT NULL,
  `sanitized_by` bigint DEFAULT '0',
  `entry_compliant` tinyint DEFAULT '0',
  `exit_compliant` tinyint DEFAULT '0',
  `is_dispenser_hallway` tinyint DEFAULT '0',
  `dispenser_compliant_events` tinyint DEFAULT '3' COMMENT '0 - None, 1 - Entry Compliant, 2 - Exit Compliant, 3 - Entry & Exit Compliant',
  `last_seen_rssi` varchar(16) DEFAULT NULL,
  `last_updated_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_dispenser_tag_activity-dispenser` (`dispenser_id`),
  KEY `FK_dispenser_tag_activity-organization` (`organization_id`),
  CONSTRAINT `FK_dispenser_tag_activity-dispenser` FOREIGN KEY (`dispenser_id`) REFERENCES `dispenser` (`id`),
  CONSTRAINT `FK_dispenser_tag_activity-organization` FOREIGN KEY (`organization_id`) REFERENCES `organization` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `email`
--

DROP TABLE IF EXISTS `email`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `email` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `from` varchar(512) NOT NULL,
  `to` varchar(512) NOT NULL,
  `bcc` varchar(1024) DEFAULT NULL,
  `subject` varchar(512) NOT NULL,
  `message` text NOT NULL,
  `response` varchar(512) DEFAULT NULL,
  `organization_id` bigint NOT NULL,
  `application` varchar(16) DEFAULT NULL COMMENT 'API, ADMIN',
  `is_read` tinyint DEFAULT '0',
  `sent_date` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_email-organization` (`organization_id`),
  CONSTRAINT `FK_email-organization` FOREIGN KEY (`organization_id`) REFERENCES `organization` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `firmware`
--

DROP TABLE IF EXISTS `firmware`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `firmware` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `version` varchar(32) NOT NULL,
  `file_name` varchar(256) DEFAULT NULL,
  `type` varchar(8) NOT NULL DEFAULT 'RTOS',
  `md5_checksum` varchar(64) DEFAULT NULL,
  `change_history` longtext NOT NULL,
  `is_deleted` tinyint NOT NULL DEFAULT '0' COMMENT '0 = Active, 1 = Deleted',
  `created_by` bigint NOT NULL,
  `created_at` datetime NOT NULL,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_firmware-version` (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `hardware_configuration`
--

DROP TABLE IF EXISTS `hardware_configuration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hardware_configuration` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `description` varchar(1024) DEFAULT NULL,
  `dispenser_model_id` bigint NOT NULL,
  `wifi_enabled` tinyint NOT NULL DEFAULT '0',
  `ble_enabled` tinyint NOT NULL DEFAULT '0',
  `motion_sensor_enabled` tinyint NOT NULL DEFAULT '0',
  `led_enabled` tinyint NOT NULL DEFAULT '0',
  `is_deleted` tinyint NOT NULL DEFAULT '0',
  `created_by` bigint NOT NULL,
  `created_at` datetime NOT NULL,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Table structure for table `liquid_threshold`
--

DROP TABLE IF EXISTS `liquid_threshold`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `liquid_threshold` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `description` varchar(1024) DEFAULT NULL,
  `dispenser_type` tinyint NOT NULL DEFAULT '0' COMMENT '0 = Sanitizer, 1 = Soap',
  `max_dipense_count` int NOT NULL,
  `low_liquid_threshold` int NOT NULL,
  `critical_liquid_threshold` int NOT NULL,
  `is_deleted` tinyint NOT NULL DEFAULT '0',
  `created_by` bigint NOT NULL,
  `created_at` datetime NOT NULL,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_UNIQUE` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Table structure for table `module_access`
--

DROP TABLE IF EXISTS `module_access`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;

CREATE TABLE `module_access` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `description` varchar(1024) NOT NULL,
  `packages` varchar(512) DEFAULT NULL,
  `access_level` tinyint DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Table structure for table `order`
--

DROP TABLE IF EXISTS `order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `order_id` varchar(16) NOT NULL,
  `organization_id` bigint NOT NULL,
  `product_id` bigint NOT NULL,
  `quantity` int NOT NULL DEFAULT '0',
  `quantity_shipped` int DEFAULT '0',
  `status` varchar(16) NOT NULL DEFAULT 'New' COMMENT 'New, Processing, Shipped, Done, Cancelled',
  `created_by` bigint NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_order-order` (`order_id`),
  KEY `FK_order-organization` (`organization_id`),
  KEY `FK_order-product` (`product_id`),
  CONSTRAINT `FK_order-organization` FOREIGN KEY (`organization_id`) REFERENCES `organization` (`id`),
  CONSTRAINT `FK_order-product` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `organization`
--

DROP TABLE IF EXISTS `organization`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `organization` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `description` varchar(1024) DEFAULT NULL,
  `url` varchar(512) DEFAULT NULL,
  `email` varchar(128) DEFAULT NULL,
  `organization_administrator_id` bigint DEFAULT '0',
  `phone` varchar(16) DEFAULT NULL,
  `address` varchar(128) DEFAULT NULL,
  `city` varchar(64) DEFAULT NULL,
  `state` varchar(64) DEFAULT NULL,
  `zipcode` varchar(16) DEFAULT NULL,
  `country` varchar(64) DEFAULT NULL,
  `logo_image` varchar(256) DEFAULT NULL,
  `parent_id` bigint NOT NULL DEFAULT '1',
  `organization_type_id` bigint DEFAULT NULL,
  `configuration` text,
  `timezone` varchar(64) DEFAULT NULL,
  `entry_compliant_duration` tinyint NOT NULL DEFAULT '60',
  `exit_compliant_duration` tinyint NOT NULL DEFAULT '60',
  `is_partner` tinyint NOT NULL DEFAULT '0',
  `module_access_id` bigint NOT NULL,
  `is_active` tinyint DEFAULT '1' COMMENT '0 = Inactive, 1 = Active',
  `is_deleted` tinyint NOT NULL DEFAULT '0' COMMENT '0 = Active, 1 = Deleted',
  `created_by` bigint NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `organization_type`
--

DROP TABLE IF EXISTS `organization_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `organization_type` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `description` varchar(256) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_organization_type-name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `permission`
--

DROP TABLE IF EXISTS `permission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `entity` varchar(64) NOT NULL,
  `operation` varchar(32) NOT NULL,
  `description` varchar(256) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_permission-entity_operation` (`entity`,`operation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `description` varchar(256) DEFAULT NULL,
  `quantity` double NOT NULL DEFAULT '0',
  `is_deleted` tinyint NOT NULL DEFAULT '0' COMMENT '0 = Active, 1 = Deleted',
  `created_by` bigint NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_product-name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `reset_password`
--

DROP TABLE IF EXISTS `reset_password`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reset_password` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `token` varchar(64) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_from` varchar(64) DEFAULT NULL COMMENT 'IP Address',
  `expires_at` datetime NOT NULL COMMENT '2 hour',
  `closes_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_reset_password_user` (`user_id`),
  CONSTRAINT `FK_reset_password-user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `role`
--

DROP TABLE IF EXISTS `role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `role` varchar(32) NOT NULL,
  `description` varchar(256) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `role_permission`
--

DROP TABLE IF EXISTS `role_permission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_permission` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `role_id` bigint NOT NULL,
  `permission_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_role_permission_id` (`role_id`,`permission_id`),
  KEY `FK_role_permission_role` (`role_id`),
  KEY `FK_role_permission_permission` (`permission_id`),
  CONSTRAINT `FK_role_permission_permission` FOREIGN KEY (`permission_id`) REFERENCES `permission` (`id`),
  CONSTRAINT `FK_role_permission_role` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `signoflife_update`
--

DROP TABLE IF EXISTS `signoflife_update`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `signoflife_update` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `dispenser_id` bigint NOT NULL,
  `dispenser_group_id` bigint NOT NULL,
  `sign_of_life` tinyint DEFAULT '0',
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Table structure for table `tag`
--

DROP TABLE IF EXISTS `tag`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tag` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `mac_address` varchar(64) NOT NULL,
  `name` varchar(128) DEFAULT NULL,
  `description` varchar(256) DEFAULT NULL,
  `organization_id` bigint DEFAULT NULL,
  `department_id` bigint DEFAULT NULL,
  `user_id` bigint DEFAULT NULL,
  `assigned_date` datetime DEFAULT NULL,
  `ble_badge` varchar(64) DEFAULT NULL,
  `major` varchar(64) DEFAULT NULL,
  `minor` varchar(64) DEFAULT NULL,
  `activation_date` date DEFAULT NULL,
  `lifespan` tinyint DEFAULT '52' COMMENT 'Lifespan in weeks',
  `status` varchar(32) NOT NULL DEFAULT 'Approval Pending' COMMENT 'Inactive, Approved, Approval Pending',
  `is_active` tinyint DEFAULT '1' COMMENT '0 = Inactive, 1 = Active',
  `is_deleted` tinyint NOT NULL DEFAULT '0' COMMENT '0 = Active, 1 = Deleted',
  `last_api_call_received` datetime DEFAULT NULL,
  `email_notification` tinyint DEFAULT '0' COMMENT '0 = Active, 1 = 30 days expiry mail sent, 2 = Expired, mail sent',
  `created_by` bigint NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_tag-mac_address` (`mac_address`),
  KEY `FK_tag-organization` (`organization_id`),
  KEY `FK_tag-user` (`user_id`),
  CONSTRAINT `FK_tag-organization` FOREIGN KEY (`organization_id`) REFERENCES `organization` (`id`),
  CONSTRAINT `FK_tag-user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tag_history`
--

DROP TABLE IF EXISTS `tag_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tag_history` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `event` varchar(32) NOT NULL,
  `organization_id` bigint NOT NULL,
  `dispenser_id` bigint NOT NULL,
  `tag_id` bigint NOT NULL,
  `user_id` bigint DEFAULT NULL,
  `dispenser_group_id` bigint NOT NULL DEFAULT '0',
  `tag_rssi` varchar(16) DEFAULT NULL,
  `is_compliant` tinyint DEFAULT '0',
  `is_dispenser_hallway` tinyint DEFAULT '0',
  `dispenser_compliant_events` tinyint DEFAULT '3' COMMENT '0 - None, 1 - Entry Compliant, 2 - Exit Compliant, 3 - Entry & Exit Compliant',
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_tag_history-organization` (`organization_id`),
  KEY `FK_tag_history-dispenser` (`dispenser_id`),
  KEY `FK_tag_history-tag` (`tag_id`),
  CONSTRAINT `FK_tag_history-dispenser` FOREIGN KEY (`dispenser_id`) REFERENCES `dispenser` (`id`),
  CONSTRAINT `FK_tag_history-organization` FOREIGN KEY (`organization_id`) REFERENCES `organization` (`id`),
  CONSTRAINT `FK_tag_history-tag` FOREIGN KEY (`tag_id`) REFERENCES `tag` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `total_events_aggregates`
--

DROP TABLE IF EXISTS `total_events_aggregates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `total_events_aggregates` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `dispenser_id` bigint NOT NULL,
  `dispenser_name` varchar(128) NOT NULL,
  `dispenser_group_id` bigint NOT NULL,
  `dispenser_group_name` varchar(128) NOT NULL,
  `organization_id` bigint NOT NULL,
  `organization_name` varchar(128) NOT NULL,
  `month_last_date` date NOT NULL,
  `dispenser_type` varchar(16) NOT NULL,
  `total_events` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_UNIQUE` (`id`)
);

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `email` varchar(64) DEFAULT NULL,
  `password` varchar(64) DEFAULT NULL,
  `first_name` varchar(32) DEFAULT NULL,
  `last_name` varchar(32) DEFAULT NULL,
  `description` varchar(256) DEFAULT NULL,
  `phone` varchar(16) DEFAULT NULL,
  `profile_image` varchar(256) DEFAULT NULL,
  `user_type_id` bigint DEFAULT NULL,
  `invalid_login_attempts` int DEFAULT NULL,
  `entries_per_page` int DEFAULT '10',
  `timezone` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'US/Central',
  `is_deleted` tinyint NOT NULL DEFAULT '0' COMMENT '0 = Active, 1 = Deleted',
  `is_active` tinyint DEFAULT '1' COMMENT '0 = Inactive, 1 = Active',
  `external_id` varchar(32) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `offline_dispenser_notification` tinyint DEFAULT '0',
  `liquid_battery_notification` tinyint DEFAULT '0',
  `tag_expiry_notification` tinyint DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT '0',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user_organization_department`
--

DROP TABLE IF EXISTS `user_organization_department`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_organization_department` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `organization_id` bigint NOT NULL,
  `department_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_user_organization_department` (`user_id`,`organization_id`,`department_id`),
  KEY `FK_user_organization_department-organization_id` (`organization_id`),
  KEY `FK_user_organization_department-user_id` (`user_id`),
  CONSTRAINT `FK_user_organization_department_organization` FOREIGN KEY (`organization_id`) REFERENCES `organization` (`id`),
  CONSTRAINT `FK_user_organization_department_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user_role`
--

DROP TABLE IF EXISTS `user_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_role` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `user_organization_department_id` bigint NOT NULL,
  `role_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_role_user_organization_department` (`role_id`,`user_organization_department_id`),
  KEY `FK_user_role_user_organization_department` (`user_organization_department_id`),
  KEY `FK_user_role_role` (`role_id`),
  CONSTRAINT `FK_user_role_role` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`),
  CONSTRAINT `FK_user_role_user_organization_department` FOREIGN KEY (`user_organization_department_id`) REFERENCES `user_organization_department` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user_type`
--

DROP TABLE IF EXISTS `user_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_type` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `description` varchar(256) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_user_type-name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `wifi_setting`
--

DROP TABLE IF EXISTS `wifi_setting`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wifi_setting` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `organization_id` bigint NOT NULL,
  `ssid` varchar(64) NOT NULL,
  `password` varchar(64) NOT NULL,
  `country_code` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'US',
  `auth_mode` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'WPA/WPA2-PSK' COMMENT 'WPA/WAP2-PSK, WPA2-PSK, WPA-PSK, WEP, OPEN',
  `encryption` varchar(16) NOT NULL DEFAULT 'TKIP/AES(CCMP)' COMMENT 'TKIP/AES(CCMP), AES(CCMP), TKIP, NONE',
  `protected_management_frame` varchar(16) NOT NULL DEFAULT 'Disable' COMMENT 'Disable, Optional, Mandatory',
  `hidden` tinyint NOT NULL DEFAULT '0' COMMENT '0 = No, 1 = Yes',
  `switch_now` tinyint DEFAULT '0' COMMENT '0 = No, 1 = Yes',
  `is_deleted` tinyint NOT NULL DEFAULT '0' COMMENT '0 = Active, 1 = Deleted',
  `created_by` bigint NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL,
  `modified_by` bigint DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UK_wifi_setting-ssid` (`ssid`),
  KEY `FK_wifi_setting-organization` (`organization_id`),
  CONSTRAINT `FK_wifi_setting-organization` FOREIGN KEY (`organization_id`) REFERENCES `organization` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
SET @@SESSION.SQL_LOG_BIN = @MYSQLDUMP_TEMP_LOG_BIN;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2023-09-19 10:50:28
