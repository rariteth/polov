<?php

class m170824_112353_add_facet_fields extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD  `data_type` VARCHAR( 10 ) NOT NULL AFTER  `alias` ");
		$this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD  `field_type` VARCHAR( 10 ) NOT NULL AFTER  `alias` ");
		$this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD  `visible` TINYINT( 1 ) NOT NULL DEFAULT  '1';");
	}

	public function down()
	{
		echo "m170824_112353_add_facet_fields does not support migration down.\n";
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