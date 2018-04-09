<?php

class m180409_093526_add_product_icons extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product}}` ADD `free_delivery` TINYINT( 1 ) NOT NULL AFTER `quick_delivery`");
	}

	public function down()
	{
		echo "m180409_093526_add_product_icons does not support migration down.\n";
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