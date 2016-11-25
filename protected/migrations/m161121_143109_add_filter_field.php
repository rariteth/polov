<?php

class m161121_143109_add_filter_field extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE IF NOT EXISTS `{{filter}}` (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `description` varchar(255) NOT NULL,
      `source` varchar(255) NOT NULL,
      `source_id` int(10) unsigned NOT NULL,
      `destination` varchar(255) NOT NULL,
      `query` text NOT NULL,
      `exclude` tinyint(1) NOT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB  DEFAULT CHARSET=utf8 ;");
	}

	public function down()
	{
		echo "m161121_143109_add_filter_field does not support migration down.\n";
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