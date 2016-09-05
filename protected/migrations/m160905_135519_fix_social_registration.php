<?php

class m160905_135519_fix_social_registration extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{user}}` DROP INDEX  `email`, ADD INDEX  `email` (  `email` )");
		$this->execute("ALTER TABLE `{{user}}` DROP INDEX  `login` , ADD INDEX  `login` (  `login` )");
	}

	public function down()
	{
		echo "m160905_135519_fix_social_registration does not support migration down.\n";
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