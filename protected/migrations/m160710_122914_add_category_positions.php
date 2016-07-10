<?php

class m160710_122914_add_category_positions extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_category}}` CHANGE `filter_position` `position_bikes` INT( 11 ) NOT NULL");
		$this->execute("ALTER TABLE `{{product_category}}` ADD `position_equipment` INT NOT NULL AFTER `position_bikes`,
																											 ADD `position_repair_parts` INT NOT NULL AFTER `position_equipment`,
																											 ADD `position_accessories` INT NOT NULL AFTER `position_repair_parts`");
	}

	public function down()
	{
		echo "m160710_122914_add_category_positions does not support migration down.\n";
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