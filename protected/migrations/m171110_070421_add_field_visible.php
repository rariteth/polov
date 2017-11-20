<?php

class m171110_070421_add_field_visible extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{product_volume}}` ADD  `visible` TINYINT( 1 ) NULL DEFAULT  '1'");
	}

	public function down()
	{
		echo "m171110_070421_add_field_visible does not support migration down.\n";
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