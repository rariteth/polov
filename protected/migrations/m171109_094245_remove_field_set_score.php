<?php

class m171109_094245_remove_field_set_score extends CDbMigration
{
	public function up()
	{
		$this->execute('ALTER TABLE `{{product}}` DROP `set_score`');
	}

	public function down()
	{
		echo "m171109_094245_remove_field_set_score does not support migration down.\n";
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