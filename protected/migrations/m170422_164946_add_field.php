<?php

class m170422_164946_add_field extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product}}` ADD `recommendable` TINYINT( 1 ) NOT NULL AFTER  `action`");
	}

	public function down()
	{
		echo "m170422_164946_add_field does not support migration down.\n";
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