<?php

class m160921_112729_field_in_order_status_table extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{order_status}}` ADD  `visible` TINYINT( 1 ) NOT NULL ;");
	}

	public function down()
	{
		echo "m160921_112729_field_in_order_status_table does not support migration down.\n";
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