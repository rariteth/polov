<?php

class m161019_142923_add_default_export_status extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{order}}` CHANGE  `status_export`  `status_export` VARCHAR( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT  'waiting'");
	}

	public function down()
	{
		echo "m161019_142923_add_default_export_status does not support migration down.\n";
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