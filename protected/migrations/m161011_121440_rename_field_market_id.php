<?php

class m161011_121440_rename_field_market_id extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE  `{{order}}` CHANGE  `market_id`  `external_id` VARCHAR( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL ;");
	}

	public function down()
	{
		echo "m161011_121440_rename_field_market_id does not support migration down.\n";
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