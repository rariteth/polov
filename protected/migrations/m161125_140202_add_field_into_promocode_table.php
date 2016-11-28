<?php

class m161125_140202_add_field_into_promocode_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("alter table `{{promo_code}}` add column `max_product_discount_price` decimal (10.2) after `discount`");
	}

	public function down()
	{
		echo "m161125_140202_add_field_into_promocode_table does not support migration down.\n";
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