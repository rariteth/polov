<?php

class m181127_113415_create_add_field_multiselect extends CDbMigration
{
	public function up()
	{
	  $this->execute('ALTER TABLE  `{{faceted_parameter}}` ADD  `multiselect` TINYINT( 1 ) NOT NULL AFTER  `filter_type` ;');
	}

	public function down()
	{
		echo "m181127_113415_create_add_field_multiselect does not support migration down.\n";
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