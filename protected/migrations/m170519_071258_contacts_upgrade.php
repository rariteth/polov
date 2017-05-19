<?php

class m170519_071258_contacts_upgrade extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{contact}}` ADD  `parent` INT UNSIGNED NOT NULL AFTER  `id`");
		$this->execute("ALTER TABLE  `{{contact}}` ADD  `work_time` VARCHAR( 512 ) NOT NULL AFTER  `address`");
		$this->execute("ALTER TABLE  `{{contact}}` ADD  `coordinates` VARCHAR( 256 ) NOT NULL AFTER  `address`");
	}

	public function down()
	{
		echo "m170519_071258_contacts_upgrade does not support migration down.\n";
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