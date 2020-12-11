<?php

class m201211_114122_add_contacts_field extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `contact` ADD COLUMN `parking` TEXT NOT NULL");
	}

	public function down()
	{
		echo "m201211_114122_add_contacts_field does not support migration down.\n";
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