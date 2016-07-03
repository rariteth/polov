<?php

class m160703_090447_category_main_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_category}}` ADD  `main` TINYINT NOT NULL DEFAULT '0' AFTER `group_id`");
	}

	public function down()
	{
		echo "m160703_090447_category_main_field does not support migration down.\n";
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