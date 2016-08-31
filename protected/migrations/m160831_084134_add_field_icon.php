<?php

class m160831_084134_add_field_icon extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{order_delivery_type_item}}` (
			  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			  `order_delivery_type_id` int(10) unsigned NOT NULL,
			  `name` varchar(255) CHARACTER SET utf8 NOT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB  DEFAULT CHARSET=utf8 ;
			");

		$this->execute("ALTER TABLE  `sportiv_order_payment_type` ADD  `icon` VARCHAR( 255 ) NOT NULL AFTER  `position` ;");
		$this->execute("CREATE TABLE IF NOT EXISTS `{{order_payment_type_item}}` (
					  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
					  `order_payment_type_id` int(10) unsigned NOT NULL,
					  `name` varchar(255) CHARACTER SET utf8 NOT NULL,
					  PRIMARY KEY (`id`)
					) ENGINE=InnoDB  DEFAULT CHARSET=utf8;
		");
	}

	public function down()
	{
		echo "m160831_084134_add_field_icon does not support migration down.\n";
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