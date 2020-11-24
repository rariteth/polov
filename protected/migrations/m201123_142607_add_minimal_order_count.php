<?php

class m201123_142607_add_minimal_order_count extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product}}` ADD `min_order_count` INT NOT NULL AFTER `free_delivery`");
	}

	public function down()
	{
		echo "m201123_142607_add_minimal_order_count does not support migration down.\n";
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