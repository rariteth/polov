<?php

class m171206_101259_add_field_small_filter extends CDbMigration
{
	public function up()
	{
		$this->addColumn('{{tag}}', 'small_filter', 'smallint not null default 0');
	}

	public function down()
	{
		echo "m171206_101259_add_field_small_filter does not support migration down.\n";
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