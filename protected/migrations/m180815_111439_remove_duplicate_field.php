<?php

class m180815_111439_remove_duplicate_field extends CDbMigration
{
	public function up()
	{
	  $this->execute('ALTER TABLE `{{product_collection}}` DROP `warehouse_use`');
	}

	public function down()
	{
		echo "m180815_111439_remove_duplicate_field does not support migration down.\n";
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