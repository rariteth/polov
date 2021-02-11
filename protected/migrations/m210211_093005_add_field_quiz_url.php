<?php

class m210211_093005_add_field_quiz_url extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{quiz}}` ADD COLUMN `url` VARCHAR (255) NOT NULL AFTER `id`");
	  $this->execute("UPDATE `{{quiz}}` SET `url`='quiz' WHERE id = 1");
	  $this->execute("ALTER TABLE `{{quiz_form}}` ADD `url` VARCHAR(255) NOT NULL AFTER `products`");
	}

	public function down()
	{
		echo "m210211_093005_add_field_quiz_url does not support migration down.\n";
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