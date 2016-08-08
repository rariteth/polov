<?php

class m160808_150205_add_table extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{order_promo_code}}` (
		  `order_id` int(11) NOT NULL,
		  `promo_code` varchar(255) NOT NULL,
		  KEY `order_id` (`order_id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
	}

	public function down()
	{
		echo "m160808_150205_add_table does not support migration down.\n";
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