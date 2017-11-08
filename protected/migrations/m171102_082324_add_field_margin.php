<?php

class m171102_082324_add_field_margin extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `kupimvamvino_product` ADD COLUMN `margin` INT (11) NOT NULL DEFAULT  '-1'");
	}

	public function down()
	{
		echo "m171102_082324_add_field_margin does not support migration down.\n";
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