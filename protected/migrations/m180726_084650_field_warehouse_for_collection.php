<?php

class m180726_084650_field_warehouse_for_collection extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{product_collection}}` ADD  `warehouse_use` TINYINT( 1 ) NOT NULL AFTER  `is_export_yandex` ;");
	}

	public function down()
	{
		echo "m180726_084650_field_warehouse_for_collection does not support migration down.\n";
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