<?php

class m160518_125324_add extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{product_partition}}` (
			  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `sync_id` varchar(255) NOT NULL,
			  `position` int(11) DEFAULT '0',
			  `url` varchar(255) NOT NULL,
			  `name` varchar(255) NOT NULL,
			  `notice` text,
			  `visible` tinyint(1) NOT NULL DEFAULT '0',
			  PRIMARY KEY (`id`),
			  KEY `sync_id` (`sync_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8");

		$this->execute("ALTER TABLE  `{{product_assignment}}` ADD  `partition_id` INT UNSIGNED NOT NULL AFTER  `id`");

		$this->execute("CREATE TABLE IF NOT EXISTS `{{product_year}}` (
			  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `sync_id` varchar(255) NOT NULL,
			  `position` int(11) DEFAULT '0',
			  `url` varchar(255) NOT NULL,
			  `name` varchar(255) NOT NULL,
			  `notice` text,
			  `visible` tinyint(1) NOT NULL DEFAULT '0',
			  PRIMARY KEY (`id`),
			  KEY `sync_id` (`sync_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8");

		$this->execute("ALTER TABLE  `{{product_assignment}}` ADD  `year_id` INT UNSIGNED NOT NULL AFTER  `collection_id`");

		$this->execute("ALTER TABLE  `{{product}}` ADD `sync_id` VARCHAR( 255 ) NOT NULL AFTER `id`");
		$this->execute("ALTER TABLE  `{{product}}` ADD INDEX (`sync_id`)");

		$this->execute("ALTER TABLE  `{{product_section}}` ADD `sync_id` VARCHAR( 255 ) NOT NULL AFTER  `id`");
		$this->execute("ALTER TABLE  `{{product_section}}` ADD INDEX (  `sync_id` )");

		$this->execute("ALTER TABLE  `{{product_category}}` ADD `sync_id` VARCHAR( 255 ) NOT NULL AFTER  `id`");
		$this->execute("ALTER TABLE  `{{product_category}}` ADD INDEX (  `sync_id` )");

		$this->execute("ALTER TABLE  `{{product_collection}}` ADD  `sync_id` VARCHAR( 255 ) NOT NULL AFTER  `id`");
		$this->execute("ALTER TABLE  `{{product_collection}}` ADD INDEX (  `sync_id` )");

		$this->execute("ALTER TABLE  `{{product_type}}` ADD `sync_id` VARCHAR( 255 ) NOT NULL AFTER  `id`");
		$this->execute("ALTER TABLE  `{{product_type}}` ADD INDEX (  `sync_id` )");

		$this->execute("ALTER TABLE  `{{product_param_name}}` ADD  `sync_id` VARCHAR( 255 ) NOT NULL AFTER  `id`");
		$this->execute("ALTER TABLE  `{{product_param_name}}` ADD INDEX (  `sync_id` )");

		$this->execute("ALTER TABLE  `{{product_param_variant}}` ADD  `sync_id` VARCHAR( 255 ) NOT NULL AFTER  `id`");
		$this->execute("ALTER TABLE  `{{product_param_variant}}` ADD INDEX (  `sync_id` )");
	}

	public function down()
	{
		echo "m160518_125324_add does not support migration down.\n";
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