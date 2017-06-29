<?php

class m170628_100839_add_chache_url_table extends CDbMigration
{
	public function up()
	{
		$this->execute("CREATE TABLE IF NOT EXISTS `{{cache_url}}` (
			`id` int(10) unsigned NOT NULL AUTO_INCREMENT,
		  `url` varchar(255) NOT NULL COMMENT 'Url',
		  PRIMARY KEY (`id`)
		) ENGINE=InnoDB  DEFAULT CHARSET=utf8 ;");
	}

	public function down()
	{
		echo "m170628_100839_add_chache_url_table does not support migration down.\n";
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