<?php

class m161026_145041_add_fields extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{user}}` ADD  `callcenter_operator_id` VARCHAR( 255 ) NOT NULL AFTER  `callcenter_operator` ;");
	}

	public function down()
	{
		echo "m161026_145041_add_fields does not support migration down.\n";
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