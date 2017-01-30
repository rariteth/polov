<?php

class m161229_113546_add_field_url extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{wait_incoming_form}}` ADD  `product_url` VARCHAR( 255 ) NOT NULL AFTER `product_name`");
	}

	public function down()
	{
		echo "m161229_113546_add_field_url does not support migration down.\n";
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