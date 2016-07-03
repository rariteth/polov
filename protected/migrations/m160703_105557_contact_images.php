<?php

class m160703_105557_contact_images extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{contact_image}}` (
										`id` int(10) NOT NULL AUTO_INCREMENT,
										`parent` int(10) unsigned NOT NULL,
										`name` varchar(255) NOT NULL,
										`size` varchar(50) NOT NULL,
										`type` varchar(255) NOT NULL DEFAULT 'main',
										`notice` varchar(255) NOT NULL,
										`position` varchar(10) DEFAULT NULL,
										PRIMARY KEY (`id`),
										KEY `parent` (`parent`)
									) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;");
	}

	public function down()
	{
		echo "m160703_105557_contact_images does not support migration down.\n";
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