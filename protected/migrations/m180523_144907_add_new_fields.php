<?php

class m180523_144907_add_new_fields extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{order_delivery_type}}` ADD  `min_delivery_period` INT NOT NULL AFTER  `distance_price`");
	  $this->execute("ALTER TABLE  `{{order_delivery_type}}` ADD  `max_delivery_period` INT NOT NULL AFTER  `min_delivery_period`");
	  $this->execute("ALTER TABLE  `{{order_delivery_type_item}}` ADD  `min_delivery_period` INT NOT NULL AFTER  `always_free_delivery`");
	  $this->execute("ALTER TABLE  `{{order_delivery_type_item}}` ADD  `max_delivery_period` INT NOT NULL AFTER  `min_delivery_period`");
	}

	public function down()
	{
		echo "m180523_144907_add_new_fields does not support migration down.\n";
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