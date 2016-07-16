<?php

class m160716_102112_add_field_short_text extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{order_delivery_type}}` ADD  `short_text` VARCHAR( 255 ) NOT NULL AFTER  `position`");
	}

	public function down()
	{
		echo "m160716_102112_add_field_short_text does not support migration down.\n";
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