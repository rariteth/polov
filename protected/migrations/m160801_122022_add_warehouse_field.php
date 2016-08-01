<?php

class m160801_122022_add_warehouse_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{warehouse}}` ADD `show_on_user_table` TINYINT( 1 ) NOT NULL AFTER  `name_site`");
	}

	public function down()
	{
		echo "m160801_122022_add_warehouse_field does not support migration down.\n";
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