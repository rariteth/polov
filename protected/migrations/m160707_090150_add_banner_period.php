<?php

class m160707_090150_add_banner_period extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{banner_period}}` (
											`id` int(11) NOT NULL AUTO_INCREMENT,
											`banner_id` int(11) NOT NULL,
											`position` int(11) NOT NULL DEFAULT '10',
											`name` varchar(255) NOT NULL,
											`date_from` datetime NOT NULL,
											`date_to` datetime NOT NULL,
											PRIMARY KEY (`id`),
											KEY `postition` (`position`),
											KEY `banner_id` (`banner_id`)
										) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;");

		$this->execute("ALTER TABLE `{{banner_period}}` ADD CONSTRAINT `sportiv_banner_period_ibfk_1` FOREIGN KEY (`banner_id`) REFERENCES `{{banner}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;");
	}

	public function down()
	{
		echo "m160707_090150_add_banner_period does not support migration down.\n";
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