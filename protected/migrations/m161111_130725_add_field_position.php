<?php

class m161111_130725_add_field_position extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{order_status}}` ADD  `position` INT NOT NULL AFTER  `id` ;");
	}

	public function down()
	{
		echo "m161111_130725_add_field_position does not support migration down.\n";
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