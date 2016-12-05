<?php

class m161202_114532_add_field_filter_position extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE {{product_param_name}} ADD COLUMN `selection_position` INT(11) NOT NULL DEFAULT '0' AFTER  `position`");
    $this->execute("UPDATE {{product_param_name}} SET `selection_position` = `position` WHERE 1");
	}

	public function down()
	{
		echo "m161202_114532_add_field_filter_position does not support migration down.\n";
		return true;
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