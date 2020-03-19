<?php
// protected/yiic migrate up --migrationPath=frontend.modules.remainder.migrations
class m190708_142351_create_reminder_table extends CDbMigration
{
  public function up()
  {
    $this->execute("CREATE TABLE `{{merchant}}` (
      `id` int(10) UNSIGNED NOT NULL,
      `name` varchar(255) NOT NULL COMMENT 'Название',
      `description` text NOT NULL COMMENT 'Описание',
      `code` varchar(255) NOT NULL COMMENT 'Код'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

    $this->execute("INSERT INTO `{{merchant}}` (`id`, `name`, `description`, `code`) VALUES (1, 'Платильшик 1', 'Платильшик по умполчанию', 'default')");

    $this->execute("CREATE TABLE `{{warehouse}}` (
      `sync_id` varchar(255) NOT NULL,"
      //`dealer_code` varchar(50) NOT NULL,
      ."`position` int(11) NOT NULL,
      `name` varchar(255) NOT NULL,
      `name_site` varchar(255) NOT NULL,
      `show_for_user` tinyint(1) NOT NULL,
      `address` text NOT NULL,
      `time_work` varchar(255) NOT NULL,
      `delivery_days` varchar(255) NOT NULL,
      `phones` text NOT NULL COMMENT 'json',
      `coordinates` varchar(255) NOT NULL,
      `city_id` int(11) NOT NULL,
      `merchant_id` int(10) UNSIGNED NOT NULL,
      `email` varchar(255) NOT NULL,
      `contact_person` varchar(255) NOT NULL,
       KEY PRIMARY KEY (`sync_id`)   
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");


    $this->execute("CREATE TABLE `{{remainder}}` (
  `product_sync_id` varchar(255) NOT NULL,
  `offer_sync_id` varchar(255) NOT NULL,
  `warehouse_sync_id` varchar(255) NOT NULL,"
      /*`dealer_code` varchar(50) NOT NULL,
      `dealer_offer_id` varchar(50) NOT NULL,
      `shop_offer_id` varchar(50) NOT NULL,
      `dealer_offer_article` varchar(50) NOT NULL,
      `shop_offer_article` varchar(50) NOT NULL,*/
      ."`amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `price` decimal(10,2) NOT NULL,
  `last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `product_sync_id_2` (`product_sync_id`,`offer_sync_id`,`warehouse_sync_id`),
  KEY `product_sync_id` (`product_sync_id`),
  KEY `offer_sync_id` (`offer_sync_id`),
  KEY `warehouse_sync_id` (`warehouse_sync_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
  }

  public function down()
  {
    echo "m190708_142351_create_reminder_table does not support migration down.\n";

    return false;
  }

  /*
  // Use safeUp/safeDown to do migration with transaction
  public function safeUp()
  {
  }

  public function safeDown()
  {
  }
  */
}