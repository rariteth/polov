<?php

class m171018_111000_add_value_for_elastic_similar extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{similar_item}}` ADD  `value` VARCHAR( 255 ) NOT NULL AFTER `visible`");
	}

	public function down()
	{
		echo "m171018_111000_add_value_for_elastic_similar does not support migration down.\n";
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