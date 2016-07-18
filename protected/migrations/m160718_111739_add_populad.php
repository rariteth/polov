<?php

class m160718_111739_add_populad extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{product}}` ADD `popular` TINYINT( 1 ) NOT NULL AFTER `main`");
	}

	public function down()
	{
		echo "m160718_111739_add_populad does not support migration down.\n";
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