<?php

class m160809_070333_add_banner_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{banner}}` ADD  `group` VARCHAR( 255 ) NOT NULL AFTER  `location` , ADD INDEX (  `group` ) ;");
	}

	public function down()
	{
		echo "m160809_070333_add_banner_field does not support migration down.\n";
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