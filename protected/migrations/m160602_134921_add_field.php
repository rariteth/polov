<?php

class m160602_134921_add_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product}}` ADD `model` VARCHAR( 255 ) NOT NULL AFTER  `content`");
		$this->execute("ALTER TABLE `{{product}}` ADD `name_1c` VARCHAR( 255 ) NOT NULL AFTER  `name`");
		$this->execute("ALTER TABLE `{{product}}` ADD `name_market` VARCHAR( 255 ) NOT NULL AFTER  `name_1c`");
		$this->execute("ALTER TABLE `{{product}}` ADD `name_full` VARCHAR( 255 ) NOT NULL AFTER  `name`");
	}

	public function down()
	{
		echo "m160602_134921_add_field does not support migration down.\n";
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