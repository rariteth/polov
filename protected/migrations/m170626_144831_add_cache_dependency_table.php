<?php

class m170626_144831_add_cache_dependency_table extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{cache_dependency}}` (
				`id` varchar(255) CHARACTER SET utf8 NOT NULL,
			  `last_modify` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE CURRENT_TIMESTAMP
			) ENGINE=InnoDB DEFAULT CHARSET=utf8");

		$this->execute("INSERT INTO `{{cache_dependency}}` (`id`, `last_modify`) VALUES('filter', '2017-06-26 14:46:22')");
	}

	public function down()
	{
		echo "m170626_144831_add_cache_dependency_table does not support migration down.\n";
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