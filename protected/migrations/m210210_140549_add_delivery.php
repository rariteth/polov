<?php

class m210210_140549_add_delivery extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `product_section` ADD `delivery` MEDIUMTEXT NOT NULL AFTER `visible`");
	}

	public function down()
	{
		echo "m210210_140549_add_delivery does not support migration down.\n";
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