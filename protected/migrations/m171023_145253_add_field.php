<?php

class m171023_145253_add_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{similar}}` ADD  `for_operator_only` TINYINT( 1 ) NOT NULL");
	}

	public function down()
	{
		echo "m171023_145253_add_field does not support migration down.\n";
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