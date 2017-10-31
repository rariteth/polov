<?php

class m171026_104208_add_field_set_score extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product}}` ADD COLUMN `set_score` INT(11) NOT NULL");
	}

	public function down()
	{
		echo "m171026_104208_add_field_set_score does not support migration down.\n";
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