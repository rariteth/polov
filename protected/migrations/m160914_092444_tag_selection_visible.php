<?php

class m160914_092444_tag_selection_visible extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{tag}}` ADD `selection_visible` TINYINT( 1 ) NOT NULL DEFAULT '0' AFTER `catalog_visible`");
	}

	public function down()
	{
		echo "m160914_092444_tag_selection_visible does not support migration down.\n";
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