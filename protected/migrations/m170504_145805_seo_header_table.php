<?php

class m170504_145805_seo_header_table extends CDbMigration
{
	public function up()
	{
	  $this->execute('CREATE TABLE IF NOT EXISTS `{{seo_header}}` (
      `parameter` varchar(255) NOT NULL,
      `value` varchar(255) NOT NULL,
      `header` varchar(255) NOT NULL,
      `template` varchar(512) NOT NULL,
      PRIMARY KEY (`parameter`,`value`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;');
	}

	public function down()
	{
		echo "m170504_145805_seo_header_table does not support migration down.\n";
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