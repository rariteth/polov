<?php

class m160709_094116_tag_visible_fields extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{tag}}` ADD `catalog_visible` TINYINT( 1 ) NOT NULL DEFAULT '1' AFTER `group`");
		$this->execute("ALTER TABLE `{{tag}}` ADD `visible` TINYINT( 1 ) NOT NULL DEFAULT '1' AFTER `catalog_visible`");
	}

	public function down()
	{
		echo "m160709_094116_tag_visible_fields does not support migration down.\n";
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