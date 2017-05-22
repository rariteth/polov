<?php

class m170519_134648_create_table extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{rating}}` (
			`id` int(11) NOT NULL AUTO_INCREMENT,
		  `sysname` varchar(255) NOT NULL,
		  `notice` varchar(255) NOT NULL,
		  PRIMARY KEY (`id`),
		  UNIQUE KEY `unique_sysname` (`sysname`)
		) ENGINE=InnoDB  DEFAULT CHARSET=utf8 ");
	}

	public function down()
	{
		echo "m170519_134648_create_table does not support migration down.\n";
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