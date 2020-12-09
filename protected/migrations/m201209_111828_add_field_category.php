<?php

class m201209_111828_add_field_category extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `question_form` ADD COLUMN `category` VARCHAR (255) NOT NULL");
	}

	public function down()
	{
		echo "m201209_111828_add_field_category does not support migration down.\n";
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