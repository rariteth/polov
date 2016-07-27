<?php

class m160727_083506_add extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{product_type}}` ADD `icon` VARCHAR( 255 ) NOT NULL AFTER  `img`");
	}

	public function down()
	{
		echo "m160727_083506_add does not support migration down.\n";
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