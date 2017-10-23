<?php

class m171019_102946_add_field_is_set extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{product}}` ADD `set` TINYINT( 1 ) NOT NULL");
	}

	public function down()
	{
		echo "m171019_102946_add_field_is_set does not support migration down.\n";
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