<?php

class m171123_154019_add_elastic_search_table extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{search}}` (
		  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		  `boost` float NOT NULL,
		  `name` varchar(255) NOT NULL,
		  `parameter` varchar(255) NOT NULL,
		  `field_type` varchar(10) NOT NULL,
		  `data_type` varchar(10) NOT NULL DEFAULT 'string',
		  `visible` tinyint(1) NOT NULL DEFAULT '1',
		  PRIMARY KEY (`id`)
		) ENGINE=InnoDB  DEFAULT CHARSET=utf8;");
	}

	public function down()
	{
		echo "m171123_154019_add_elastic_search_table does not support migration down.\n";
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