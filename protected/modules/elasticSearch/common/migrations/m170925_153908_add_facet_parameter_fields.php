<?php

class m170925_153908_add_facet_parameter_fields extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{faceted_parameter}}` ADD  `position` INT NOT NULL AFTER  `parameter` ,
			ADD  `parent` INT NOT NULL AFTER  `position` ,
			ADD  `name` VARCHAR( 255 ) NOT NULL AFTER  `parent` ,
			ADD  `alias` VARCHAR( 255 ) NULL AFTER  `name` ,
			ADD  `field_type` VARCHAR( 10 ) NOT NULL AFTER  `alias` ,
			ADD  `data_type` VARCHAR( 10 ) NOT NULL AFTER  `field_type` ,
			ADD  `filter_type` VARCHAR( 10 ) NOT NULL AFTER  `data_type` ,
			ADD  `filter_data` TEXT NOT NULL AFTER  `filter_type` ,
			ADD  `show_popular` TINYINT( 1 ) NOT NULL AFTER  `filter_data` ,
			ADD  `hidden` TINYINT( 1 ) NOT NULL AFTER  `show_popular`,
			ADD  `visible` TINYINT( 1 ) NOT NULL AFTER  `show_popular`");
	}

	public function down()
	{
		echo "m170925_153908_add_facet_parameter_fields does not support migration down.\n";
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