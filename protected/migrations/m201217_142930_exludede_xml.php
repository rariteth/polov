<?php

class m201217_142930_exludede_xml extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `product_collection` ADD COLUMN `xml_exclude` INT (1) NOT NULL");
	}

	public function down()
	{
		echo "m201217_142930_exludede_xml does not support migration down.\n";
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