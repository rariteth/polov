<?php

class m160923_122703_addCabinetStatus extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{order}}` ADD  `status_for_user` VARCHAR( 255 ) NOT NULL");
	}

	public function down()
	{
		echo "m160923_122703_addCabinetStatus does not support migration down.\n";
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