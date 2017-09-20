<?php

class m170919_121039_add_field_condition_type extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{similar_item}}` CHANGE  `filter_type`  `condition_type` VARCHAR( 10 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT  'should'");
	}

	public function down()
	{
		echo "m170919_121039_add_field_condition_type does not support migration down.\n";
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