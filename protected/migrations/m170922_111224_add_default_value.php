<?php

class m170922_111224_add_default_value extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{similar_item}}` CHANGE  `data_type`  `data_type` VARCHAR( 10 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'integer'");
	}

	public function down()
	{
		echo "m170922_111224_add_default_value does not support migration down.\n";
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