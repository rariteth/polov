<?php

class m160808_125953_add_field_used extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{promo_code}}` ADD  `used` INT NOT NULL AFTER  `disposable`");
	}

	public function down()
	{
		echo "m160808_125953_add_field_used does not support migration down.\n";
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