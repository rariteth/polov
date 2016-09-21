<?php

class m160921_113540_field_in_order_payment_type_table extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `sportiv_order_payment_type` ADD  `1c_id` VARCHAR( 255 ) NOT NULL AFTER  `visible` ;");
		$this->execute("ALTER TABLE  `sportiv_order_payment_type` ADD  `1c_name` VARCHAR( 255 ) NOT NULL AFTER  `1c_id`;");
	}

	public function down()
	{
		echo "m160921_113540_field_in_order_payment_type_table does not support migration down.\n";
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