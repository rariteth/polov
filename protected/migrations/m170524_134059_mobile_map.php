<?php

class m170524_134059_mobile_map extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{contact}}` ADD  `mobile_map` TEXT NOT NULL AFTER  `map` ;");
	}

	public function down()
	{
		echo "m170524_134059_mobile_map does not support migration down.\n";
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