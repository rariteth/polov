<?php

class m171219_114703_change_field_type extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{similar_item}}` CHANGE  `value`  `value` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL");
	}

	public function down()
	{
		echo "m171219_114703_change_field_type does not support migration down.\n";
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