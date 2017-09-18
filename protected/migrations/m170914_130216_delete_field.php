<?php

class m170914_130216_delete_field extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{url_menu}}` DROP `url`");
	}

	public function down()
	{
		echo "m170914_130216_delete_field does not support migration down.\n";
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