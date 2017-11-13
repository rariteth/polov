<?php

class m170927_104038_add_field_eval_code extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD `eval_code` VARCHAR( 512 ) NOT NULL ;");
	}

	public function down()
	{
		echo "m170927_104038_add_field_eval_code does not support migration down.\n";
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