<?php

class m170627_101331_change_table extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{cache_dependency}}` CHANGE  `last_modify`  `last_modify` DATETIME NOT NULL ;");
	}

	public function down()
	{
		echo "m170627_101331_change_table does not support migration down.\n";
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