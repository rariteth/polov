<?php

class m160719_090650_news_partition extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{news}}` ADD `partition_id` INT NOT NULL AFTER `section_id`");
	}

	public function down()
	{
		echo "m160719_090650_news_partition does not support migration down.\n";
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