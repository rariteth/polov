<?php

class m201228_082541_field_for_all_products extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `promo_code` ADD COLUMN `for_all_products` TINYINT(1) NOT NULL");
	}

	public function down()
	{
		echo "m201228_082541_field_for_all_products does not support migration down.\n";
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