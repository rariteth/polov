<?php

class m160726_133659_add_promo_code extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{promo_code}}` (
		  `id` int(11) NOT NULL AUTO_INCREMENT,
		  `code` varchar(255) NOT NULL,
		  `discount` decimal(5,2) NOT NULL,
		  `notice` varchar(255) NOT NULL,
		  `disposable` tinyint(1) NOT NULL,
		  `active` tinyint(1) NOT NULL,
		  PRIMARY KEY (`id`),
		  KEY `code` (`code`)
		) ENGINE=InnoDB  DEFAULT CHARSET=utf8");

		$this->execute("CREATE TABLE IF NOT EXISTS `{{promo_code_period}}` (
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  `promo_code_id` int(11) NOT NULL,
			  `position` int(11) NOT NULL DEFAULT '10',
			  `name` varchar(255) NOT NULL,
			  `date_from` datetime NOT NULL,
			  `date_to` datetime NOT NULL,
			  PRIMARY KEY (`id`),
			  KEY `postition` (`position`),
			  KEY `promo_code_id` (`promo_code_id`)
			) ENGINE=InnoDB  DEFAULT CHARSET=utf8");

		$this->execute("ALTER TABLE `{{promo_code_period}}` ADD CONSTRAINT `{{promo_code_period_ibfk_1}}` FOREIGN KEY (`promo_code_id`) REFERENCES `{{promo_code}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;");
	}

	public function down()
	{
		echo "m160726_133659_add_promo_code does not support migration down.\n";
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