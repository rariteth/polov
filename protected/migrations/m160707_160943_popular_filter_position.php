<?php

class m160707_160943_popular_filter_position extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_category}}` ADD `filter_position` INT NOT NULL AFTER `position`");
	}

	public function down()
	{
		echo "m160707_160943_popular_filter_position does not support migration down.\n";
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