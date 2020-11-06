<?php

class m201106_083936_add_unit_fields extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product}}` ADD `unit_in_pack` INT NOT NULL AFTER `unit`, ADD `value_in_pack` DECIMAL(10,2) NOT NULL AFTER `unit_in_pack`;");
	}

	public function down()
	{
		echo "m201106_083936_add_unit_fields does not support migration down.\n";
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