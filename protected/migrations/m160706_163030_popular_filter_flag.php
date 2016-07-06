<?php

class m160706_163030_popular_filter_flag extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_param_name}}` ADD `show_popular` TINYINT NOT NULL DEFAULT  '0' AFTER `selection`");
	}

	public function down()
	{
		echo "m160706_163030_popular_filter_flag does not support migration down.\n";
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