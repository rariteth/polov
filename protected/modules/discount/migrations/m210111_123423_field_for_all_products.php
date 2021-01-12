<?php

class m210111_123423_field_for_all_products extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{discount}}` ADD COLUMN `for_all_products` TINYINT(1) NOT NULL");
	  $this->execute("ALTER TABLE `{{discount}}` ADD COLUMN `name` varchar(255) NOT NULL AFTER `id`");
	}

	public function down()
	{
		echo "m201228_082541_field_for_all_products does not support migration down.\n";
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