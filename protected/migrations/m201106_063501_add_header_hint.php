<?php

class m201106_063501_add_header_hint extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product_text}}` ADD `header_hint` TEXT NOT NULL AFTER `last_modified`");
	}

	public function down()
	{
		echo "m201106_063501_add_header_hint does not support migration down.\n";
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