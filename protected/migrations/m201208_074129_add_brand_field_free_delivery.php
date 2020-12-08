<?php

class m201208_074129_add_brand_field_free_delivery extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `product_category` ADD COLUMN `free_delivery` int(1) NOT NULL");
	}

	public function down()
	{
		echo "m201208_074129_add_brand_field_free_delivery does not support migration down.\n";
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