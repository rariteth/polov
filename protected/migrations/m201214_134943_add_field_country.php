<?php

class m201214_134943_add_field_country extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `product_category` ADD COLUMN `country` VARCHAR(255) NOT NULL");
	}

	public function down()
	{
		echo "m201214_134943_add_field_country does not support migration down.\n";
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