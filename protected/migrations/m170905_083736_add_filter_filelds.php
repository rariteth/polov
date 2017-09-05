<?php

class m170905_083736_add_filter_filelds extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{faceted_parameter}}` ADD `name` VARCHAR( 255 ) NOT NULL AFTER  `id` ");
		$this->execute("ALTER TABLE `{{faceted_parameter}}` ADD `filter_type` VARCHAR( 10 ) NOT NULL DEFAULT  'radio' AFTER  `data_type` ");
	}

	public function down()
	{
		echo "m170905_083736_add_filter_filelds does not support migration down.\n";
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