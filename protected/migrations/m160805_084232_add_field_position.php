<?php

class m160805_084232_add_field_position extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{contact}}` ADD  `position` INT NOT NULL AFTER `id`");
	}

	public function down()
	{
		echo "m160805_084232_add_field_position does not support migration down.\n";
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