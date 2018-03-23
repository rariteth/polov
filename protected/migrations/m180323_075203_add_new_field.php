<?php

class m180323_075203_add_new_field extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD  `groups_json` TEXT NOT NULL ;");
	}

	public function down()
	{
		echo "m180323_075203_add_new_field does not support migration down.\n";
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