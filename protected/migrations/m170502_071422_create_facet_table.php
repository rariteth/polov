<?php

class m170502_071422_create_facet_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("CREATE TABLE IF NOT EXISTS `{{faceted_variant}}` (
      `parameter` varchar(255) NOT NULL,
      `variant` varchar(255) NOT NULL,
      `alias` varchar(255) NOT NULL,
      PRIMARY KEY (`parameter`,`variant`),
      UNIQUE KEY `parameter` (`parameter`,`alias`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
	}

	public function down()
	{
		echo "m170502_071422_create_facet_table does not support migration down.\n";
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