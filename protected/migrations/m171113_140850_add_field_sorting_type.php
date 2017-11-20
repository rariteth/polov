<?php

class m171113_140850_add_field_sorting_type extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD  `sorting_type` TINYINT (1) NOT NULL");
	}

	public function down()
	{
		echo "m171113_140850_add_field_sorting_type does not support migration down.\n";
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