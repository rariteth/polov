<?php

class m161208_112348_add_field_free_delivery extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{order_delivery_type_item}}` ADD  `always_free_delivery` TINYINT( 1 ) NOT NULL AFTER `delivery_price`");
	}

	public function down()
	{
		echo "m161208_112348_add_field_free_delivery does not support migration down.\n";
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