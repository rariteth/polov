<?php

class m160914_123750_add_type_filter_notice extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_type}}` ADD `filter_notice` TEXT NOT NULL AFTER `notice`");
	}

	public function down()
	{
		echo "m160914_123750_add_type_filter_notice does not support migration down.\n";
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