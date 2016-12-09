<?php

class m161209_093634_rename_field extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{product_category}}` CHANGE  `position_fitness`  `position_cardio` INT( 11 ) NOT NULL ;");
	}

	public function down()
	{
		echo "m161209_093634_rename_field does not support migration down.\n";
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