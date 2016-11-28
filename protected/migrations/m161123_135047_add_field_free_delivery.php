<?php

class m161123_135047_add_field_free_delivery extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{order_delivery}}` ADD  `free_delivery` TINYINT( 1 ) NOT NULL AFTER  `address`");
	}

	public function down()
	{
		echo "m161123_135047_add_field_free_delivery does not support migration down.\n";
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