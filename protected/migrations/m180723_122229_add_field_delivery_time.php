<?php

class m180723_122229_add_field_delivery_time extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{product_collection}}` ADD  `delivery_time` VARCHAR( 255 ) NOT NULL AFTER  `name` ;");
	}

	public function down()
	{
		echo "m180723_122229_add_field_delivery_time does not support migration down.\n";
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