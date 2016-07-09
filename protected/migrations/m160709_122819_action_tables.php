<?php

class m160709_122819_action_tables extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{action}}` (
											`id` int(11) NOT NULL AUTO_INCREMENT,
											`position` int(11) NOT NULL DEFAULT '10',
											`name` varchar(255) NOT NULL,
											`url` varchar(255) NOT NULL,
											`img` varchar(255) NOT NULL,
											`visible` tinyint(1) NOT NULL DEFAULT '1',
											PRIMARY KEY (`id`),
											KEY `postition` (`position`)
										) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;");

		$this->execute("CREATE TABLE IF NOT EXISTS `{{action_period}}` (
											`id` int(11) NOT NULL AUTO_INCREMENT,
											`action_id` int(11) NOT NULL,
											`position` int(11) NOT NULL DEFAULT '10',
											`name` varchar(255) NOT NULL,
											`date_from` datetime NOT NULL,
											`date_to` datetime NOT NULL,
											PRIMARY KEY (`id`),
											KEY `postition` (`position`),
											KEY `action_id` (`action_id`)
										) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;");

		$this->execute("ALTER TABLE `{{action_period}}` ADD CONSTRAINT `{{action_period_ibfk_1}}` FOREIGN KEY (`action_id`) REFERENCES `{{action}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;");
		$this->execute("ALTER TABLE `{{action}}` ADD `notice` TEXT NOT NULL AFTER `name`, ADD `content` TEXT NOT NULL AFTER `notice`");
		$this->execute("ALTER TABLE `{{action}}` ADD `timer_until` DATETIME NOT NULL AFTER `img`");
	}

	public function down()
	{
		echo "m160709_122819_action_tables does not support migration down.\n";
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