<?php

class m170630_062359_add_field_custom_fields extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE `{{order}}` ADD  `custom_fields` MEDIUMTEXT NOT NULL COMMENT  'Json' AFTER  `status_for_user` ;");
	}

	public function down()
	{
		echo "m170630_062359_add_field_custom_fields does not support migration down.\n";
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