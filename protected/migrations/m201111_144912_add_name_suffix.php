<?php

class m201111_144912_add_name_suffix extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product_offer}}` ADD COLUMN `name_suffix` VARCHAR(500) NOT NULL");
	}

	public function down()
	{
		echo "m201111_144912_add_name_suffix does not support migration down.\n";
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