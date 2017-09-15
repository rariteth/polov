<?php

class m170914_134833_add_position extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{url_menu_item}}` ADD  `position` INT NOT NULL AFTER  `name` ");
	}

	public function down()
	{
		echo "m170914_134833_add_position does not support migration down.\n";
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