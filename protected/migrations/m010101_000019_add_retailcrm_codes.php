<?php

class m010101_000019_add_retailcrm_codes extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{order_delivery_type}}` ADD `retailcrm_code` VARCHAR(255) NOT NULL");
	  $this->execute("ALTER TABLE `{{order_payment_type}}` ADD `retailcrm_code` VARCHAR(255) NOT NULL");
	  $this->execute("ALTER TABLE `{{product_unit}}` ADD `retailcrm_code` VARCHAR(255) NOT NULL");
	}

	public function down()
	{
		echo "m010101_000019_add_retailcrm_codes does not support migration down.\n";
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