<?php

class m170929_141311_set_default_data_type extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{faceted_parameter}}` CHANGE  `data_type` `data_type` VARCHAR( 10 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT  'integer';");
	}

	public function down()
	{
		echo "m170929_141311_set_default_data_type does not support migration down.\n";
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