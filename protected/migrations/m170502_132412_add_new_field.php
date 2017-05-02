<?php

class m170502_132412_add_new_field extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{product}}` ADD  `quick_delivery` TINYINT( 1 ) NOT NULL ");
	}

	public function down()
	{
		echo "m170502_132412_add_new_field does not support migration down.\n";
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