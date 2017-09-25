<?php

class m170921_085401_add_field_for_similar extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE {{similar}} ADD `tab_name` VARCHAR(255) NOT NULL;");
		$this->execute("ALTER TABLE {{similar}} ADD `position` INT(11) NOT NULL;");
	}

	public function down()
	{
		echo "m170921_085401_add_field_for_similar does not support migration down.\n";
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