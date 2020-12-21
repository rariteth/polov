<?php
//bin/yiic migratemodule up quiz
class m201221_111836_add_products extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{quiz_form}}` ADD COLUMN `products` mediumtext NOT NULL ");
	}

	public function down()
	{
		echo "m201221_111836_add_products does not support migration down.\n";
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