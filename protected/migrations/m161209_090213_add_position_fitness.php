<?php

class m161209_090213_add_position_fitness extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product_category}}` ADD `position_fitness` INT NOT NULL AFTER `position_accessories`;");
	}

	public function down()
	{
		echo "m161209_090213_add_position_fitness does not support migration down.\n";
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