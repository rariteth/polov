<?php

class m160910_082149_changeOrderHistory extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{order_product_history}}` CHANGE  `product_id`  `id` INT( 10 ) UNSIGNED NOT NULL ;");
		$this->execute("ALTER TABLE  `{{order_product_history}}` ADD `type` VARCHAR( 50 ) NOT NULL AFTER  `id` ");
		$this->execute("ALTER TABLE  `{{order_product_history}}` ADD `other_json` TEXT NOT NULL AFTER  `articul` ;");
	}

	public function down()
	{
		echo "m160910_082149_changeOrderHistory does not support migration down.\n";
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