<?php

class m180524_081444_add_delivery_fields extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{order_delivery_type_item}}` ADD  `distance_price` INT NULL AFTER  `always_free_delivery`");
	}

	public function down()
	{
		echo "m180524_081444_add_delivery_fields does not support migration down.\n";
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