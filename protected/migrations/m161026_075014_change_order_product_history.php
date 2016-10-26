<?php

class m161026_075014_change_order_product_history extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{order_product_history}}` DROP  `other_json` ;");
		$this->execute("ALTER TABLE  `{{order_product_history}}` ADD  `external_id` VARCHAR( 255 ) NOT NULL ;");
	}

	public function down()
	{
		echo "m161026_075014_change_order_product_history does not support migration down.\n";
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