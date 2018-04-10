<?php

class m180410_112010_add_field_header extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{tag}}` ADD  `header` VARCHAR( 255 ) NOT NULL AFTER  `name`");
	}

	public function down()
	{
		echo "m180410_112010_add_field_header does not support migration down.\n";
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