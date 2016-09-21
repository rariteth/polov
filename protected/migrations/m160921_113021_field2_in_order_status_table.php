<?php

class m160921_113021_field2_in_order_status_table extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{order_status}}` ADD  `1c_status` VARCHAR( 255 ) NOT NULL AFTER  `visible`");
		$this->execute("ALTER TABLE  `{{order_status}}` ADD  `1c_name` VARCHAR( 255 ) NOT NULL");
	}

	public function down()
	{
		echo "m160921_113021_field2_in_order_status_table does not support migration down.\n";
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