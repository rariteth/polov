<?php

class m160812_120541_add_field_subgroup extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product_param_name}}` ADD  `subgroup` VARCHAR( 50 ) NOT NULL AFTER  `selection`");
	}

	public function down()
	{
		echo "m160812_120541_add_field_subgroup does not support migration down.\n";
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