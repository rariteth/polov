-- MySQL dump 10.13  Distrib 5.1.73, for portbld-freebsd8.2 (amd64)
--

-- ------------------------------------------------------
-- Server version	5.1.73

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `argilla_action`
--

DROP TABLE IF EXISTS `argilla_action`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_action` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `position` int(11) NOT NULL DEFAULT '10',
  `partition_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `notice` text NOT NULL,
  `content` text NOT NULL,
  `img` varchar(255) NOT NULL,
  `timer_until` datetime NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `postition` (`position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_action_period`
--

DROP TABLE IF EXISTS `argilla_action_period`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_action_period` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `action_id` int(11) NOT NULL,
  `position` int(11) NOT NULL DEFAULT '10',
  `name` varchar(255) NOT NULL,
  `date_from` datetime NOT NULL,
  `date_to` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `postition` (`position`),
  KEY `action_id` (`action_id`),
  CONSTRAINT `argilla_action_period_ibfk_1` FOREIGN KEY (`action_id`) REFERENCES `argilla_action` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_association`
--

DROP TABLE IF EXISTS `argilla_association`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_association` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `src` varchar(50) NOT NULL,
  `src_frontend` varchar(255) NOT NULL,
  `src_id` int(10) unsigned NOT NULL,
  `dst` varchar(50) NOT NULL,
  `dst_frontend` varchar(255) NOT NULL,
  `dst_id` int(10) unsigned NOT NULL,
  `position` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `src` (`src`,`src_id`,`dst`,`dst_id`),
  KEY `src_frontend` (`src_frontend`,`src_id`,`dst_frontend`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_auth_assignment`
--

DROP TABLE IF EXISTS `argilla_auth_assignment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_auth_assignment` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `itemname` varchar(64) NOT NULL,
  `userid` varchar(64) NOT NULL,
  `bizrule` text,
  `data` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `itemname` (`itemname`,`userid`),
  CONSTRAINT `AuthAssignment_ibfk_1` FOREIGN KEY (`itemname`) REFERENCES `argilla_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_auth_item`
--

DROP TABLE IF EXISTS `argilla_auth_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_auth_item` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(64) NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` int(11) NOT NULL,
  `description` text,
  `bizrule` text,
  `data` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_auth_item_child`
--

DROP TABLE IF EXISTS `argilla_auth_item_child`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_auth_item_child` (
  `parent` varchar(64) NOT NULL,
  `child` varchar(64) NOT NULL,
  PRIMARY KEY (`parent`,`child`),
  KEY `child` (`child`),
  CONSTRAINT `AuthItemChild_ibfk_1` FOREIGN KEY (`parent`) REFERENCES `argilla_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `AuthItemChild_ibfk_2` FOREIGN KEY (`child`) REFERENCES `argilla_auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_auth_user`
--

DROP TABLE IF EXISTS `argilla_auth_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_auth_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(128) NOT NULL,
  `password` varchar(32) NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_banner`
--

DROP TABLE IF EXISTS `argilla_banner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_banner` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `position` int(11) NOT NULL DEFAULT '10',
  `location` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `img_mobile` varchar(255) NOT NULL,
  `swf_w` int(4) DEFAULT NULL,
  `swf_h` int(4) DEFAULT NULL,
  `code` text,
  `pagelist` text,
  `pagelist_exc` text,
  `new_window` tinyint(1) NOT NULL DEFAULT '0',
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `location` (`location`),
  KEY `postition` (`position`),
  KEY `group` (`group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_banner_period`
--

DROP TABLE IF EXISTS `argilla_banner_period`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_banner_period` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `banner_id` int(11) NOT NULL,
  `position` int(11) NOT NULL DEFAULT '10',
  `name` varchar(255) NOT NULL,
  `date_from` datetime NOT NULL,
  `date_to` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `postition` (`position`),
  KEY `banner_id` (`banner_id`),
  CONSTRAINT `argilla_banner_period_ibfk_1` FOREIGN KEY (`banner_id`) REFERENCES `argilla_banner` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_cackle_comment`
--

DROP TABLE IF EXISTS `argilla_cackle_comment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_cackle_comment` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `channel` text NOT NULL,
  `url` varchar(255) NOT NULL DEFAULT '',
  `comment` text NOT NULL,
  `rating` int(11) NOT NULL,
  `date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `author` varchar(255) NOT NULL DEFAULT '',
  `email` varchar(255) DEFAULT '',
  `avatar` varchar(255) NOT NULL,
  `ip` varchar(255) NOT NULL DEFAULT '',
  `status` varchar(255) NOT NULL,
  `modified` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_cackle_review`
--

DROP TABLE IF EXISTS `argilla_cackle_review`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_cackle_review` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `channel` varchar(255) NOT NULL DEFAULT '',
  `url` varchar(255) NOT NULL DEFAULT '',
  `dignity` text NOT NULL,
  `lack` text NOT NULL,
  `comment` text NOT NULL,
  `stars` int(11) NOT NULL,
  `like` int(11) NOT NULL,
  `dislike` int(11) NOT NULL,
  `recommended` tinyint(1) NOT NULL,
  `date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `author` varchar(255) NOT NULL DEFAULT '',
  `email` varchar(255) NOT NULL DEFAULT '',
  `avatar` varchar(255) NOT NULL,
  `ip` varchar(255) NOT NULL DEFAULT '',
  `status` varchar(255) NOT NULL,
  `modified` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_callback`
--

DROP TABLE IF EXISTS `argilla_callback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_callback` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `time` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `result` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_contact`
--

DROP TABLE IF EXISTS `argilla_contact`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_contact` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `position` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `sysname` varchar(255) NOT NULL,
  `url` varchar(127) NOT NULL,
  `address` text,
  `notice` text,
  `img` varchar(512) NOT NULL,
  `img_big` varchar(512) NOT NULL,
  `map` text,
  `visible` int(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_contact_field`
--

DROP TABLE IF EXISTS `argilla_contact_field`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_contact_field` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` int(11) NOT NULL,
  `value` varchar(511) NOT NULL,
  `description` varchar(127) NOT NULL,
  `position` int(1) NOT NULL DEFAULT '10',
  `visible` int(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `fk_argilla_contact_field_gid` (`group_id`),
  CONSTRAINT `fk_argilla_contact_field_gid` FOREIGN KEY (`group_id`) REFERENCES `argilla_contact_group` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_contact_group`
--

DROP TABLE IF EXISTS `argilla_contact_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_contact_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sysname` varchar(63) NOT NULL,
  `contact_id` int(11) NOT NULL,
  `name` varchar(63) NOT NULL,
  `position` int(11) NOT NULL DEFAULT '10',
  `visible` int(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `fk_argilla_contact_group_cid` (`contact_id`),
  KEY `sysname` (`sysname`),
  CONSTRAINT `fk_argilla_contact_group_cid` FOREIGN KEY (`contact_id`) REFERENCES `argilla_contact` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Группы полей контактов';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_contact_image`
--

DROP TABLE IF EXISTS `argilla_contact_image`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_contact_image` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `parent` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `size` varchar(50) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'main',
  `notice` varchar(255) NOT NULL,
  `position` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parent` (`parent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_contact_textblock`
--

DROP TABLE IF EXISTS `argilla_contact_textblock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_contact_textblock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contact_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `sysname` varchar(255) NOT NULL,
  `content` text,
  `position` int(11) DEFAULT NULL,
  `visible` int(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `fk_argilla_contact_textblock_1` (`contact_id`),
  CONSTRAINT `fk_argilla_contact_textblock_1` FOREIGN KEY (`contact_id`) REFERENCES `argilla_contact` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_faceted_parameter`
--

DROP TABLE IF EXISTS `argilla_faceted_parameter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_faceted_parameter` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parameter` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_faceted_search`
--

DROP TABLE IF EXISTS `argilla_faceted_search`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_faceted_search` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(10) unsigned NOT NULL,
  `param_id` varchar(50) NOT NULL,
  `value` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique` (`product_id`,`param_id`,`value`),
  KEY `product_id` (`product_id`),
  KEY `product_param` (`product_id`,`param_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_filter`
--

DROP TABLE IF EXISTS `argilla_filter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_filter` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `description` varchar(255) NOT NULL,
  `source` varchar(255) NOT NULL,
  `source_id` int(10) unsigned NOT NULL,
  `destination` varchar(255) NOT NULL,
  `query` text NOT NULL,
  `exclude` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_fulltext_search`
--

DROP TABLE IF EXISTS `argilla_fulltext_search`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_fulltext_search` (
  `id` bigint(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`product_id`),
  FULLTEXT KEY `name` (`name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_gallery`
--

DROP TABLE IF EXISTS `argilla_gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `visible` int(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_gallery_image`
--

DROP TABLE IF EXISTS `argilla_gallery_image`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_gallery_image` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `size` varchar(55) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notice` varchar(255) NOT NULL,
  `position` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_gallery_image_1` (`parent`),
  CONSTRAINT `fk_gallery_image_1` FOREIGN KEY (`parent`) REFERENCES `argilla_gallery` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_geoip`
--

DROP TABLE IF EXISTS `argilla_geoip`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_geoip` (
  `id` int(11) NOT NULL,
  `country_id` varchar(255) NOT NULL,
  `federal_district_id` varchar(255) NOT NULL,
  `region_id` varchar(255) NOT NULL,
  `visible` int(11) NOT NULL,
  `show_default` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_geoip_city`
--

DROP TABLE IF EXISTS `argilla_geoip_city`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_geoip_city` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_geoip_country`
--

DROP TABLE IF EXISTS `argilla_geoip_country`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_geoip_country` (
  `id` varchar(2) NOT NULL,
  `name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_geoip_federal_district`
--

DROP TABLE IF EXISTS `argilla_geoip_federal_district`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_geoip_federal_district` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_geoip_region`
--

DROP TABLE IF EXISTS `argilla_geoip_region`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_geoip_region` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_hint`
--

DROP TABLE IF EXISTS `argilla_hint`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_hint` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `model` varchar(255) NOT NULL,
  `attribute` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `popup` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `model` (`model`,`attribute`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_info`
--

DROP TABLE IF EXISTS `argilla_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_info` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lft` int(10) unsigned NOT NULL,
  `rgt` int(10) unsigned NOT NULL,
  `level` smallint(5) unsigned NOT NULL,
  `template` varchar(255) NOT NULL,
  `position` int(11) DEFAULT NULL,
  `view` varchar(255) NOT NULL,
  `name` text NOT NULL,
  `url` varchar(255) NOT NULL DEFAULT '',
  `img` varchar(255) NOT NULL,
  `notice` text,
  `content` text,
  `reference` tinytext,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `siblings` tinyint(1) NOT NULL,
  `children` tinyint(1) NOT NULL,
  `menu` tinyint(1) NOT NULL,
  `date` date NOT NULL,
  `sitemap` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `lft` (`lft`),
  KEY `rgt` (`rgt`),
  KEY `level` (`level`),
  KEY `url` (`url`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_info_files`
--

DROP TABLE IF EXISTS `argilla_info_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_info_files` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `parent` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `size` varchar(50) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'main',
  `notice` varchar(255) NOT NULL,
  `position` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parent` (`parent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_menu`
--

DROP TABLE IF EXISTS `argilla_menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `sysname` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `visible` int(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_menu_custom_item`
--

DROP TABLE IF EXISTS `argilla_menu_custom_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_menu_custom_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `url` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `name` (`name`,`url`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_menu_custom_item_data`
--

DROP TABLE IF EXISTS `argilla_menu_custom_item_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_menu_custom_item_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `value` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`id`),
  KEY `parent` (`parent`),
  KEY `fk_argilla_menu_custom_item_data_1` (`parent`),
  CONSTRAINT `fk_argilla_menu_custom_item_data_1` FOREIGN KEY (`parent`) REFERENCES `argilla_menu_custom_item` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_menu_item`
--

DROP TABLE IF EXISTS `argilla_menu_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_menu_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `menu_id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `frontend_model` varchar(255) NOT NULL,
  `position` int(11) NOT NULL DEFAULT '10',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_migration`
--

DROP TABLE IF EXISTS `argilla_migration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_migration` (
  `version` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `apply_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_news`
--

DROP TABLE IF EXISTS `argilla_news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_news` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `section_id` int(10) unsigned NOT NULL DEFAULT '1',
  `partition_id` int(11) NOT NULL,
  `position` int(11) DEFAULT '0',
  `url` varchar(255) NOT NULL,
  `visible` tinyint(1) NOT NULL,
  `main` tinyint(1) NOT NULL DEFAULT '0',
  `date` date DEFAULT NULL,
  `notice` text,
  `name` text,
  `content` text,
  `img` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `url` (`url`),
  KEY `section_id` (`section_id`),
  CONSTRAINT `argilla_news_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `argilla_news_section` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_news_img`
--

DROP TABLE IF EXISTS `argilla_news_img`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_news_img` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `parent` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `notice` varchar(255) NOT NULL,
  `position` varchar(10) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'main',
  PRIMARY KEY (`id`),
  KEY `parent` (`parent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_news_section`
--

DROP TABLE IF EXISTS `argilla_news_section`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_news_section` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `position` int(11) DEFAULT '0',
  `url` varchar(255) NOT NULL,
  `name` text,
  `notice` text,
  `img` text,
  `visible` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_notification`
--

DROP TABLE IF EXISTS `argilla_notification`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_notification` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `index` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` text NOT NULL,
  `subject` varchar(512) NOT NULL,
  `view` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `index` (`index`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order`
--

DROP TABLE IF EXISTS `argilla_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `external_id` varchar(255) NOT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `operator_id` int(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'basket',
  `sum` decimal(10,2) NOT NULL,
  `ip` int(10) unsigned NOT NULL,
  `date_create` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_id` int(10) unsigned NOT NULL DEFAULT '7',
  `order_comment` varchar(255) NOT NULL,
  `deleted` tinyint(1) NOT NULL,
  `date_export` varchar(255) NOT NULL,
  `status_export` varchar(255) NOT NULL DEFAULT 'waiting',
  `status_for_user` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `idx_order_marketId` (`external_id`),
  CONSTRAINT `user_id` FOREIGN KEY (`user_id`) REFERENCES `argilla_user` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_delivery`
--

DROP TABLE IF EXISTS `argilla_order_delivery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_delivery` (
  `order_id` int(10) unsigned NOT NULL,
  `delivery_type_id` int(10) unsigned NOT NULL,
  `delivery_price` decimal(10,2) NOT NULL,
  `address` varchar(255) NOT NULL,
  `distance` int(11) NOT NULL,
  `free_delivery` tinyint(1) NOT NULL,
  PRIMARY KEY (`order_id`),
  KEY `delivery_type_id` (`delivery_type_id`),
  CONSTRAINT `argilla_order_delivery_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `argilla_order` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_delivery_type`
--

DROP TABLE IF EXISTS `argilla_order_delivery_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_delivery_type` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `position` int(11) DEFAULT '0',
  `short_text` varchar(255) NOT NULL,
  `notice` text,
  `minimal_price` decimal(10,2) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `free_delivery_price_limit` decimal(10,2) NOT NULL,
  `always_free_delivery` tinyint(1) NOT NULL,
  `distance_price` decimal(10,0) NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_delivery_type_item`
--

DROP TABLE IF EXISTS `argilla_order_delivery_type_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_delivery_type_item` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_delivery_type_id` int(10) unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET koi8r NOT NULL,
  `assignment_id` int(11) unsigned NOT NULL,
  `priority` int(11) unsigned NOT NULL,
  `free_limit` decimal(10,0) NOT NULL,
  `delivery_price` decimal(10,0) NOT NULL,
  `always_free_delivery` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_payment`
--

DROP TABLE IF EXISTS `argilla_order_payment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_payment` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `payment_type_id` int(10) unsigned DEFAULT NULL,
  `system_id` varchar(255) DEFAULT 'platron',
  `system_payment_type_id` int(11) DEFAULT NULL,
  `payment_id` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `captured_status` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `payment_type_id` (`payment_type_id`),
  CONSTRAINT `argilla_order_payment_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `argilla_order` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_payment_type`
--

DROP TABLE IF EXISTS `argilla_order_payment_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_payment_type` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int(10) unsigned NOT NULL,
  `name` varchar(128) NOT NULL,
  `position` int(11) DEFAULT '0',
  `icon` varchar(255) NOT NULL,
  `notice` text NOT NULL,
  `hint` text,
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  `1c_id` varchar(255) NOT NULL,
  `1c_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_payment_type_item`
--

DROP TABLE IF EXISTS `argilla_order_payment_type_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_payment_type_item` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_payment_type_id` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_product`
--

DROP TABLE IF EXISTS `argilla_order_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_product` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `name` varchar(512) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `count` int(11) NOT NULL DEFAULT '1',
  `discount` decimal(10,2) NOT NULL,
  `sum` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order` (`order_id`),
  CONSTRAINT `argilla_order_product_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `argilla_order` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_product_history`
--

DROP TABLE IF EXISTS `argilla_order_product_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_product_history` (
  `order_product_id` int(10) unsigned NOT NULL,
  `id` int(10) unsigned NOT NULL,
  `type` varchar(50) NOT NULL,
  `url` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `articul` varchar(255) NOT NULL,
  `external_id` varchar(255) NOT NULL,
  `paritition_id` int(10) unsigned NOT NULL,
  UNIQUE KEY `order_product_id` (`order_product_id`),
  KEY `product_id` (`id`),
  CONSTRAINT `id` FOREIGN KEY (`order_product_id`) REFERENCES `argilla_order_product` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_product_item`
--

DROP TABLE IF EXISTS `argilla_order_product_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_product_item` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_product_id` int(10) unsigned NOT NULL,
  `type` varchar(255) NOT NULL,
  `pk` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `value` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_product_id` (`order_product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_promo_code`
--

DROP TABLE IF EXISTS `argilla_order_promo_code`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_promo_code` (
  `order_id` int(11) NOT NULL,
  `promo_code` varchar(255) NOT NULL,
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_status`
--

DROP TABLE IF EXISTS `argilla_order_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_status` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `position` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `sysname` varchar(255) NOT NULL,
  `visible` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_order_status_history`
--

DROP TABLE IF EXISTS `argilla_order_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_order_status_history` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `old_status_id` int(11) NOT NULL,
  `new_status_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_platron_payment_type`
--

DROP TABLE IF EXISTS `argilla_platron_payment_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_platron_payment_type` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(50) NOT NULL,
  `name` varchar(128) NOT NULL,
  `position` int(11) DEFAULT '0',
  `notice` text,
  `img` varchar(255) NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product`
--

DROP TABLE IF EXISTS `argilla_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sync_id` varchar(255) NOT NULL,
  `parent` int(11) DEFAULT NULL,
  `position` int(11) DEFAULT '0',
  `url` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `articul` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `currency_id` int(10) unsigned DEFAULT NULL,
  `price_old` decimal(10,2) NOT NULL,
  `notice` text,
  `content` text,
  `visible` tinyint(1) NOT NULL,
  `spec` tinyint(1) NOT NULL,
  `novelty` tinyint(1) NOT NULL,
  `main` tinyint(1) NOT NULL,
  `discount` tinyint(1) NOT NULL,
  `dump` tinyint(1) NOT NULL,
  `archive` tinyint(1) NOT NULL,
  `xml` tinyint(1) NOT NULL,
  `sale` tinyint(1) NOT NULL,
  `video` varchar(255) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `hit` tinyint(1) NOT NULL,
  `action` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `currency_id` (`currency_id`),
  KEY `url` (`url`),
  KEY `sync_id` (`sync_id`),
  KEY `idx_product_visible` (`visible`),
  KEY `idx_product_dump` (`dump`),
  CONSTRAINT `argilla_product_ibfk_1` FOREIGN KEY (`currency_id`) REFERENCES `argilla_product_currency` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_assignment`
--

DROP TABLE IF EXISTS `argilla_product_assignment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_assignment` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `partition_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `section_id` int(10) unsigned NOT NULL,
  `type_id` int(10) unsigned NOT NULL,
  `category_id` int(10) unsigned NOT NULL,
  `collection_id` int(10) unsigned NOT NULL,
  `year_id` int(10) unsigned NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `section_id` (`section_id`),
  KEY `category_id` (`category_id`),
  KEY `collection_id` (`collection_id`),
  KEY `type_id` (`type_id`),
  KEY `visible` (`visible`),
  KEY `common` (`section_id`,`category_id`,`collection_id`,`type_id`),
  KEY `idx_product_assignment_partition_id` (`partition_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_assignment_content`
--

DROP TABLE IF EXISTS `argilla_product_assignment_content`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_assignment_content` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `section_id` int(10) unsigned NOT NULL,
  `type_id` int(10) unsigned NOT NULL,
  `category_id` int(10) unsigned NOT NULL,
  `collection_id` int(10) unsigned NOT NULL,
  `location` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `visible` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `section_id` (`section_id`),
  KEY `category_id` (`category_id`),
  KEY `collection_id` (`collection_id`),
  KEY `type_id` (`type_id`),
  KEY `location` (`location`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_category`
--

DROP TABLE IF EXISTS `argilla_product_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_category` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sync_id` varchar(255) NOT NULL,
  `position` int(11) DEFAULT NULL,
  `position_bikes` int(11) NOT NULL,
  `position_equipment` int(11) NOT NULL,
  `position_repair_parts` int(11) NOT NULL,
  `position_accessories` int(11) NOT NULL,
  `position_cardio` int(11) NOT NULL,
  `url` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `alt_name` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `img_popular` varchar(255) NOT NULL,
  `notice` text,
  `content` text,
  `group_id` int(10) unsigned DEFAULT NULL,
  `main` tinyint(4) NOT NULL DEFAULT '0',
  `popular` tinyint(1) NOT NULL,
  `warranty` smallint(1) NOT NULL DEFAULT '0' COMMENT 'Гарантия производителя',
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `argilla_product_category_ibfk_1` (`group_id`),
  KEY `sync_id` (`sync_id`),
  KEY `url` (`url`),
  CONSTRAINT `argilla_product_category_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `argilla_product_category` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_category_group`
--

DROP TABLE IF EXISTS `argilla_product_category_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_category_group` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `position` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `visible` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_collection`
--

DROP TABLE IF EXISTS `argilla_product_collection`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_collection` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sync_id` varchar(255) NOT NULL,
  `bitrix_id` int(11) NOT NULL COMMENT 'ID который был в 1С-Битрикс',
  `position` int(11) DEFAULT NULL,
  `url` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `notice` text,
  `market_category` text NOT NULL COMMENT 'Категория в ЯМаркете',
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `sync_id` (`sync_id`),
  KEY `url` (`url`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_common_association`
--

DROP TABLE IF EXISTS `argilla_product_common_association`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_common_association` (
  `pk` int(10) unsigned NOT NULL,
  `tag` varchar(255) NOT NULL,
  `association_group` varchar(255) NOT NULL DEFAULT 'default',
  UNIQUE KEY `pk_2` (`pk`,`tag`),
  KEY `pk` (`pk`),
  KEY `tag` (`tag`),
  KEY `association_group` (`association_group`),
  KEY `tag_2` (`tag`,`association_group`),
  KEY `pk_3` (`pk`,`association_group`),
  CONSTRAINT `argilla_product_common_association_ibfk_1` FOREIGN KEY (`pk`) REFERENCES `argilla_product` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_currency`
--

DROP TABLE IF EXISTS `argilla_product_currency`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_currency` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `multiplier` decimal(10,2) DEFAULT '1.00',
  `rate` decimal(10,2) NOT NULL,
  `autorate_id` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_dump`
--

DROP TABLE IF EXISTS `argilla_product_dump`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_dump` (
  `id` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_feature`
--

DROP TABLE IF EXISTS `argilla_product_feature`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_feature` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `position` int(10) unsigned NOT NULL,
  `img` varchar(255) NOT NULL,
  `img_black` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `notice` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_group`
--

DROP TABLE IF EXISTS `argilla_product_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_group` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `partition_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `position` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `alt_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_img`
--

DROP TABLE IF EXISTS `argilla_product_img`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_img` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `parent` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `notice` varchar(255) NOT NULL,
  `position` varchar(10) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'main',
  PRIMARY KEY (`id`),
  KEY `parent` (`parent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_offer`
--

DROP TABLE IF EXISTS `argilla_product_offer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_offer` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sync_id` varchar(255) NOT NULL,
  `articul` varchar(255) NOT NULL,
  `position` int(11) DEFAULT '0',
  `product_id` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `price_old` decimal(10,2) NOT NULL,
  `img` varchar(255) NOT NULL,
  `content` text,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `dump` tinyint(1) NOT NULL,
  `bitrix_product_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `product_options_ibfk_1` (`product_id`),
  KEY `idx_product_offer_sync_id` (`sync_id`),
  KEY `idx_product_offer_product_id` (`product_id`),
  KEY `idx_product_offer_dump` (`dump`),
  KEY `idx_product_offer_visible` (`visible`),
  CONSTRAINT `argilla_product_offer_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `argilla_product` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_offer_param`
--

DROP TABLE IF EXISTS `argilla_product_offer_param`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_offer_param` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `param_id` int(10) unsigned NOT NULL DEFAULT '0',
  `offer_id` int(10) unsigned NOT NULL DEFAULT '0',
  `variant_id` int(10) unsigned DEFAULT NULL,
  `value` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `value` (`param_id`,`offer_id`,`variant_id`),
  KEY `product_id` (`offer_id`),
  KEY `param_id` (`param_id`),
  KEY `variant_id` (`variant_id`),
  CONSTRAINT `argilla_product_offer_param_ibfk_7` FOREIGN KEY (`param_id`) REFERENCES `argilla_product_param_name` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `argilla_product_offer_param_ibfk_1` FOREIGN KEY (`offer_id`) REFERENCES `argilla_product_offer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `argilla_product_offer_param_ibfk_2` FOREIGN KEY (`param_id`) REFERENCES `argilla_product_param_name` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `argilla_product_offer_param_ibfk_3` FOREIGN KEY (`param_id`) REFERENCES `argilla_product_param_name` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `argilla_product_offer_param_ibfk_4` FOREIGN KEY (`param_id`) REFERENCES `argilla_product_param_name` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `argilla_product_offer_param_ibfk_5` FOREIGN KEY (`param_id`) REFERENCES `argilla_product_param_name` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `argilla_product_offer_param_ibfk_6` FOREIGN KEY (`param_id`) REFERENCES `argilla_product_param_name` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_param`
--

DROP TABLE IF EXISTS `argilla_product_param`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_param` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `param_id` int(10) unsigned NOT NULL DEFAULT '0',
  `product_id` int(10) unsigned NOT NULL DEFAULT '0',
  `variant_id` int(10) unsigned DEFAULT NULL,
  `value` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `value` (`param_id`,`product_id`,`variant_id`),
  KEY `product_id` (`product_id`),
  KEY `param_id` (`param_id`),
  KEY `variant_id` (`variant_id`),
  CONSTRAINT `argilla_product_param_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `argilla_product` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `argilla_product_param_ibfk_2` FOREIGN KEY (`param_id`) REFERENCES `argilla_product_param_name` (`id`),
  CONSTRAINT `argilla_product_param_ibfk_3` FOREIGN KEY (`variant_id`) REFERENCES `argilla_product_param_variant` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_param_assignment`
--

DROP TABLE IF EXISTS `argilla_product_param_assignment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_param_assignment` (
  `param_id` int(10) unsigned NOT NULL,
  `partition_id` int(10) unsigned NOT NULL,
  `section_id` int(10) unsigned NOT NULL,
  `type_id` int(10) unsigned NOT NULL,
  `category_id` int(10) unsigned NOT NULL,
  `collection_id` int(10) unsigned NOT NULL,
  `offer` tinyint(1) NOT NULL,
  PRIMARY KEY (`param_id`),
  KEY `section_id` (`section_id`),
  KEY `category_id` (`category_id`),
  KEY `year_id` (`collection_id`),
  KEY `type_id` (`type_id`),
  CONSTRAINT `argilla_product_param_assignment_ibfk_1` FOREIGN KEY (`param_id`) REFERENCES `argilla_product_param_name` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_param_name`
--

DROP TABLE IF EXISTS `argilla_product_param_name`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_param_name` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sync_id` varchar(255) NOT NULL,
  `parent` int(10) unsigned DEFAULT NULL,
  `position` int(11) DEFAULT '0',
  `selection_position` int(11) NOT NULL DEFAULT '0',
  `visible` tinyint(1) NOT NULL,
  `name` varchar(1024) NOT NULL,
  `notice` text NOT NULL,
  `img` varchar(255) NOT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'text',
  `key` varchar(50) NOT NULL,
  `product` tinyint(1) NOT NULL,
  `section` tinyint(1) NOT NULL,
  `section_list` tinyint(1) NOT NULL DEFAULT '0',
  `selection` tinyint(1) NOT NULL DEFAULT '0',
  `subgroup` varchar(50) NOT NULL,
  `show_popular` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `parent` (`parent`),
  KEY `sync_id` (`sync_id`),
  CONSTRAINT `argilla_product_param_name_ibfk_2` FOREIGN KEY (`parent`) REFERENCES `argilla_product_param_name` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_param_variant`
--

DROP TABLE IF EXISTS `argilla_product_param_variant`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_param_variant` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sync_id` varchar(255) NOT NULL,
  `param_id` int(10) unsigned NOT NULL,
  `name` text NOT NULL,
  `hint` varchar(255) NOT NULL,
  `notice` varchar(255) NOT NULL,
  `position` int(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `value` (`param_id`,`name`(64)),
  KEY `param_id` (`param_id`),
  KEY `sync_id` (`sync_id`),
  CONSTRAINT `argilla_product_param_variants_ibfk_1` FOREIGN KEY (`param_id`) REFERENCES `argilla_product_param_name` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_partition`
--

DROP TABLE IF EXISTS `argilla_product_partition`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_partition` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sync_id` varchar(255) NOT NULL,
  `position` int(11) DEFAULT '0',
  `url` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `notice` text,
  `text_delivery_card` text NOT NULL,
  `text_delivery_list` text NOT NULL,
  `features` text NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `sync_id` (`sync_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary table structure for view `argilla_product_search_index`
--

DROP TABLE IF EXISTS `argilla_product_search_index`;
/*!50001 DROP VIEW IF EXISTS `argilla_product_search_index`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE TABLE `argilla_product_search_index` (
 `id` tinyint NOT NULL,
  `name` tinyint NOT NULL
) ENGINE=MyISAM */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `argilla_product_section`
--

DROP TABLE IF EXISTS `argilla_product_section`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_section` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sync_id` varchar(255) NOT NULL,
  `position` int(11) DEFAULT '0',
  `url` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `notice` text,
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `sync_id` (`sync_id`),
  KEY `url` (`url`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_text`
--

DROP TABLE IF EXISTS `argilla_product_text`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_text` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '0',
  `content` text,
  `content_upper` text,
  PRIMARY KEY (`id`),
  KEY `visible` (`visible`,`url`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_tree_assignment`
--

DROP TABLE IF EXISTS `argilla_product_tree_assignment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_tree_assignment` (
  `src` varchar(50) NOT NULL,
  `src_id` int(10) unsigned NOT NULL,
  `dst` varchar(50) NOT NULL,
  `dst_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`src`,`src_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_type`
--

DROP TABLE IF EXISTS `argilla_product_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_type` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sync_id` varchar(255) NOT NULL,
  `bitrix_id` int(11) NOT NULL COMMENT 'ID который был в 1С-Битрикс',
  `position` int(11) DEFAULT '0',
  `url` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL DEFAULT '',
  `icon` varchar(255) NOT NULL,
  `icon_frame` int(11) NOT NULL,
  `notice` text,
  `market_category` text NOT NULL COMMENT 'Категория в ЯМаркете',
  `filter_notice` text NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  `show_collection_menu` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sync_id` (`sync_id`),
  KEY `url` (`url`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_type_menu`
--

DROP TABLE IF EXISTS `argilla_product_type_menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_type_menu` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type_id` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `position` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_unit`
--

DROP TABLE IF EXISTS `argilla_product_unit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_unit` (
  `type_id` int(10) NOT NULL DEFAULT '0',
  `category` varchar(255) NOT NULL DEFAULT '',
  `unit` varchar(255) NOT NULL DEFAULT 'INT'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_video`
--

DROP TABLE IF EXISTS `argilla_product_video`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_video` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `parent` int(10) unsigned NOT NULL,
  `position` varchar(10) NOT NULL DEFAULT '500',
  `type` varchar(255) NOT NULL DEFAULT 'large',
  `name` varchar(255) NOT NULL,
  `notice` text NOT NULL,
  `video` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `parent` (`parent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_product_year`
--

DROP TABLE IF EXISTS `argilla_product_year`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_product_year` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sync_id` varchar(255) NOT NULL,
  `position` int(11) DEFAULT '0',
  `url` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `notice` text,
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `sync_id` (`sync_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_promo_code`
--

DROP TABLE IF EXISTS `argilla_promo_code`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_promo_code` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `discount` decimal(5,2) NOT NULL,
  `max_product_discount_price` decimal(10,0) DEFAULT NULL,
  `notice` varchar(255) NOT NULL,
  `disposable` tinyint(1) NOT NULL,
  `used` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_promo_code_period`
--

DROP TABLE IF EXISTS `argilla_promo_code_period`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_promo_code_period` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `promo_code_id` int(11) NOT NULL,
  `position` int(11) NOT NULL DEFAULT '10',
  `name` varchar(255) NOT NULL,
  `date_from` datetime NOT NULL,
  `date_to` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `postition` (`position`),
  KEY `promo_code_id` (`promo_code_id`),
  CONSTRAINT `argilla_promo_code_period_ibfk_1` FOREIGN KEY (`promo_code_id`) REFERENCES `argilla_promo_code` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_remainder`
--

DROP TABLE IF EXISTS `argilla_remainder`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_remainder` (
  `product_sync_id` varchar(255) NOT NULL,
  `offer_sync_id` varchar(255) NOT NULL,
  `warehouse_sync_id` varchar(255) NOT NULL,
  `amount` int(11) NOT NULL,
  UNIQUE KEY `product_sync_id_2` (`product_sync_id`,`offer_sync_id`,`warehouse_sync_id`),
  KEY `product_sync_id` (`product_sync_id`),
  KEY `offer_sync_id` (`offer_sync_id`),
  KEY `warehouse_sync_id` (`warehouse_sync_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_response`
--

DROP TABLE IF EXISTS `argilla_response`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_response` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `product_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `content` text,
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `argilla_response_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `argilla_product` (`id`),
  CONSTRAINT `argilla_response_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `argilla_product` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_seo_canonical`
--

DROP TABLE IF EXISTS `argilla_seo_canonical`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_seo_canonical` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `url_mask` varchar(255) NOT NULL,
  `regular_expression` tinyint(4) NOT NULL,
  `canonical` varchar(255) NOT NULL,
  `visible` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `url_mask` (`url_mask`,`visible`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_seo_counters`
--

DROP TABLE IF EXISTS `argilla_seo_counters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_seo_counters` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `code` text CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `main` int(1) NOT NULL DEFAULT '0',
  `visible` int(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_seo_link`
--

DROP TABLE IF EXISTS `argilla_seo_link`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_seo_link` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text,
  `email` varchar(255) NOT NULL,
  `region` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `page` int(10) NOT NULL,
  `visible` int(1) unsigned NOT NULL DEFAULT '0',
  `position` int(11) DEFAULT '20',
  PRIMARY KEY (`id`),
  KEY `links_section_id_links_section_id_idx` (`section_id`),
  CONSTRAINT `links_section_id_links_section_id` FOREIGN KEY (`section_id`) REFERENCES `argilla_seo_link_section` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_seo_link_block`
--

DROP TABLE IF EXISTS `argilla_seo_link_block`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_seo_link_block` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `code` text CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `url` text CHARACTER SET utf8 COLLATE utf8_bin,
  `key` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `position` int(1) NOT NULL DEFAULT '20',
  `visible` int(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_seo_link_section`
--

DROP TABLE IF EXISTS `argilla_seo_link_section`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_seo_link_section` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `position` int(11) DEFAULT '20',
  `visible` int(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_seo_meta_mask`
--

DROP TABLE IF EXISTS `argilla_seo_meta_mask`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_seo_meta_mask` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `url_mask` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `keywords` varchar(255) NOT NULL,
  `custom` text NOT NULL,
  `header` varchar(255) NOT NULL,
  `noindex` tinyint(1) NOT NULL DEFAULT '0',
  `visible` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `url_mask` (`url_mask`,`visible`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_seo_meta_route`
--

DROP TABLE IF EXISTS `argilla_seo_meta_route`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_seo_meta_route` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `route` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `keywords` varchar(255) NOT NULL,
  `custom` text NOT NULL,
  `header` varchar(255) NOT NULL,
  `models` text NOT NULL,
  `clips` varchar(512) NOT NULL,
  `noindex` tinyint(1) NOT NULL DEFAULT '0',
  `visible` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_seo_redirect`
--

DROP TABLE IF EXISTS `argilla_seo_redirect`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_seo_redirect` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `base` varchar(255) NOT NULL,
  `target` varchar(255) NOT NULL,
  `type_id` int(11) NOT NULL,
  `counter` int(11) NOT NULL DEFAULT '0',
  `last_used` datetime NOT NULL,
  `visible` int(11) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `base` (`base`,`target`,`type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_seo_sitemap_exclusion`
--

DROP TABLE IF EXISTS `argilla_seo_sitemap_exclusion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_seo_sitemap_exclusion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `route` varchar(255) NOT NULL,
  `lastmod` tinyint(1) NOT NULL DEFAULT '0',
  `changefreq` varchar(255) NOT NULL DEFAULT 'monthly',
  `priority` decimal(5,2) NOT NULL DEFAULT '0.00',
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `route` (`route`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_seo_sitemap_route`
--

DROP TABLE IF EXISTS `argilla_seo_sitemap_route`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_seo_sitemap_route` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `route` varchar(255) NOT NULL,
  `lastmod` tinyint(1) NOT NULL DEFAULT '0',
  `changefreq` varchar(255) NOT NULL DEFAULT 'monthly',
  `priority` decimal(5,2) NOT NULL DEFAULT '0.00',
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `route` (`route`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_settings`
--

DROP TABLE IF EXISTS `argilla_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `param` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `notice` text,
  PRIMARY KEY (`id`),
  KEY `param` (`param`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_settings_grid`
--

DROP TABLE IF EXISTS `argilla_settings_grid`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_settings_grid` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `position` int(11) DEFAULT '0',
  `name` varchar(255) NOT NULL,
  `header` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `filter` tinyint(1) NOT NULL DEFAULT '0',
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_tag`
--

DROP TABLE IF EXISTS `argilla_tag`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_tag` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL COMMENT 'Тег',
  `url` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL COMMENT 'Группа',
  `catalog_visible` int(11) NOT NULL DEFAULT '1',
  `selection_visible` tinyint(1) NOT NULL DEFAULT '0',
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_UNIQUE` (`name`),
  KEY `group` (`group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_tag_item`
--

DROP TABLE IF EXISTS `argilla_tag_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_tag_item` (
  `item_id` int(10) unsigned NOT NULL,
  `tag_id` int(11) NOT NULL,
  `group` varchar(255) NOT NULL,
  PRIMARY KEY (`tag_id`,`item_id`),
  UNIQUE KEY `item_id` (`item_id`,`tag_id`,`group`),
  KEY `fk_product_tag` (`tag_id`),
  CONSTRAINT `fk_product_tag` FOREIGN KEY (`tag_id`) REFERENCES `argilla_tag` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_text_block`
--

DROP TABLE IF EXISTS `argilla_text_block`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_text_block` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `location` varchar(255) NOT NULL DEFAULT '',
  `name` varchar(255) NOT NULL,
  `position` int(11) DEFAULT '0',
  `url` varchar(255) NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  `content` text,
  `img` varchar(255) NOT NULL,
  `auto_created` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_user`
--

DROP TABLE IF EXISTS `argilla_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_user` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `date_create` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `login` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `restore_code` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'user',
  `minishop_operator` tinyint(1) NOT NULL DEFAULT '0',
  `callcenter_operator` tinyint(1) NOT NULL,
  `callcenter_operator_id` varchar(255) NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `subscribed` int(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `email` (`email`),
  KEY `login` (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_user_profile`
--

DROP TABLE IF EXISTS `argilla_user_profile`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_user_profile` (
  `user_id` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `patronymic` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `birthday` date DEFAULT NULL,
  `discount` decimal(5,2) NOT NULL,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `argilla_user_profile_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `argilla_user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_user_social`
--

DROP TABLE IF EXISTS `argilla_user_social`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_user_social` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `date_create` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `service_name` varchar(255) NOT NULL,
  `service_id` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_vacancy`
--

DROP TABLE IF EXISTS `argilla_vacancy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_vacancy` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `content` text,
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_vacancy_file`
--

DROP TABLE IF EXISTS `argilla_vacancy_file`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_vacancy_file` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `parent` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `size` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `parent` (`parent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `argilla_warehouse`
--

DROP TABLE IF EXISTS `argilla_warehouse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `argilla_warehouse` (
  `sync_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `name_site` varchar(255) NOT NULL,
  `show_on_user_table` tinyint(1) NOT NULL,
  UNIQUE KEY `sync_id` (`sync_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--

--

--
-- Final view structure for view `argilla_product_search_index`
--

/*!50001 DROP TABLE IF EXISTS `argilla_product_search_index`*/;
/*!50001 DROP VIEW IF EXISTS `argilla_product_search_index`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=CURRENT_USER SQL SECURITY DEFINER */
/*!50001 VIEW `argilla_product_search_index` AS select `p`.`id` AS `id`,cast(concat_ws(' ',`p`.`name`,`p`.`articul`,`s`.`name`,`c`.`name`) as char charset utf8) AS `name` from (((`argilla_product` `p` join `argilla_product_assignment` `a` on((`p`.`id` = `a`.`product_id`))) left join `argilla_product_section` `s` on((`a`.`section_id` = `s`.`id`))) left join `argilla_product_category` `c` on((`a`.`category_id` = `c`.`id`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


