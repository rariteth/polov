<?php

class m010101_000020_order_product_extended extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{order_product}}` ADD `properties` MEDIUMTEXT NOT NULL COMMENT 'JSON'");
	}

	public function down()
	{
		echo "m010101_000020_order_product_extended does not support migration down.\n";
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