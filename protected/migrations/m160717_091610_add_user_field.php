<?php

class m160717_091610_add_user_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{user}}` ADD  `callcenter_operator` TINYINT( 1 ) NOT NULL AFTER  `type`");
	}

	public function down()
	{
		echo "m160717_091610_add_user_field does not support migration down.\n";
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