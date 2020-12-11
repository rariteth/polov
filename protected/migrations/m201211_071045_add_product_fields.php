<?php

class m201211_071045_add_product_fields extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `product` ADD COLUMN `xml_sales_notes` TEXT NOT NULL");
	  $this->execute("ALTER TABLE `product` ADD COLUMN `delivery_time` TEXT NOT NULL");
	}

	public function down()
	{
		echo "m201211_071045_add_product_fields does not support migration down.\n";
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