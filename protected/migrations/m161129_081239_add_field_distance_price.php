<?php

class m161129_081239_add_field_distance_price extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{order_delivery_type}}` ADD `distance_price` DECIMAL( 10.2 ) NOT NULL AFTER  `always_free_delivery`");
	  $this->execute("ALTER TABLE `{{order_delivery}}` ADD `distance` INT NOT NULL AFTER  `address`");
	}

	public function down()
	{
		echo "m161129_081239_add_field_distance_price does not support migration down.\n";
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