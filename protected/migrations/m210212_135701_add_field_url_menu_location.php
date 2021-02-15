<?php

class m210212_135701_add_field_url_menu_location extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{url_menu}}` ADD COLUMN `location` varchar (255) not null");
	}

	public function down()
	{
		echo "m210212_135701_add_field_url_menu_location does not support migration down.\n";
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