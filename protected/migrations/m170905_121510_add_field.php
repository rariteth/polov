<?php

class m170905_121510_add_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD  `filter_data` TEXT NOT NULL AFTER  `filter_type` ;");
	}

	public function down()
	{
		echo "m170905_121510_add_field does not support migration down.\n";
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