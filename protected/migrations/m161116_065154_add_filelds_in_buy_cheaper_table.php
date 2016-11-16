<?php

class m161116_065154_add_filelds_in_buy_cheaper_table extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{buy_cheaper_form}}` ADD COLUMN `name` VARCHAR (255) NOT NULL");
	  $this->execute("ALTER TABLE `{{buy_cheaper_form}}` ADD COLUMN `articul` VARCHAR (255) NOT NULL");
	  $this->execute("ALTER TABLE `{{buy_cheaper_form}}` ADD COLUMN `url` VARCHAR (255) NOT NULL");
	}

	public function down()
	{
		echo "m161116_065154_add_filelds_in_buy_cheaper_table does not support migration down.\n";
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