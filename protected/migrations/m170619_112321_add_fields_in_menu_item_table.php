<?php

class m170619_112321_add_fields_in_menu_item_table extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{menu_item}}` ADD `img` VARCHAR( 255 ) NOT NULL AFTER `position`");
		$this->execute("ALTER TABLE `{{menu_item}}` ADD `css_class` VARCHAR( 255 ) NOT NULL AFTER  `img`");
	}

	public function down()
	{
		echo "m170619_112321_add_fields_in_menu_item_table does not support migration down.\n";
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