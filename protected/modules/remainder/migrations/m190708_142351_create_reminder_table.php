<?php

class m190708_142351_create_reminder_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE `{{remainder}}` (
      `product_sync_id` varchar(255) NOT NULL,
      `offer_sync_id` varchar(255) NOT NULL,
      `warehouse_sync_id` varchar(255) NOT NULL,
      `amount` int(11) NOT NULL,
      UNIQUE KEY `product_sync_id_2` (`product_sync_id`,`offer_sync_id`,`warehouse_sync_id`),
      KEY `product_sync_id` (`product_sync_id`),
      KEY `offer_sync_id` (`offer_sync_id`),
      KEY `warehouse_sync_id` (`warehouse_sync_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    $this->execute("CREATE TABLE `warehouse` (
      `sync_id` varchar(255) NOT NULL,
      `position` int(11) NOT NULL,
      `name` varchar(255) NOT NULL,
      `name_site` varchar(255) NOT NULL,
      `show_for_user` tinyint(1) NOT NULL,
      UNIQUE KEY `sync_id` (`sync_id`)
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