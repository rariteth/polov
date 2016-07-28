<?php

class m160728_095206_change_order_payment_table extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{order_payment}}` CHANGE  `payment_type_id`  `payment_type_id` INT( 10 ) UNSIGNED NULL");
		$this->execute("ALTER TABLE  `{{order_payment}}` DROP FOREIGN KEY  `sportiv_order_payment_ibfk_2` ;");
	}

	public function down()
	{
		echo "m160728_095206_change_order_payment_table does not support migration down.\n";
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