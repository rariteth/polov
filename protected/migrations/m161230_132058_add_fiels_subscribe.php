<?php

class m161230_132058_add_fiels_subscribe extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{user}}` ADD  `subscribed` INT( 1 ) NOT NULL AFTER  `visible` ;");
	}

	public function down()
	{
		echo "m161230_132058_add_fiels_subscribe does not support migration down.\n";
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