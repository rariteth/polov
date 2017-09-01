<?php

class m170901_071814_add_field_provider_info extends CDbMigration
{
	public function up()
	{
		$this->execute(" ALTER TABLE `{{product}}`  ADD `provider_info` TEXT NOT NULL");
	}

	public function down()
	{
		echo "m170901_071814_add_field_provider_info does not support migration down.\n";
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