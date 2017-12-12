<?php

class m171208_132157_add_field_eval_code extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{similar_item}}` ADD  `eval_code` TEXT NOT NULL AFTER  `visible`");
	}

	public function down()
	{
		echo "m171208_132157_add_field_eval_code does not support migration down.\n";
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