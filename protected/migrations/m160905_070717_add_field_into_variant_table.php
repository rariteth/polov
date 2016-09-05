<?php

class m160905_070717_add_field_into_variant_table extends CDbMigration
{
	public function up()
	{
		$this->execute('ALTER TABLE  `{{product_param_variant}}` ADD  `hint` VARCHAR( 255 ) NOT NULL AFTER  `name` ;');
	}

	public function down()
	{
		echo "m160905_070717_add_field_into_variant_table does not support migration down.\n";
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