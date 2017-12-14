<?php

class m171213_085257_add_field_value_type extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{similar_item}}` ADD `value_type` ENUM(  'OR',  'AND' ) NOT NULL DEFAULT  'OR';");
	}

	public function down()
	{
		echo "m171213_085257_add_field_value_type does not support migration down.\n";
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