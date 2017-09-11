<?php

class m170821_134359_add_retail_crm_status_table extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{retailcrm_status}}` (
			  `code` varchar(255) NOT NULL,
			  `order_status_id` int(10) unsigned DEFAULT NULL,
			  PRIMARY KEY (`code`),
			  KEY `order_status_id` (`order_status_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

		$this->execute("INSERT INTO `{{retailcrm_status}}` (`code`, `order_status_id`) VALUES
			('approval', 1),
			('new', 1),
			('assembling', 2),
			('delivery', 5),
			('cancel', 6),
			('complete', 7)");
	}

	public function down()
	{
		echo "m170821_134359_add_retail_crm_status_table does not support migration down.\n";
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