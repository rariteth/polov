<?php

class m160710_121515_add_remainders_tables extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{warehouse}}` (
			  `sync_id` varchar(255) NOT NULL,
			  `name` varchar(255) NOT NULL,
			  `name_site` varchar(255) NOT NULL
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

		$this->execute("ALTER TABLE `{{warehouse}}` ADD PRIMARY KEY (  `sync_id` )");

		$this->execute("CREATE TABLE IF NOT EXISTS `{{remainder}}` (
			  `product_sync_id` varchar(255) NOT NULL,
			  `offer_sync_id` varchar(255) NOT NULL,
			  `warehouse_sync_id` varchar(255) NOT NULL,
			  `amount` int(11) NOT NULL,
			  UNIQUE KEY `product_sync_id_2` (`product_sync_id`,`offer_sync_id`,`warehouse_sync_id`),
			  KEY `product_sync_id` (`product_sync_id`),
			  KEY `offer_sync_id` (`offer_sync_id`),
			  KEY `warehouse_sync_id` (`warehouse_sync_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;");


		$this->execute("ALTER TABLE `{{warehouse}}` DROP PRIMARY KEY");
		$this->execute("ALTER TABLE  `{{warehouse}}` ADD UNIQUE (`sync_id`)");
	}

	public function down()
	{
		echo "m160710_121515_add_remainders_tables does not support migration down.\n";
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