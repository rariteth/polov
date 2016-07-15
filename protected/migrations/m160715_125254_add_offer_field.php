<?php

class m160715_125254_add_offer_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_offer}}` ADD  `bitrix_product_id` INT NOT NULL AFTER  `visible`");
		$this->execute("ALTER TABLE  `{{product_offer}}` ADD  `url` VARCHAR( 255 ) NOT NULL AFTER  `name`");
	}

	public function down()
	{
		echo "m160715_125254_add_offer_field does not support migration down.\n";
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