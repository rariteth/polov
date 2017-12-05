<?php

class m171205_085732_checnge extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{settings}}` CHANGE  `value`  `value` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL");
	}

	public function down()
	{
		echo "m171205_085732_checnge does not support migration down.\n";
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